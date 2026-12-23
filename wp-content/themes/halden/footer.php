    <!-- Footer -->
    <footer class="foot">
        <div class="foot__big">
            Make it <span class="serif">heard.</span>
        </div>

        <span class="label">© Halden sound studio 2026</span>
        <span class="label">Copenhagen — Remote</span>
        <span class="label">hello@halden.studio</span>
    </footer>

    <?php wp_footer(); ?>

    <!-- Custom Cursor -->
    <div class="cursor" aria-hidden="true">
        <span class="cursor__label">Open</span>
    </div>

    <?php if (is_front_page()) : ?>
        <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <?php endif; ?>
    <script src="<?php echo esc_url(get_template_directory_uri()); ?>/html-design/js/main.js"></script>
    </body>

    </html>