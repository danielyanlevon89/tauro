<?php get_header(); ?>
    <main class="site-main page-common-content">
        
                <?php
                if (!function_exists('dynamic_sidebar') || !dynamic_sidebar('page-sidebar')) : endif;
                ?>


            <div class="container">
                <?php
                the_content();
                ?>
            </div>


    </main>

<?php get_footer(); ?>