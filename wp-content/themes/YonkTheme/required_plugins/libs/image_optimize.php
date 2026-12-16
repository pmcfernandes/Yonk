<?php

    if (!defined('ABSPATH')) {
        exit;
    }

    /**
     * Optimize image on upload using the resmush.it API.
     *
     * Note: the image is sent to a third party service (resmush.it).
     * Do not enable for sites with private/sensitive media.
     *
     * @param array $file Upload data (file, url, type).
     * @return array
     */
    function Yonk_optimize_image_on_upload($file)
    {
        // Only process images
        if (!preg_match('/(jpg|jpeg|png|gif)$/i', $file['file'])) {
            return $file;
        }

        // Prepare the API request
        $api_url = 'https://api.resmush.it/ws.php';
        $image_url = $file['url'];

        $protocol = is_ssl() ? 'https' : 'http';
        $host = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : '';

        // Send the request to resmush.it API
        $response = wp_remote_get(add_query_arg('img', $image_url, $api_url), array(
            'timeout' => 30,
            'headers' => array(
                'user-agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/58.0.3029.110 Safari/537.3',
                'referer' => $protocol . '://' . $host
            )
        ));

        // Check for errors
        if (is_wp_error($response)) {
            error_log('Resmush.it API Error: ' . $response->get_error_message());
            return $file;
        }

        $body = wp_remote_retrieve_body($response);
        $data = json_decode($body, true);

        // Check if optimization was successful
        if (!isset($data['dest']) || empty($data['dest'])) {
            error_log('Resmush.it API did not return an optimized image URL');
            return $file;
        }

        $optimized_image_url = esc_url_raw($data['dest']);

        // Only download from the expected API host.
        if (parse_url($optimized_image_url, PHP_URL_HOST) !== 'api.resmush.it') {
            error_log('Resmush.it API returned an unexpected URL: ' . $optimized_image_url);
            return $file;
        }

        // Download the optimized image
        $optimized_image = wp_remote_get($optimized_image_url, array('timeout' => 30));
        if (is_wp_error($optimized_image)) {
            error_log('Failed to download optimized image: ' . $optimized_image->get_error_message());
            return $file;
        }

        $optimized_image_content = wp_remote_retrieve_body($optimized_image);

        if (!$optimized_image_content || !file_put_contents($file['file'], $optimized_image_content)) {
            error_log('Failed to save optimized image: ' . $file['file']);
        } else {
            $file['size'] = filesize($file['file']);
        }

        return $file;
    }

    add_filter('wp_handle_upload', 'Yonk_optimize_image_on_upload');
