<?php
// Script to move assets and data to correct locations

$source_json = __DIR__ . '/quotes_data.json';
$dest_json_dir = __DIR__ . '/data';
$dest_json = $dest_json_dir . '/quotes_data.json';

// Ensure data directory exists
if (!is_dir($dest_json_dir)) {
    mkdir($dest_json_dir, 0755, true);
}

// Move JSON
if (file_exists($source_json)) {
    if (rename($source_json, $dest_json)) {
        echo "Moved quotes_data.json to data/\n";
    } else {
        echo "Failed to move quotes_data.json\n";
    }
} else {
    echo "quotes_data.json not found in root (might be already moved)\n";
}

// Move Images
$source_img_dir = __DIR__ . '/extracted_apk/assets/img';
$dest_img_dir = __DIR__ . '/assets/img';

if (!is_dir($dest_img_dir)) {
    mkdir($dest_img_dir, 0755, true);
}

if (is_dir($source_img_dir)) {
    $images = glob($source_img_dir . '/*.{jpg,png}', GLOB_BRACE);
    foreach ($images as $image) {
        $filename = basename($image);
        if (copy($image, $dest_img_dir . '/' . $filename)) {
            echo "Copied $filename\n";
        } else {
            echo "Failed to copy $filename\n";
        }
    }
} else {
    echo "Source image directory not found: $source_img_dir\n";
}

echo "Asset Setup Complete.\n";
