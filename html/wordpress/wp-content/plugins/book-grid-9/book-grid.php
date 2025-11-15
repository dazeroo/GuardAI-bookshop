<?php
/**
 * Plugin Name: Book Grid (9 items)
 * Description: Shortcode [book_grid] — shows 9 'book' posts in a responsive card grid.
 * Version: 1.0.0
 * Author: ChatGPT Helper
 * License: GPL2+
 */

if ( ! defined('ABSPATH') ) { exit; }

// Enqueue minimal styles
add_action('wp_enqueue_scripts', function(){
    wp_register_style('book-grid-9-style', plugins_url('book-grid.css', __FILE__), [], '1.0.0');
    wp_enqueue_style('book-grid-9-style');
});

// Shortcode: [book_grid]
add_shortcode('book_grid', function($atts = []){
    $q = new WP_Query([
        'post_type'      => 'book',
        'posts_per_page' => 9,
        'no_found_rows'  => true,
    ]);

    if ( ! $q->have_posts() ) {
        return '<p>등록된 책이 없습니다.</p>';
    }

    ob_start();
    echo '<div class="bs-grid">';
    while ( $q->have_posts() ) { $q->the_post();
        $img = get_the_post_thumbnail(get_the_ID(), 'medium_large', ['class'=>'bs-card-img', 'loading'=>'lazy']);
        echo '<article class="bs-card">';
        echo $img ? $img : '<div class="bs-card-img bs-card-img--placeholder"></div>';
        echo '<div class="bs-card-body">';
        echo '<h3 class="bs-card-title">' . esc_html(get_the_title()) . '</h3>';
        $author = get_post_meta(get_the_ID(), 'author', true);
        if ( empty($author) ) { $author = get_the_author(); }
        if ( ! empty($author) ) {
            echo '<div class="bs-card-sub">' . esc_html($author) . '</div>';
        }
        echo '</div>';
        echo '</article>';
    }
    echo '</div>';
    wp_reset_postdata();
    return ob_get_clean();
});
