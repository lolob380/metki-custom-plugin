<?php
if (!defined('ABSPATH')) { exit; }

/**
 * Example shortcode: [metki_test]
 */
add_shortcode('metki_test', function () {
    return '<div class="metki-test">Metki Custom is active ✅</div>';
});

/**
 * Example shortcode with attributes: [metki_echo text="Hola"]
 */
add_shortcode('metki_echo', function ($atts) {
    $atts = shortcode_atts(['text' => ''], $atts);
    return '<pre class="metki-echo">' . esc_html($atts['text']) . '</pre>';
});