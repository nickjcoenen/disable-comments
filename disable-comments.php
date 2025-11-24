<?php
/*
Plugin Name: Disable Comments
Description: Completely disables all WordPress comment functionality (frontend, backend, REST API, XML-RPC).
Author: Nick Coenen - Expliciet
Version: 1.0.0
*/

if (!defined('ABSPATH')) {
    exit;
}

if (!function_exists('dc_remove_comment_support_for_all_types')) {
    /**
     * Strip comment and trackback support from every registered post type.
     */
    function dc_remove_comment_support_for_all_types(): void
    {
        foreach (get_post_types() as $post_type) {
            if (post_type_supports($post_type, 'comments')) {
                remove_post_type_support($post_type, 'comments');
            }

            if (post_type_supports($post_type, 'trackbacks')) {
                remove_post_type_support($post_type, 'trackbacks');
            }
        }
    }
}

add_action('init', 'dc_remove_comment_support_for_all_types', 0);
add_action('switch_blog', 'dc_remove_comment_support_on_switch', 10, 3);

/**
 * Ensure comment support stays disabled when switching blogs in multisite.
 */
function dc_remove_comment_support_on_switch($new_blog_id = null, $prev_blog_id = null, $new_blog = null): void
{
    unset($new_blog_id, $prev_blog_id, $new_blog);
    dc_remove_comment_support_for_all_types();
}

// Close comments and pings on the front-end and short-circuit comment templates/forms.
add_filter('comments_open', '__return_false', 20, 2);
add_filter('pings_open', '__return_false', 20, 2);
add_filter('comments_array', '__return_empty_array', 10, 2);
add_filter('comments_template', 'dc_disable_comments_template', 20);
add_filter('comment_form_defaults', 'dc_disable_comment_form', 20);
add_filter('comment_form_fields', '__return_empty_array', 20);
add_filter('comment_form_submit_button', '__return_empty_string', 20);
add_filter('feed_links_show_comments_feed', '__return_false', 20, 2);

/**
 * Replace the comments template with a noop file.
 */
function dc_disable_comments_template(string $template): string
{
    unset($template);
    return '';
}

/**
 * Empty out default comment form strings so wp_comment_form renders nothing.
 */
function dc_disable_comment_form(array $defaults): array
{
    $defaults['comment_field']        = '';
    $defaults['comment_notes_before'] = '';
    $defaults['comment_notes_after']  = '';
    $defaults['must_log_in']          = '';
    $defaults['title_reply']          = '';
    $defaults['cancel_reply_link']    = '';
    $defaults['submit_field']         = '';
    $defaults['comment_form_before']  = '';
    $defaults['comment_form_after']   = '';
    $defaults['submit_button']        = '';
    return $defaults;
}

// Remove comments page in admin menu.
add_action('admin_menu', function (): void
{
    remove_menu_page('edit-comments.php');
});

// Remove comments from the admin bar regardless of visibility context.
add_action('admin_bar_menu', function ($wp_admin_bar): void
{
    if ($wp_admin_bar instanceof WP_Admin_Bar) {
        $wp_admin_bar->remove_node('comments');
    }
}, 999);

// Hide the front-end admin bar for users that only had access to comments.
add_filter('show_admin_bar', function ($show)
{
    if (!is_admin() && !current_user_can('edit_posts')) {
        return false;
    }
    return $show;
});

// Disable REST API comment endpoints.
add_filter('rest_endpoints', function ($endpoints)
{
    foreach ($endpoints as $route => $details) {
        if (strpos($route, '/comments') !== false) {
            unset($endpoints[$route]);
        }
    }

    return $endpoints;
});

// Disable XML-RPC comment and pingback methods.
add_filter('xmlrpc_methods', function ($methods)
{
    $blocked_methods = [
        'wp.newComment',
        'wp.editComment',
        'wp.deleteComment',
        'wp.getComment',
        'wp.getComments',
        'pingback.ping',
        'pingback.extensions.getPingbacks',
    ];

    foreach ($blocked_methods as $method) {
        if (isset($methods[$method])) {
            unset($methods[$method]);
        }
    }

    return $methods;
});