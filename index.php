<?php get_header(); ?>

<main>
  <section>
    <?php if (have_posts()): ?>
      <?php while (have_posts()): the_post(); ?>

        <div class="head">
          <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/contact-head2.jpg" alt="">
          <div class="inner-wrap">
            <?php if (is_page('privacy')): ?>
              <h2 data-title="Privacy Policy" class="heading-text heading-copy"><?php the_title(); ?></h2>
            <?php else: ?>
              <h2 data-title="<?php echo ucwords($post->post_name); ?>" class="heading-text heading-copy"><?php the_title(); ?></h2>
            <?php endif; ?>
          </div>
        </div>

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