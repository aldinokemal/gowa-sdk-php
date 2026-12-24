<?php

declare(strict_types=1);

// OpenAPI 10.9 inserts the idempotency key before the body when adding members.
// All sync and async calls go through this request builder. Shift the old order
// before the generated key length check.
$path = $argv[1] . '/lib/Api/GroupApi.php';
$source = file_get_contents($path);
if ($source === false) {
    throw new RuntimeException("Cannot read $path");
}
if (!str_contains($source, '$idempotency_key')) {
    exit(0);
}

$signature = <<<'CODE'
    public function addParticipantToGroupRequest($x_device_id = null, $idempotency_key = null, $manage_participant_request = null, string $contentType = self::contentTypes['addParticipantToGroup'][0])
    {

CODE;
$fix = <<<'CODE'
        if (is_array($idempotency_key) || is_object($idempotency_key)) {
            $contentType = $manage_participant_request ?? $contentType;
            $manage_participant_request = $idempotency_key;
            $idempotency_key = null;
        }

CODE;
if (substr_count($source, $signature) !== 1) {
    throw new RuntimeException('Unexpected request builder for addParticipantToGroup');
}

if (file_put_contents($path, str_replace($signature, $signature . $fix, $source)) === false) {
    throw new RuntimeException("Cannot write $path");
}
