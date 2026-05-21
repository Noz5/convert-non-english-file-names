<?php
/*
Plugin Name: Convert Non-English File Names
Description: This plugin automatically converts non-English file names to English or Latin coded names upon upload.
Version: 1.1
Author: Your Name
License: GPLv2
*/

// Prevent direct access to the file
if (!defined('ABSPATH')) {
    exit;
}

// Hook into the 'sanitize_file_name' filter early at priority 9
add_filter('sanitize_file_name', 'convert_non_english_file_names', 9, 1);

function convert_non_english_file_names($filename) {
    // 1. Separate filename from extension so we don't break extensions
    $info = pathinfo($filename);
    $ext  = empty($info['extension']) ? '' : '.' . $info['extension'];
    $name = $info['filename'];

    // 2. Manual overrides for characters needing explicit handling (before transliteration)
    $special_characters = array(
        'ʾ' => 'a', // Handle hamza explicitly
    );
    $name = str_replace(array_keys($special_characters), array_values($special_characters), $name);

    // 3. Transliterate non-English characters to ASCII characters
    $converted_name = transliterator_transliterate('Any-Latin; Latin-ASCII', $name);
    
    // Fallback if transliteration fails or returns empty
    if (!$converted_name) {
        $converted_name = $name;
    }
    
    // 4. Replace spaces with underscores
    $converted_name = str_replace(' ', '_', $converted_name);
    
    // Reconstruct the full filename with its extension
    $clean_filename = $converted_name . $ext;

    // 5. Unhook filter to prevent an infinite loop, run core sanitization, and re-hook
    remove_filter('sanitize_file_name', 'convert_non_english_file_names', 9);
    $final_filename = sanitize_file_name($clean_filename);
    add_filter('sanitize_file_name', 'convert_non_english_file_names', 9, 1);

    return $final_filename;
}