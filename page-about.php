<?php get_header(); ?>

<main>
  <section>
    <?php if (have_posts()): ?>
      <?php while (have_posts()): the_post(); ?>

        <div class="head">
          <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/about-head.jpg" alt="">
          <div class="inner-wrap">
            <h2 class="heading-text heading-copy">About</h2>
          </div>
        </div>

        <div class="inner-wrap about-list">
          <div class="portrait">
            <?php if (has_post_thumbnail()): ?>
              <?php the_post_thumbnail('full'); ?>
            <?php else: ?>
              <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/about-port.jpg" alt="">
            <?php endif ?>
            <p class="main-text">
              <?php echo esc_html(SCF::get('about-name')); ?>
            </p>
          </div>

          <ul>
            <li>
              <h3 class="main-text">自己紹介</h3>
              <p class="letter-area">
                <?php echo nl2br(esc_html(SCF::get('about-self'))); ?>
              </p>
            </li>
            <li>
              <h3 class="main-text">スキル一覧</h3>
              <p class="letter-area">
                <?php echo esc_html(SCF::get('about-skill')); ?>
              </p>
            </li>
            <li>
              <h3 class="main-text">資格</h3>
              <div class="letter-area">
                <?php $certification = SCF::get('certification-group'); ?>
                <?php foreach ($certification as $fields): ?>
                  <p><?php echo $fields['about-ym']; ?></p>
                  <p><?php echo $fields['about-certification']; ?></p>
                <?php endforeach; ?>
              </div>
            </li>
          </ul>
        </div>
        
      <?php endwhile; ?>
    <?php endif; ?>
  </section>

  <?php get_footer(); ?>