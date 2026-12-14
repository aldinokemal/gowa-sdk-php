<?php

declare(strict_types=1);

use SdkWhatsappWebMultiDevice\Api\CallApi;
use SdkWhatsappWebMultiDevice\Api\DeviceApi;
use SdkWhatsappWebMultiDevice\Api\SendApi;
use SdkWhatsappWebMultiDevice\Configuration;

require $argv[1] . '/vendor/autoload.php';

$configuration = (new Configuration())->setHost('https://example.invalid');
$devices = new DeviceApi(config: $configuration);
if ((string) $devices->listDevicesRequest(limit: 25, offset: 50)->getUri() !== 'https://example.invalid/devices?limit=25&offset=50') {
    throw new RuntimeException('The device list request uses an unexpected URI.');
}

if (method_exists(CallApi::class, 'controlCallMediaRequest')) {
    $calls = new CallApi(config: $configuration);
    $voice = $calls->controlCallMediaRequest('token', 'call-1', 'stop_playback', 'desk');
    if ($voice->getUri()->getPath() !== '/call/media'
        || $voice->getHeaderLine('X-Device-Id') !== 'desk'
        || $voice->getHeaderLine('X-Call-Token') !== 'token'
        || !str_contains((string) $voice->getBody(), 'stop_playback')
        || !str_contains((string) $voice->getBody(), 'call-1')) {
        throw new RuntimeException('Invalid device-scoped voice request.');
    }
}

$send = new SendApi(config: $configuration);
foreach (['sendAudioRequest', 'sendFileRequest', 'sendImageRequest', 'sendStickerRequest', 'sendVideoRequest'] as $method) {
    if (!method_exists($send, $method)) {
        continue;
    }

    $parameters = array_map(
        static fn (ReflectionParameter $parameter): string => $parameter->getName(),
        (new ReflectionMethod($send, $method))->getParameters()
    );
    $arguments = ['x_device_id' => 'sdk-smoke', 'phone' => '12345@s.whatsapp.net'];
    $repeatedFields = ['weekdays' => [1, 3], 'mentions' => ['123', '456']];
    foreach ($repeatedFields as $field => $values) {
        if (in_array($field, $parameters, true)) {
            $arguments[$field] = $values;
        }
    }
    $request = $send->$method(...$arguments);
    if ($request->getHeaderLine('X-Device-Id') !== 'sdk-smoke') {
        throw new RuntimeException("$method dropped the device header.");
    }

    foreach (array_intersect_key($repeatedFields, $arguments) as $field => $values) {
        $pattern = '/name="' . $field . '"[^\r\n]*\r\n(?:[^\r\n]+\r\n)*\r\n([^\r\n]*)/';
        preg_match_all($pattern, (string) $request->getBody(), $matches);
        if ($matches[1] !== array_map('strval', $values)) {
            throw new RuntimeException("$method did not transmit each $field value under the exact field name.");
        }
    }
}

// CI sets COMPOSER_ROOT_VERSION from the source OpenAPI version. A missing
// operation in 10.3+ must fail even if the generator skipped Blast entirely.
if (version_compare(getenv('COMPOSER_ROOT_VERSION') ?: '0', '10.3.0', '>=') || method_exists($send, 'createBlastRequest')) {
    $csv = new SplFileObject(__DIR__ . '/blast.csv');
    $preview = $send->previewBlastRequest(recipients_csv: $csv, x_device_id: 'desk');
    $fields = [
        'name' => 'Appointments', 'message_type' => 'text',
        'template' => 'Hello {{name}}', 'interval_seconds' => 5,
    ];
    $form = ['recipients_csv' => $csv, 'x_device_id' => 'desk'] + $fields;
    $review = $send->previewBlastRequest(...$form);
    $create = $send->createBlastRequest(...$form, sender_ref: 'sender-1', idempotency_key: 'php-blast-1');

    foreach ([
        ['POST', '/send/blasts/preview', $preview],
        ['POST', '/send/blasts/preview', $review],
        ['POST', '/send/blasts', $create],
        ['GET', '/send/blasts?status=queued&limit=5&offset=10', $send->listBlastsRequest('desk', 'queued', 5, 10)],
        ['GET', '/send/blasts/job-1', $send->getBlastRequest('job-1', 'desk')],
        ['GET', '/send/blasts/job-1/recipients?status=sent&limit=5&offset=10', $send->listBlastRecipientsRequest('job-1', 'desk', 'sent', 5, 10)],
        ['POST', '/send/blasts/job-1/pause', $send->pauseBlastRequest('job-1', 'desk')],
        ['POST', '/send/blasts/job-1/resume', $send->resumeBlastRequest('job-1', 'desk')],
        ['POST', '/send/blasts/job-1/cancel', $send->cancelBlastRequest('job-1', 'desk')],
    ] as [$method, $target, $request]) {
        if ($request->getMethod() !== $method || $request->getRequestTarget() !== $target
            || $request->getHeaderLine('X-Device-Id') !== 'desk') {
            throw new RuntimeException("Invalid device-scoped Blast request for $target.");
        }
    }

    foreach ([
        [$preview, [], ''],
        [$review, $fields, ''],
        [$create, $fields + ['sender_ref' => 'sender-1'], 'php-blast-1'],
    ] as [$request, $expected, $key]) {
        $body = (string) $request->getBody();
        if (!$request->getBody() instanceof GuzzleHttp\Psr7\MultipartStream
            || !str_contains($body, 'name="recipients_csv"; filename="blast.csv"')
            || !str_contains($body, file_get_contents($csv->getPathname()))
            || substr_count($body, 'Content-Disposition: form-data;') !== count($expected) + 1
            || $request->getHeaderLine('Idempotency-Key') !== $key) {
            throw new RuntimeException('Invalid Blast multipart upload or retry key.');
        }
        foreach ($expected as $field => $value) {
            if (!preg_match('/name="' . $field . '"\r\n(?:[^\r\n]+\r\n)*\r\n([^\r\n]*)/', $body, $matches)
                || $matches[1] !== (string) $value) {
                throw new RuntimeException("Invalid Blast multipart field $field.");
            }
        }
    }
}

echo "PHP SDK request smoke test passed.\n";
