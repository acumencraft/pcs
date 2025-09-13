<?php

// ფაილი, რომელიც ამოწმებს გზას
$dir = __DIR__ . '/vendor/doctrine/doctrine-migrations-bundle/src/DependencyInjection';
$path = $dir . '/../../config/services.xml';

echo "Directory: $dir\n";
echo "Path calculation: $dir/../../config/services.xml\n";
echo "Resolved path: " . realpath($path) . "\n";

if (file_exists($path)) {
    echo "File exists\n";
} else {
    echo "File does not exist\n";
}

// შევამოწმოთ შეიცავს თუ არა გზა ორმაგ სლეშს
$normalized = str_replace('//', '/', $path);
echo "Path with normalized slashes: $normalized\n";

if ($normalized !== $path) {
    echo "Path contains double slashes\n";
}

// შევამოწმოთ XML ფაილი
if (file_exists($path)) {
    $xml = file_get_contents($path);
    echo "File size: " . strlen($xml) . " bytes\n";
    
    // ვცადოთ დავპარსოთ XML
    libxml_use_internal_errors(true);
    $dom = new DOMDocument();
    $result = $dom->loadXML($xml);
    
    if ($result) {
        echo "XML is valid\n";
    } else {
        echo "XML parsing errors:\n";
        foreach (libxml_get_errors() as $error) {
            echo "  Line {$error->line}: {$error->message}\n";
        }
    }
    libxml_clear_errors();
}