<!-- 自作のJS読み込み -->
<?php
function my_scripts()
{
    wp_enqueue_script('main-script', get_stylesheet_directory_uri() . '/js/script.js', array(), '1.0.0', true);
}
add_action('wp_enqueue_scripts', 'my_scripts');

// 管理画面　アイキャッチ画像の設定領域
function theme_setup(){
    add_theme_support('post-thumbnails');
}
add_action('after_setup_theme','theme_setup');