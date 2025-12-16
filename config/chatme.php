<?php

return [
    /*
    |--------------------------------------------------------------------------
    | ChatMe Configuration
    |--------------------------------------------------------------------------
    |
    | This file contains the configuration for ChatMe SDK integration.
    | You can customize the appearance and behavior of the chat widget.
    |
    */

    // Enable/disable ChatMe widget
    'enabled' => env('CHATME_ENABLED', false),

    // ChatMe ID for different schools
    'id' => env('CHATME_ID', ''),

    // Widget position: 'left' or 'right'
    'position' => env('CHATME_POSITION', 'right'),

    // Offset from left/right edge (supports px, vw, rem, em, %)
    'offset' => env('CHATME_OFFSET', '30px'),

    // Button size
    'button_size' => env('CHATME_BUTTON_SIZE', '48px'),

    // Widget dimensions
    'height' => env('CHATME_HEIGHT', '500px'),
    'width' => env('CHATME_WIDTH', '300px'),

    // Custom SVG icon (optional)
    'custom_icon' => env('CHATME_CUSTOM_ICON', ''),

    // School-specific configurations
    'schools' => [
        'vov' => [
            'id' => env('CHATME_ID', 'e997ced39b1110a51e67b3c695543e90'),
            'position' => env('CHATME_POSITION', 'right'),
            'offset' => env('CHATME_OFFSET', '30px'),
        ],
        'mtu' => [
            'id' => env('CHATME_ID', '36e211b415d69559afa95bdc356d0938'),
            'position' => env('CHATME_POSITION', 'right'),
            'offset' => env('CHATME_OFFSET', '30px'),
        ],
        'cyberuni' => [
            'id' => env('CHATME_ID', '79ee7d0635be5aa3c24ae03d1ad66dc0'),
            'position' => env('CHATME_POSITION', 'right'),
            'offset' => env('CHATME_OFFSET', '30px'),
        ],
        'default' => [
            'id' => env('CHATME_ID', '2b3537ee395b403d7875b21465c2043a'),
            'position' => env('CHATME_POSITION', 'right'),
            'offset' => env('CHATME_OFFSET', '30px'),
        ],
    ],
];
