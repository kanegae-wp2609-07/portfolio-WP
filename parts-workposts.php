          <li>
            <a href="<?php the_permalink(); ?>">
              <?php if(has_post_thumbnail()): ?>
                <?php the_post_thumbnail('thumbnail'); ?>
                <?php else: ?>
              <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/tentative.jpg" alt="">
              <?php endif; ?>
              <p class="main-text"><?php the_title(); ?></p>
            </a>
          </li>
          