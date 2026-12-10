<?php
/**
 * Small hardening that belongs to the theme: hide user enumeration from
 * anonymous visitors. Logged-in editors keep full REST access.
 */

add_filter('rest_endpoints', static function ($endpoints) {
    if (is_user_logged_in()) {
        return $endpoints;
    }
    foreach (array_keys($endpoints) as $route) {
        if (0 === strpos($route, '/wp/v2/users')) {
            unset($endpoints[$route]);
        }
    }
    return $endpoints;
});

// ?author=N redirects reveal usernames; answer with a real 404 instead.
add_action('template_redirect', static function () {
    if (is_admin() || is_user_logged_in()) {
        return;
    }
    if (isset($_GET['author']) || is_author()) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
        global $wp_query;
        $wp_query->set_404();
        status_header(404);
        nocache_headers();
    }
}, 1);

// Do not expose author names in oEmbed responses.
add_filter('oembed_response_data', static function ($data) {
    unset($data['author_name'], $data['author_url']);
    return $data;
});
