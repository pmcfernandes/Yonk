<?php

if (!defined('ABSPATH')) {
    exit;
}

/**
 * The template for displaying 404 errors (not found).
 *
 * Sends a real 404 error instead of rendering a page.
 *
 * @package WordPress
 * @subpackage YonkTheme
 * @since 1.0
 */

status_header(404);
nocache_headers();

?>
