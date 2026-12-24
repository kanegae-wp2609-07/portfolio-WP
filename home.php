<?php get_header(); ?>

<main>
  <section>
    <?php if (have_posts()): ?>
      <?php while (have_posts()): the_post(); ?>

        <div class="head">
          <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/works-head.jpg" alt="">
          <div class="inner-wrap">
            <h2 class="heading-text heading-copy">Works</h2>
          </div>
        </div>
        <div class="inner-wrap">
          <?php if (have_posts()): ?>
            <ul class="works-list">
              <?php
              while (have_posts()): the_post();
                get_template_part('parts', 'workposts');
              endwhile;
              ?>
            </ul>
          <?php else: ?>
            <P>作品はありません。</P>
          <?php endif; ?>
        </div>

      <?php endwhile; ?>
    <?php endif; ?>
  </section>

  <?php get_footer(); ?>