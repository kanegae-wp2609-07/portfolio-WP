        <div class="bottom-area">
          <div class="inner-wrap">
            <p class="top-arrow">
              <a href="#top" class="hover-btn">
                <img class="btn-head" src="<?php echo get_stylesheet_directory_uri(); ?>/images/toparrow.svg" alt="ページの先頭へ戻る">
                <img class="btn-hover" src="<?php echo get_stylesheet_directory_uri(); ?>/images/toparrow-change.svg" alt="">
              </a>
            </p>
            <footer class="footer">
              <small>© 2026 Hanako Yamada</small>
            </footer>
          </div>
        </div>

        <?php if (is_front_page()): ?>
          </div>
          </div>
        <?php endif; ?>

        </main>
        <?php wp_footer(); ?>
        </body>

        </html>