<?php

if (!defined('ABSPATH')) {
    exit;
}

/**
 * QR Code shortcode.
 *
 * Usage: [qrcode text="..." width="150" height="150"]
 *
 * @param array $atts Shortcode attributes.
 * @return string
 */
function qrcode_func($atts) {
    $a = shortcode_atts(array(
        'text'   => 'put your text here',
        'width'  => '150',
        'height' => '150'
    ), $atts, 'qrcode');

    $width  = absint($a['width']);
    $height = absint($a['height']);

    if (!$width) {
        $width = 150;
    }
    if (!$height) {
        $height = 150;
    }

    $url = esc_url('https://api.qrserver.com/v1/create-qr-code/?size=' . $width . 'x' . $height . '&data=' . rawurlencode($a['text']));

    return '<img src="' . $url . '" alt="' . esc_attr($a['text']) . '" width="' . $width . '" height="' . $height . '" loading="lazy" />';
}

add_shortcode('qrcode', 'qrcode_func');
