<?php get_header();
?>
    <main class="site-main page-markets-main">
        <section class="hero-section u-mt-header-offset pb-0 pt48">
            <div class="container">
                <h1 class="hero-title"><?php single_cat_title(); ?></h1>
                <div class="hero-subtitle">
                    <?= category_description(); ?>
                </div>
            </div>
        </section>
        <section class="page-markets py-5 pb80 pt80">
            <div class="container">
                <div class="row g-4">

                    <?php

                    $args = [
                            'post_type'      => 'post',
                            'posts_per_page' => get_option('posts_per_page'),
                            'cat' => get_queried_object()->term_id,
                            'meta_query'     => [
                                    'relation' => 'OR',
                                    [
                                            'key'     => 'post_position',
                                            'compare' => 'EXISTS',
                                    ],
                                    [
                                            'key'     => 'post_position',
                                            'compare' => 'NOT EXISTS',
                                    ],
                            ],
                            'orderby'    => 'meta_value_num',
                            'order'      => 'ASC',
                    ];
                    $posts_query = new WP_Query($args);
                    $i = 0;
                    if ($posts_query->have_posts()) :
                        while ($posts_query->have_posts()) :
                            $posts_query->the_post();
                            $category = get_queried_object();
                            $i++;
                            ?>

                                    <?php
                                    $post = get_post();
                                    if (has_post_thumbnail($post)) {
                                        $post_thumbnail_id  = get_post_thumbnail_id( $post );
                                        $post_thumbnail_url = wp_get_attachment_url( $post_thumbnail_id );
                                    }else{
                                            $post_thumbnail_url = get_template_directory_uri() . '/images/no-image.png';
                                        }
                                    ?><div class="col-md-6 col-lg-4">
                                        <a href="<?php the_permalink(); ?>" class="market-card">
                                            <div class="market-img-wrapper">
                                                <img class="market-img"
                                                     title="<?php echo apply_filters('the_title', $post->post_title, $post->ID); ?>"
                                                     alt="<?php echo apply_filters('the_title', $post->post_title, $post->ID); ?>"
                                                     src="<?php echo $post_thumbnail_url; ?>">
                                                <span class="market-number"><?= sprintf('%02d', $i); ?>/<?= sprintf('%02d', $category->count) ?></span>
                                            </div>
                                            <div class="market-body">
                                                <div class="market-header">
                                                    <div class="market-title"><?= apply_filters('the_title', $post->post_title, $post->ID); ?></div>
                                                    <div class="market-dot"></div>
                                                </div>
                                                <p class="market-desc">
                                                    <?= wp_strip_all_tags(get_the_excerpt($post)); ?>
                                                </p>
                                                <span class="market-link">
                                                    View details <i class="bi bi-arrow-up-right"></i>
                                                </span>
                                            </div>
                                        </a>
                                        </div>


                            <?php
                            endwhile; ?>
                        <?php else: ?>
                            <div class="blog_post no-results">
                                <?php esc_html_e('Nothing found!', 'tauro'); ?>
                            </div>
                        <?php endif; ?>


                </div>
            </div>
        </section>
    </main>
<?php get_footer(); ?>