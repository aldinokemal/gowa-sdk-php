<?php

declare(strict_types=1);

// OpenAPI 10.7 inserts the label options before the trailing content type.
// All sync and async calls go through these two request builders.
$path = $argv[1] . '/lib/Api/ChatApi.php';
$source = file_get_contents($path);
if ($source === false) {
    throw new RuntimeException("Cannot read $path");
}
if (!str_contains($source, '$include_labels = null')) {
    exit(0);
}

$fixes = [
    '/chats' => <<<'CODE'
        if ($include_labels === null && in_array($label_id, self::contentTypes['listChats'], true)) {
            $contentType = $label_id;
            $label_id = null;
        }
CODE,
    '/chat/{chat_jid}/messages' => <<<'CODE'
        if (in_array($include_labels, self::contentTypes['getChatMessages'], true)) {
            $contentType = $include_labels;
            $include_labels = null;
        }
CODE,
];
foreach ($fixes as $route => $fix) {
    $marker = "        \$resourcePath = '$route';";
    if (substr_count($source, $marker) !== 1) {
        throw new RuntimeException("Unexpected request builder for $route");
    }
    $source = str_replace($marker, $fix . "\n\n" . $marker, $source);
}

if (file_put_contents($path, $source) === false) {
    throw new RuntimeException("Cannot write $path");
}
