<?php get_header(); ?>

<main>
  <section>
    <?php get_template_part('parts', 'heads', [
      'title' => 'ページが見つかりません',
      'image_url' => get_stylesheet_directory_uri() . '/images/404-head.jpg',
    ]); ?>

    <div class="inner-wrap letter-area letter-404">
      <p>
        お探しのページは、削除されたか、名前が変更された可能性があります。<br>
        直接アドレスを入力された場合は、アドレスが正しく入力されているかもう一度ご確認下さい。</p>
      <p>ブラウザの再読込みを行ってもこのページが表示される場合は、<a href="<?php echo esc_url(home_url('/')) ?>">トップページ</a>から目的のページをお探しください。
      </p>
    </div>
  </section>

  <?php get_footer(); ?>