<?php get_header(); ?>

  <main>
    <section>
      <div class="head">
        <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/works-head.jpg" alt="">
        <div class="inner-wrap">
          <h2 class="heading-text heading-copy">Works</h2>
        </div>
      </div>
      <div class="inner-wrap">
        <?php if(have_posts()): ?>
        <ul class="works-list">
          <li>
            <a href="works-detail.html" data-title="作品名" data-img="images/tentative.jpg" data-desc="説明文">
              <img src="images/tentative.jpg" alt="">
              <p class="main-text">作品名</p>
            </a>
          </li>
          <li>
            <a href="#" data-title="作品名" data-img="images/tentative.jpg" data-desc="説明文">
              <img src="images/tentative.jpg" alt="">
              <p class="main-text">作品名</p>
            </a>
          </li>
          <li>
            <a href="#" data-title="作品名" data-img="images/tentative.jpg" data-desc="説明文">
              <img src="images/tentative.jpg" alt="">
              <p class="main-text">作品名</p>
            </a>
          </li>
          <li>
            <a href="#" data-title="作品名" data-img="images/tentative.jpg" data-desc="説明文">
              <img src="images/tentative.jpg" alt="">
              <p class="main-text">作品名</p>
            </a>
          </li>
          <li>
            <a href="#" data-title="作品名" data-img="images/tentative.jpg" data-desc="説明文">
              <img src="images/tentative.jpg" alt="">
              <p class="main-text">作品名</p>
            </a>
          </li>
          <li>
            <a href="#" data-title="作品名" data-img="images/tentative.jpg" data-desc="説明文">
              <img src="images/tentative.jpg" alt="">
              <p class="main-text">作品名</p>
            </a>
          </li>
        </ul>
        <?php endif; ?>
      </div>
    </section>



    <?php get_footer(); ?>