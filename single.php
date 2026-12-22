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
          <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/tentative.jpg" alt="">
          <p class="main-text">作品名</p>
        </div>
        <ul>
          <li>
            <h3 class="main-text">作品概要</h3>
            <p class="letter-area"></p>
          </li>
          <li>
            <h3 class="main-text">制作期間</h3>
            <p class="letter-area">企画・設計 : h
              <br>デザイン : h
              <br>コーディング : h
            </p>
          </li>
          <li>
            <h3 class="main-text">使用ツール</h3>
            <p class="letter-area">figma / VScode / GitHub</p>
          </li>
          <li>
            <h3 class="main-text">使用言語</h3>
            <p class="letter-area">HTML / CSS / Java Script</p>
          </li>
          <li>
            <h3 class="main-text">工夫したポイント</h3>
            <p class="letter-area"></p>
          </li>
          <li>
            <h3 class="main-text">サイトURL</h3>
            <p class="letter-area"></p>
          </li>
        </ul>
      </div>

      <?php endwhile; ?>
    <?php endif; ?>
    </section>

    <?php get_footer(); ?>