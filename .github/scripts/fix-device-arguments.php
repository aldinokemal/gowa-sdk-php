<?php

declare(strict_types=1);

$api = $argv[1] . '/lib/Api';
if (!str_contains(file_get_contents("$api/DeviceApi.php"), '$include_api_key_scopes')) {
    exit(0);
}

function replaceGenerated(string $path, string $from, string $to, int $expected = 1): void
{
    $source = str_replace($from, $to, file_get_contents($path), $count);
    if ($count !== $expected || file_put_contents($path, $source) === false) {
        throw new RuntimeException("Unexpected generated code or write failure in $path for $from");
    }
}

// The generator sorts required call_id ahead of optional device_id. Keep the
// original order for both upgrades. The request builders still validate call_id.
replaceGenerated("$api/CallApi.php", '($call_id, $device_id = null,', '($device_id = null, $call_id = null,', 10);
replaceGenerated("$api/CallApi.php", '($call_id, $device_id, $contentType)', '($device_id, $call_id, $contentType)', 8);
replaceGenerated($argv[1] . '/docs/Api/CallApi.md', '($call_id, $device_id)', '($device_id, $call_id)', 4);

// The new options occupy the former content type slot in positional calls.
$signature = <<<'CODE'
    public function listDevicesRequest($limit = 0, $offset = 0, $include_api_key_scopes = null, string $contentType = self::contentTypes['listDevices'][0])
    {
CODE;
replaceGenerated("$api/DeviceApi.php", $signature, $signature . "\n" . <<<'CODE'
        if (in_array($include_api_key_scopes, self::contentTypes['listDevices'], true)) {
            $contentType = $include_api_key_scopes;
            $include_api_key_scopes = null;
        } elseif (is_bool($include_api_key_scopes)) {
            // GOWA checks for the literal "true". PHP encodes query booleans as 1 or 0.
            $include_api_key_scopes = $include_api_key_scopes ? 'true' : 'false';
        }
CODE);

$marker = "        \$resourcePath = '/send/video';";
replaceGenerated("$api/SendApi.php", $marker, <<<'CODE'
        if (in_array($as_note, self::contentTypes['sendVideo'], true)) {
            $contentType = $as_note;
            $as_note = null;
        }

CODE . "\n" . $marker);

// OpenAPI 10.12 adds a flag where callers previously supplied the content type.
if (str_contains(file_get_contents("$api/SendApi.php"), '$as_group_status')) {
    foreach (['image' => 'sendImage', 'video' => 'sendVideo'] as $type => $method) {
        $marker = "        \$resourcePath = '/send/$type';";
        $guard = <<<CODE
        if (in_array(\$as_group_status, self::contentTypes['$method'], true)) {
            \$contentType = \$as_group_status;
            \$as_group_status = null;
        }

CODE;
        replaceGenerated("$api/SendApi.php", $marker, $guard . "\n" . $marker);
    }
}
