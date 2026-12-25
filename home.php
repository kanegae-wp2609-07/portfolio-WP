<?php get_header(); ?>

<main>
  <section>
    <?php
    $works_page_id = 51;
    $works_head_img = SCF::get('head-img', $works_page_id);
    get_template_part('parts', 'heads', [
      'title' => 'Works',
      'image' => $works_head_img,
    ]); ?>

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
  </section>

  <?php get_footer(); ?>