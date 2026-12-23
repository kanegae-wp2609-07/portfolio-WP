<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="<?php echo get_stylesheet_directory_uri(); ?>/css/reset.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=Google+Sans:ital,opsz,wght@0,17..18,400..700;1,17..18,400..700&family=Kripa:wght@100..900&family=Noto+Sans+JP:wght@100..900&family=Zen+Maru+Gothic:wght@300;400;500;700;900&display=swap"
    rel="stylesheet">
  <link rel="stylesheet" href="<?php echo get_stylesheet_directory_uri(); ?>/style.css">
  <?php wp_head(); ?>
</head>

<body>
  <header class="header">
    <div class="inner-wrap">
      <button id="menu-btn" class="menu-btn hover-btn" type="button" aria-label="メニュー開閉">
        <img class="btn-head" src="<?php echo get_stylesheet_directory_uri(); ?>/images/menuhan.svg" alt="">
        <img class="btn-hover" src="<?php echo get_stylesheet_directory_uri(); ?>/images/menuhan-change.svg" alt="">
      </button>
    </div>
    <nav id="drawer" class="drawer main-text">
      <ul>
        <li><a href="<?php echo esc_url(home_url('/')); ?>">HOME</a></li>
        <li><a href="<?php echo esc_url(home_url('/')); ?>works/"<?php if(is_single() ||is_home())echo ' class="current"'; ?>>Works</a></li>
        <li><a href="<?php echo esc_url(home_url('/')); ?>about/">About</a></li>
        <li><a href="<?php echo esc_url(home_url('/')); ?>contact/"<?php if(is_page('contact'))echo ' class="current"'; ?>>Contact</a></li>
      </ul>
      <p id="menu-close" class="menu-close hover-btn">
        <img class="btn-head" src="<?php echo get_stylesheet_directory_uri(); ?>/images/close.svg" alt="メニューを閉じる">
        <img class="btn-hover" src="<?php echo get_stylesheet_directory_uri(); ?>/images/close-change.svg" alt="">
      </p>
    </nav>
  </header>