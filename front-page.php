<?php get_header(); ?>

<main class="area">
  <?php if (have_posts()): ?>
    <?php while (have_posts()): the_post(); ?>

      <section class="left-area">
        <h1 class="hero">
          <?php if (has_post_thumbnail()): ?>
            <?php the_post_thumbnail('full'); ?>
          <?php else: ?>
            <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/main-head.jpg" alt="メインビジュアル">
          <?php endif ?>
        </h1>
        <div class="hero-copy inner-wrap">
          <?php the_content(); ?>
        </div>
      </section>

      <div class="right-area">
        <div class="inner-wrap">
          <section>
            <ul class="leaf-btn ">
              <li>
                <a href="<?php echo esc_url(home_url('/')); ?>works/" class="hover-btn">
                  <img class="btn btn-head" src="<?php echo get_stylesheet_directory_uri(); ?>/images/leafhead.svg" alt="">
                  <img class="btn-hover" src="<?php echo get_stylesheet_directory_uri(); ?>/images/leafhead-change.svg" alt="">
                  <p class="heading-text leaf-copy">作品紹介</p>
                  <p class="title-text">Works</p>
                </a>
              </li>
              <li>
                <a href="<?php echo esc_url(home_url('/')); ?>about/" class="hover-btn">
                  <img class="btn btn-head" src="<?php echo get_stylesheet_directory_uri(); ?>/images/leafhead.svg" alt="">
                  <img class="btn-hover" src="<?php echo get_stylesheet_directory_uri(); ?>/images/leafhead-change.svg" alt="">
                  <p class="heading-text leaf-copy">自己紹介</p>
                  <p class="title-text">About</p>
                </a>
              </li>
              <li>
                <a href="<?php echo esc_url(home_url('/')); ?>contact/" class="hover-btn">
                  <img class="btn" src="<?php echo get_stylesheet_directory_uri(); ?>/images/leafhead.svg" alt="">
                  <img class="btn-hover" src="<?php echo get_stylesheet_directory_uri(); ?>/images/leafhead-change.svg" alt="">
                  <p class="heading-text leaf-copy">問い合せ</p>
                  <p class="title-text">Contact</p>
                </a>
              </li>
            </ul>
          </section>

        <?php endwhile; ?>
      <?php endif; ?>
      <?php get_footer(); ?>