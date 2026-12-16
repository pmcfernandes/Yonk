<?php

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Restrict public access to the REST API.
 *
 * Logged in users keep full access; everyone else receives a proper
 * 403 WP_Error instead of a hard die(), so legitimate consumers
 * (oEmbed, plugins) can handle it gracefully.
 */
function Yonk_disable_wp_rest_api($access) {
    if (true === $access || is_user_logged_in()) {
        return $access;
    }

    return new WP_Error(
        'rest_cannot_access',
        __('REST API is restricted to authenticated users.', 'yonktheme'),
        array('status' => 403)
    );
}

add_filter('rest_authentication_errors', 'Yonk_disable_wp_rest_api');
