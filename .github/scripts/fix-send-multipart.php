<?php

declare(strict_types=1);

// OpenAPI Generator's PHP form encoder adds array indexes to field names.
// GOWA expects separate multipart parts with the exact names "mentions" and
// "weekdays". Leave these lists intact for the generated multipart writer.
$path = $argv[1] . '/lib/Api/SendApi.php';
$source = file_get_contents($path);
if ($source === false) {
    throw new RuntimeException("Cannot read $path");
}

$original = '$formParams = $formDataProcessor->flatten($formData);';
$replacement = <<<'PHP'
$repeatedFields = array_intersect_key($formData, ['mentions' => true, 'weekdays' => true]);
        $formParams = $formDataProcessor->flatten(array_diff_key($formData, $repeatedFields)) + $repeatedFields;
PHP;

$methods = explode("\n    public function ", $source);
foreach ($methods as &$method) {
    if (!str_contains($method, "'mentions' => \$mentions") && !str_contains($method, "'weekdays' => \$weekdays")) {
        continue;
    }

    if (!str_contains($method, '$multipart = true;') || substr_count($method, $original) !== 1) {
        throw new RuntimeException('Unexpected multipart code generated for ' . strtok($method, '('));
    }
    $method = str_replace($original, $replacement, $method);
}
unset($method);

if (file_put_contents($path, implode("\n    public function ", $methods)) === false) {
    throw new RuntimeException("Cannot write $path");
}
