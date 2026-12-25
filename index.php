<?php get_header(); ?>

<main>
  <section>
    <?php if (have_posts()): ?>
      <?php while (have_posts()): the_post(); ?>

        <?php
        $is_privacy = is_page('privacy');

        $data_title = $is_privacy
          ? 'Privacy Policy'
          : ucwords(get_post_field('post_name', get_the_ID()));

        $head_img = SCF::get('head-img', get_the_ID());

        get_template_part('parts', 'heads', [
          'title' => get_the_title(),
          'data_title' => $data_title,
          'image' => $head_img,
          'image_url' => '',
        ]); ?>

        <div class="inner-wrap">
          <?php if (is_page('privacy')): ?>
            <div class="privacy-wrapper letter-area">
              <?php the_content(); ?>
            </div>
          <?php else: ?>
            <?php the_content(); ?>
          <?php endif; ?>
        </div>

      <?php endwhile; ?>
    <?php endif; ?>
  </section>

  <?php get_footer(); ?>