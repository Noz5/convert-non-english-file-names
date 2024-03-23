<?php
/*
Plugin Name: Convert Non-English File Names
Description: This plugin automatically converts non-English file names to English or Latin coded names upon upload.
Version: 1.0
Author: Your Name
*/

// Hook into the 'sanitize_file_name' filter
add_filter('sanitize_file_name', 'convert_non_english_file_names', 10, 1);

function convert_non_english_file_names($filename) {
    // Map of characters that require special handling
    $special_characters = array(
        'ʾ' => 'a', // Handle hamza by replacing it with 'a'
        // Add more special characters and their replacements as needed
    );

    // Transliterate non-English characters to ASCII characters
    $converted_filename = transliterator_transliterate('Any-Latin; Latin-ASCII', $filename);
    
    // Replace special characters with their ASCII equivalents
    foreach ($special_characters as $char => $replacement) {
        $converted_filename = str_replace($char, $replacement, $converted_filename);
    }
    
    // Replace spaces with underscores
    $converted_filename = str_replace(' ', '_', $converted_filename);
    
    // Return the converted file name
    return $converted_filename;
}
