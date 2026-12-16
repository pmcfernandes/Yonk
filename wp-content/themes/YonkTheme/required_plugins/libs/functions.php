<?php

    if (!defined('ABSPATH')) {
        exit;
    }

    /**
     * Load template
     *
     * @param string $template_name
     * @param string $part_name
     * @return void|string
     */
    function load_template_part($template_name, $part_name = null) {
        ob_start();
        get_template_part($template_name, $part_name);
        $var = ob_get_contents();
        ob_end_clean();
        return $var;
    }

    /**
     * Add search result heading showing x - x of y results
     *
     * @return string
     */
    function search_results_heading() {
        global $wp_query;
        $paged = get_query_var('paged') ? absint(get_query_var('paged')) : 1;
        $per_page = (int) get_query_var('posts_per_page');

        if ($per_page <= 0) {
            $per_page = (int) get_option('posts_per_page');
        }
        if ($per_page <= 0) {
            $per_page = 10;
        }

        $found_posts = (int) $wp_query->found_posts;
        $start = 1 + $per_page * ($paged - 1);
        $end   = min($start + $per_page - 1, $found_posts);

        return sprintf(
            /* translators: 1: first result number, 2: last result number, 3: total results. */
            __('Showing %1$d-%2$d of %3$d results', 'yonktheme'),
            $start,
            $end,
            $found_posts
        );
    }
