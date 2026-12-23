<?php get_header(); ?>

<main>
  <section>
    <?php if (have_posts()): ?>
      <?php while (have_posts()): the_post(); ?>

        <div class="head">
          <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/works-detail-head2.jpg" alt="">
          <div class="inner-wrap">
            <h2 class="heading-text heading-copy">作品詳細</h2>
          </div>
        </div>

        <div class="inner-wrap">
          <p class="return-btn">
            <a href="<?php echo esc_url(home_url('/')); ?>works/" class="hover-btn">
              <img class="btn-head" src="<?php echo get_stylesheet_directory_uri(); ?>/images/return.svg" alt="前のページへ戻る">
              <img class="btn-hover" src="<?php echo get_stylesheet_directory_uri(); ?>/images/return-change.svg" alt="">
            </a>
          </p>
        </div>

        <div class="inner-wrap detail-list">
          <div class="portrait">
            <?php if (has_post_thumbnail()): ?>
              <?php the_post_thumbnail('full'); ?>
            <?php else: ?>
              <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/tentative.jpg" alt="">
            <?php endif ?>
            <p class="main-text">
              <?php echo esc_html(SCF::get('work-title')); ?>
            </p>
          </div>
          <ul>
            <li>
              <h3 class="main-text">作品概要</h3>
              <p class="letter-area">
                <?php echo esc_html(SCF::get('work-detail')); ?>
              </p>
            </li>
            <li>
              <h3 class="main-text">制作期間</h3>
              <p class="letter-area">
                <?php echo nl2br(esc_html (SCF::get('work-period'))); ?>
              </p>
            </li>
            <li>
              <h3 class="main-text">使用ツール</h3>
              <p class="letter-area">
                <?php echo esc_html(SCF::get('work-tools')); ?>
              </p>
            </li>
            <li>
              <h3 class="main-text">使用言語</h3>
              <p class="letter-area">
                <?php echo esc_html(SCF::get('work-words')); ?>
              </p>
            </li>
            <li>
              <h3 class="main-text">工夫したポイント</h3>
              <p class="letter-area">
                <?php echo esc_html(SCF::get('work-point')); ?>
              </p>
            </li>
            <li>
              <h3 class="main-text">サイトURL</h3>
              <p class="letter-area">
                <?php echo esc_html(SCF::get('work-site')); ?>
              </p>
            </li>
          </ul>
        </div>

      <?php endwhile; ?>
    <?php endif; ?>
  </section>

  <?php get_footer(); ?>