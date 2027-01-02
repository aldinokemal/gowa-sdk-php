<?php

declare(strict_types=1);

use SdkWhatsappWebMultiDevice\Api\CallApi;
use SdkWhatsappWebMultiDevice\Api\ChatApi;
use SdkWhatsappWebMultiDevice\Api\DeviceApi;
use SdkWhatsappWebMultiDevice\Api\GroupApi;
use SdkWhatsappWebMultiDevice\Api\MessageApi;
use SdkWhatsappWebMultiDevice\Api\NewsletterApi;
use SdkWhatsappWebMultiDevice\Api\SendApi;
use SdkWhatsappWebMultiDevice\Api\UserApi;
use SdkWhatsappWebMultiDevice\Configuration;
use SdkWhatsappWebMultiDevice\Model\AnswerVoiceCallRequest;
use SdkWhatsappWebMultiDevice\Model\CreateNewsletterRequest;
use SdkWhatsappWebMultiDevice\Model\DeviceApiKeyRequest;
use SdkWhatsappWebMultiDevice\Model\FollowNewsletterRequest;
use SdkWhatsappWebMultiDevice\Model\ManageParticipantRequest;
use SdkWhatsappWebMultiDevice\Model\MuteChatRequest;
use SdkWhatsappWebMultiDevice\Model\PinMessageRequest;
use SdkWhatsappWebMultiDevice\Model\StartVoiceCallRequest;
use SdkWhatsappWebMultiDevice\Model\UpdateLabelRequest;

require $argv[1] . '/vendor/autoload.php';

$configuration = (new Configuration())->setHost('https://example.invalid');
$devices = new DeviceApi(config: $configuration);
if ((string) $devices->listDevicesRequest(limit: 25, offset: 50)->getUri() !== 'https://example.invalid/devices?limit=25&offset=50') {
    throw new RuntimeException('The device list request uses an unexpected URI.');
}

$version = getenv('COMPOSER_ROOT_VERSION') ?: '0';
if (version_compare($version, '10.10.0', '>=')) {
    $admin = (clone $configuration)->setUsername('admin')->setPassword('example');
    $manager = new DeviceApi(config: $admin);
    $rotation = $manager->rotateDeviceApiKeyRequest('desk');
    if ($rotation->getHeaderLine('User-Agent') !== "OpenAPI-Generator/$version/PHP") {
        throw new RuntimeException('The User-Agent must match the SDK version.');
    }
    $scopes = ['scopes' => ['whatsapp:read']];
    $scoped = $manager->rotateDeviceApiKeyRequest('desk', new DeviceApiKeyRequest($scopes));
    if ((string) $rotation->getBody() !== '' || !str_starts_with($rotation->getHeaderLine('Authorization'), 'Basic ')
        || json_decode((string) $scoped->getBody(), true, flags: JSON_THROW_ON_ERROR) !== $scopes) {
        throw new RuntimeException('Key rotation must send an empty body or the requested scopes.');
    }
    if ($manager->listDevicesRequest(25, 50, 'application/json')->getRequestTarget() !== '/devices?limit=25&offset=50'
        || $manager->listDevicesRequest(25, 50, true)->getRequestTarget() !== '/devices?limit=25&offset=50&include_api_key_scopes=true') {
        throw new RuntimeException('Invalid device list scope query.');
    }

    $key = (clone $configuration)->setAccessToken('gowa_dev_example');
    $calls = new CallApi(config: $key);
    foreach (['openCallVideoRequest' => '/call/video', 'openVoiceCallAudioRequest' => '/call/audio'] as $method => $path) {
        $request = $calls->$method(call_id: 'call-1');
        if ($request->getHeaderLine('Authorization') !== 'Bearer gowa_dev_example'
            || $request->getRequestTarget() !== "$path?call_id=call-1"
            || $calls->$method('desk', 'call-1')->getRequestTarget() !== "$path?device_id=desk&call_id=call-1") {
            throw new RuntimeException("Invalid device or call ID for $path.");
        }
    }

    $send = new SendApi(config: $key);
    // The old video signature ended with duration, forwarding, reshare and the content type.
    $legacy = array_fill(0, 23, null);
    $legacy[9] = '12345';
    $legacy[15] = 'https://example.invalid/video.mp4';
    $legacy[19] = 86400;
    $legacy[22] = 'multipart/form-data';
    $body = (string) $send->sendVideoRequest(...$legacy)->getBody();
    $note = $send->sendVideoRequest(phone: '12345', video_url: $legacy[15], as_note: true);
    if (str_contains($body, 'name="as_note"') || str_contains($body, 'name="as_group_status"')
        || !preg_match('/name="duration"\r\n(?:[^\r\n]+\r\n)*\r\n86400\r\n/', $body)
        || !preg_match('/name="as_note"\r\n(?:[^\r\n]+\r\n)*\r\ntrue\r\n/', (string) $note->getBody())) {
        throw new RuntimeException('Incorrect video duration or video note flag.');
    }
}

if (version_compare($version, '10.12.0', '>=')) {
    $send = new SendApi(config: $configuration);
    $group = '120363025246125486@g.us';
    // Image and video used to take the content type at positions 22 and 24.
    $image = array_fill(0, 22, null);
    $image[9] = $group;
    $image[15] = 'https://example.invalid/image.jpg';
    $image[21] = 'multipart/form-data';
    $video = $image;
    $video[15] = 'https://example.invalid/video.mp4';
    $video[21] = null;
    $video[22] = true;
    $video[23] = 'multipart/form-data';

    foreach ([
        [$send->sendImageRequest(...$image), false, false],
        [$send->sendVideoRequest(...$video), false, true],
        [$send->sendImageRequest(phone: $group, image_url: $image[15], as_group_status: true), true, false],
        [$send->sendVideoRequest(phone: $group, video_url: $video[15], as_group_status: true), true, false],
    ] as [$request, $status, $note]) {
        $body = (string) $request->getBody();
        foreach (['as_group_status' => $status, 'as_note' => $note] as $field => $expected) {
            preg_match_all('/name="' . $field . '"\r\n(?:[^\r\n]+\r\n)*\r\n([^\r\n]*)/', $body, $matches);
            if ($matches[1] !== ($expected ? ['true'] : [])) {
                throw new RuntimeException("Unexpected $field in " . $request->getRequestTarget());
            }
        }
    }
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

if (preg_match('~^  /call/video:~m', file_get_contents($argv[2]))) {
    $calls = new CallApi(config: $configuration);
    $video = ['video' => true, 'browser_audio' => true];
    $start = new StartVoiceCallRequest(['target' => '12025550101'] + $video);
    $answer = new AnswerVoiceCallRequest(['call_id' => 'call-1'] + $video);
    foreach ([
        [$calls->startVoiceCallRequest($start, 'desk'), '/call/start', 'target', '12025550101'],
        [$calls->answerVoiceCallRequest($answer, 'desk'), '/call/answer', 'call_id', 'call-1'],
    ] as [$request, $path, $field, $value]) {
        $body = json_decode((string) $request->getBody(), true, flags: JSON_THROW_ON_ERROR);
        if ($request->getMethod() !== 'POST' || $request->getRequestTarget() !== $path
            || $request->getHeaderLine('X-Device-Id') !== 'desk' || $body[$field] !== $value
            || $body['video'] !== true || $body['browser_audio'] !== true || !empty($body['test_tone'])) {
            throw new RuntimeException('Invalid device-scoped video request.');
        }
    }
    if ($calls->openCallVideoRequest('desk', 'call-1')->getRequestTarget() !== '/call/video?device_id=desk&call_id=call-1') {
        throw new RuntimeException('Unexpected video upgrade URL.');
    }
}

if (preg_match('~^  /newsletter/create:~m', file_get_contents($argv[2]))) {
    $input = ['name' => 'Store Updates', 'description' => 'Weekly news'];
    $id = '120363024512399999@newsletter';
    $mock = new GuzzleHttp\Handler\MockHandler([
        new GuzzleHttp\Psr7\Response(200, ['Content-Type' => 'application/json'], json_encode([
            'code' => 'SUCCESS', 'results' => ['id' => $id],
        ], JSON_THROW_ON_ERROR)),
    ]);
    $channels = new NewsletterApi(new GuzzleHttp\Client(['handler' => $mock]), $configuration);
    $response = $channels->createNewsletter(new CreateNewsletterRequest($input), 'desk');
    if ($response->getResults()?->getId() !== $id) {
        throw new RuntimeException('Missing channel ID in the creation response.');
    }
    $channel = ['newsletter_id' => $id];
    $target = new FollowNewsletterRequest($channel);
    $users = new UserApi(config: $configuration);
    foreach ([
        ['POST', '/newsletter/create', $mock->getLastRequest(), $input],
        ['POST', '/newsletter/mute', $channels->muteNewsletterRequest($target, 'desk'), $channel],
        ['POST', '/newsletter/unmute', $channels->unmuteNewsletterRequest($target, 'desk'), $channel],
        ['DELETE', '/user/avatar', $users->userRemoveAvatarRequest('desk'), null],
    ] as [$method, $path, $request, $expected]) {
        $body = (string) $request->getBody();
        if ($request->getMethod() !== $method || $request->getRequestTarget() !== $path
            || $request->getHeaderLine('X-Device-Id') !== 'desk'
            || ($expected === null ? $body !== '' : json_decode($body, true, flags: JSON_THROW_ON_ERROR) != $expected)) {
            throw new RuntimeException("Invalid device-scoped request for $path.");
        }
    }
}

if (preg_match('~^  /labels:~m', file_get_contents($argv[2]))) {
    $chats = new ChatApi(config: $configuration);
    $jid = '12025550101@s.whatsapp.net';
    // Existing callers pass the content type in positions 7 and 10.
    foreach ([
        [$chats->listChatsRequest('desk', 10, 0, null, false, null, 'application/json'), $chats->listChatsRequest('desk', 10)],
        [
            $chats->getChatMessagesRequest($jid, 'desk', 10, 0, null, null, false, null, null, 'application/json'),
            $chats->getChatMessagesRequest($jid, 'desk', 10),
        ],
    ] as [$legacy, $current]) {
        if ($legacy->getRequestTarget() !== $current->getRequestTarget()
            || $legacy->getHeaderLine('Content-Type') !== 'application/json') {
            throw new RuntimeException('A legacy content type was sent as a label option.');
        }
    }

    $list = $chats->listChatsRequest(x_device_id: 'desk', label_id: '0');
    $withLabels = $chats->listChatsRequest('desk', 10, 0, null, false, null, '5', true, 'application/json');
    $history = $chats->getChatMessagesRequest($jid, 'desk', 10, 0, null, null, false, null, null, false, 'application/json');
    parse_str($list->getUri()->getQuery(), $filters);
    parse_str($withLabels->getUri()->getQuery(), $included);
    parse_str($history->getUri()->getQuery(), $options);
    if ($filters['label_id'] !== '0' || isset($filters['include_labels'])
        || $included['label_id'] !== '5' || $included['include_labels'] !== '1' || $options['include_labels'] !== '0') {
        throw new RuntimeException('Incorrect chat label filter or inclusion flag.');
    }

    $messages = new MessageApi(config: $configuration);
    foreach ([
        [$chats->updateLabelRequest('5', new UpdateLabelRequest(['name' => 'Paid']), 'desk'), ['name' => 'Paid']],
        [$chats->updateLabelRequest('5', new UpdateLabelRequest(['color' => 0]), 'desk'), ['color' => 0]],
        [$chats->muteChatRequest($jid, new MuteChatRequest(['muted' => false]), 'desk'), ['muted' => false]],
        [$messages->pinMessageRequest('7', new PinMessageRequest(['phone' => $jid]), 'desk'), ['phone' => $jid]],
    ] as [$request, $expected]) {
        if ($request->getHeaderLine('X-Device-Id') !== 'desk'
            || json_decode((string) $request->getBody(), true, flags: JSON_THROW_ON_ERROR) !== $expected) {
            throw new RuntimeException('Invalid device or unexpected default in ' . $request->getRequestTarget());
        }
    }
}

// Callers of 10.8 and earlier pass the body, then the content type, after the device.
$members = ['group_id' => '120363025246125486@g.us', 'participants' => ['12025550101']];
$mock = new GuzzleHttp\Handler\MockHandler();
$groups = new GroupApi(new GuzzleHttp\Client(['handler' => $mock]), $configuration);
$calls = [];
foreach ([new ManageParticipantRequest($members), $members] as $body) {
    foreach (['', 'WithHttpInfo', 'Async', 'AsyncWithHttpInfo'] as $variant) {
        $calls[] = [$variant, ['desk', $body], ''];
        $calls[] = [$variant, ['desk', $body, 'application/json'], ''];
        if (version_compare(getenv('COMPOSER_ROOT_VERSION') ?: '0', '10.9.0', '>=')) {
            $calls[] = [$variant, ['desk', null, $body, 'application/json'], ''];
            $calls[] = [$variant, ['desk', 'add-1', $body], 'add-1'];
        }
    }
}
foreach ($calls as [$variant, $arguments, $key]) {
    $mock->append(new GuzzleHttp\Psr7\Response(200, ['Content-Type' => 'application/json'], '{}'));
    $result = $groups->{"addParticipantToGroup$variant"}(...$arguments);
    if ($result instanceof GuzzleHttp\Promise\PromiseInterface) {
        $result->wait();
    }
    $request = $mock->getLastRequest();
    $sent = json_decode((string) $request->getBody(), true, flags: JSON_THROW_ON_ERROR);
    if ($request->getHeaderLine('X-Device-Id') !== 'desk' || $request->getHeaderLine('Idempotency-Key') !== $key
        || $request->getHeaderLine('Content-Type') !== 'application/json'
        || array_intersect_key($sent, $members) !== $members) {
        throw new RuntimeException("addParticipantToGroup$variant sent the wrong key, content type or body.");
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
