<?php get_header(); ?>
    <main class="site-main page-common-content">
        
                <?php
                if (!function_exists('dynamic_sidebar') || !dynamic_sidebar('page-sidebar')) : endif;
                ?>

        <section class="hero-section">
            <div class="container">
                <?php
                the_content();
                ?>
            </div>
        </section>

    </main>

<?php get_footer(); ?>