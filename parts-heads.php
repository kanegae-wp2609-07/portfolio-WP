          <?php
          $image_url = $args['image_url'] ?? '';
          $head_img = $args['image'] ?? SCF::get('head-img');
          ?>
          <div class="head">
            <?php if ($image_url): ?>
              <img src="<?php echo esc_url($image_url); ?>" alt="">
            <?php elseif ($head_img): ?>
              <?php echo wp_get_attachment_image($head_img, 'full'); ?>
            <?php else: ?>
              <img src="<?php echo esc_url(get_stylesheet_directory_uri() . '/images/dummy-head.jpg'); ?>" alt="">
            <?php endif; ?>

            <div class="inner-wrap">
              <h2
                <?php if (isset($args['data_title'])): ?>
                data-title="<?php echo esc_attr($args['data_title']); ?>"
                <?php endif; ?>
                class="heading-text heading-copy">
                <?php echo esc_html($args['title'] ?? ''); ?>
              </h2>
            </div>
          </div>