<?php
if (!defined('ABSPATH')) { exit; }

/**
 * Example REST API endpoint:
 * GET /wp-json/metki/v1/ping  -> { "pong": true, "time": "..." }
 */
add_action('rest_api_init', function () {
    register_rest_route('metki/v1', '/ping', [
        'methods'  => 'GET',
        'callback' => function () {
            return [
                'pong' => true,
                'time' => current_time('mysql'),
            ];
        },
        'permission_callback' => '__return_true',
    ]);
});