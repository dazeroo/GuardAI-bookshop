<?php
/**
 * Plugin Name: Book CPT Enabler
 * Description: Registers the custom post type "book" so Books 메뉴가 항상 보이도록 합니다.
 * Version: 1.0.0
 * Author: 지윤
 */

if ( ! defined('ABSPATH') ) { exit; }

add_action('init', 'bce_register_book_cpt', 0);
function bce_register_book_cpt(){
  if ( post_type_exists('book') ) return;

  register_post_type('book', [
    'labels' => [
      'name' => 'Books',
      'singular_name' => 'Book',
      'add_new' => 'Add New Book',
      'edit_item' => 'Edit Book',
      'new_item' => 'New Book',
      'view_item' => 'View Book',
      'search_items' => 'Search Books',
    ],
    'public' => true,
    'publicly_queryable' => true,
    'show_ui' => true,
    'show_in_menu' => true,
    'menu_icon' => 'dashicons-book',
    'show_in_rest' => true,
    'supports' => ['title','editor','thumbnail','excerpt','comments'],
    'rewrite' => ['slug'=>'book','with_front'=>false],
  ]);
}

add_action('init', function(){
  if ( get_option('bce_rewrite_flushed') !== '1' ) {
    flush_rewrite_rules();
    update_option('bce_rewrite_flushed', '1');
  }
}, 20);

