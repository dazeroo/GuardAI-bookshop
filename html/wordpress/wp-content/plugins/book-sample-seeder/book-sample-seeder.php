<?php
/**
 * Plugin Name: Book Sample Seeder (9 items)
 * Description: On activation, creates 9 sample 'book' posts with author meta and a placeholder thumbnail.
 * Version: 1.0.0
 * Author: ChatGPT Helper
 * License: GPL2+
 */

if ( ! defined('ABSPATH') ) { exit; }

register_activation_hook(__FILE__, function(){
    // Ensure post type 'book' exists
    if ( ! post_type_exists('book') ) {
        register_post_type('book', [
            'labels' => ['name' => 'Books', 'singular_name' => 'Book'],
            'public' => true,
            'show_in_rest' => true,
            'supports' => ['title','editor','thumbnail','excerpt','comments'],
            'rewrite' => ['slug' => 'book'],
        ]);
        flush_rewrite_rules(false);
    }

    // Create/ensure upload of placeholder image and get attachment ID
    $attach_id = 0;
    $uploads = wp_upload_dir();
    $dest = trailingslashit($uploads['path']) . 'book-placeholder.png';
    if ( ! file_exists($dest) ) {
        // Copy plugin image to uploads dir
        $src = plugin_dir_path(__FILE__) . 'placeholder.png';
        if ( copy($src, $dest) ) {
            $filetype = wp_check_filetype('book-placeholder.png', null);
            $attachment = [
                'post_mime_type' => $filetype['type'],
                'post_title'     => 'Book Placeholder',
                'post_content'   => '',
                'post_status'    => 'inherit'
            ];
            $attach_id = wp_insert_attachment($attachment, $dest);
            require_once(ABSPATH . 'wp-admin/includes/image.php');
            $attach_data = wp_generate_attachment_metadata($attach_id, $dest);
            wp_update_attachment_metadata($attach_id, $attach_data);
        }
    } else {
        // Try to find existing attachment by file name
        $attach = get_posts([
            'post_type' => 'attachment',
            'name'      => 'book-placeholder',
            'posts_per_page' => 1,
        ]);
        if ($attach) { $attach_id = $attach[0]->ID; }
    }

    // Sample data
    $books = [
        ['title'=>'아몬드','author'=>'손원평','content'=>'감정을 느끼지 못하는 소년 윤재의 이야기...'],
        ['title'=>'종의 기원','author'=>'정유정','content'=>'살인자의 피를 이어받은 소년의 심리 이야기...'],
        ['title'=>'우리가 빛의 속도로 갈 수 없다면','author'=>'김초엽','content'=>'한국 SF 단편집. 빛보다 빠른 여행을 다루다.'],
        ['title'=>'완득이','author'=>'김려령','content'=>'고등학생 완득이의 성장 이야기.'],
        ['title'=>'달러구트 꿈 백화점','author'=>'이미예','content'=>'꿈을 사고파는 백화점에서 벌어지는 따뜻한 이야기.'],
        ['title'=>'미드나이트 라이브러리','author'=>'매트 헤이그','content'=>'삶과 선택의 의미를 찾아가는 여정.'],
        ['title'=>'파친코','author'=>'이민진','content'=>'재일 조선인 가족의 세대를 아우르는 대서사.'],
        ['title'=>'82년생 김지영','author'=>'조남주','content'=>'한국 사회 여성의 삶을 보여주는 이야기.'],
        ['title'=>'해리포터와 마법사의 돌','author'=>'J.K. 롤링','content'=>'호그와트에 입학한 해리포터의 모험 이야기.'],
    ];

    foreach ($books as $b) {
        // Avoid duplicates by title
        $exists = get_page_by_title($b['title'], OBJECT, 'book');
        if ($exists) { continue; }

        $post_id = wp_insert_post([
            'post_title'   => $b['title'],
            'post_content' => $b['content'],
            'post_status'  => 'publish',
            'post_type'    => 'book',
        ]);

        if ($post_id && ! is_wp_error($post_id)) {
            // author meta
            update_post_meta($post_id, 'author', $b['author']);
            // set thumbnail
            if ($attach_id) {
                set_post_thumbnail($post_id, $attach_id);
            }
        }
    }
});
