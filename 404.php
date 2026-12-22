<?php get_header(); ?>

  <main>
    <section>
      <div class="head">
        <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/contact-head2.jpg" alt="">
        <div class="inner-wrap">
          <h2 class="heading-text heading-copy">ページが見つかりません</h2>
        </div>
      </div>
      <div class="inner-wrap letter-area letter-404">
        <p>
          お探しのページは、削除されたか、名前が変更された可能性があります。<br>
          直接アドレスを入力された場合は、アドレスが正しく入力されているかもう一度ご確認下さい。</p>
        <p>ブラウザの再読込みを行ってもこのページが表示される場合は、<a href="<?php echo esc_url(home_url('/')) ?>">トップページ</a>から目的のページをお探しください。
        </p>

      </div>
    </section>

   <?php get_footer(); ?>