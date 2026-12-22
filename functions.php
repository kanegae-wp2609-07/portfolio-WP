<?php
function my_scripts()
{
    wp_enqueue_script('main-script', get_stylesheet_directory_uri() . '/js/script.js', array(), '1.0.0', true);
}
add_action('wp_enqueue_scripts', 'my_scripts');
?>