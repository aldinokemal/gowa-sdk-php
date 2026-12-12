<?php

declare(strict_types=1);

use SdkWhatsappWebMultiDevice\Api\DeviceApi;
use SdkWhatsappWebMultiDevice\Api\SendApi;
use SdkWhatsappWebMultiDevice\Configuration;

require $argv[1] . '/vendor/autoload.php';

$configuration = (new Configuration())->setHost('https://example.invalid');
$devices = new DeviceApi(config: $configuration);
if ((string) $devices->listDevicesRequest(limit: 25, offset: 50)->getUri() !== 'https://example.invalid/devices?limit=25&offset=50') {
    throw new RuntimeException('The device list request uses an unexpected URI.');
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

echo "PHP SDK request smoke test passed.\n";
