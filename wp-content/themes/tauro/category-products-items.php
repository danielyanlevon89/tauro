
    <main class="site-main page-products-item">
        <?php get_template_part('breadcrumbs'); ?>
        <section class="hero-section u-mt-header-offset pt70 pb64">
            <div class="container">
                <div class="row align-items-center g-5">
                    <div class="col-lg-6  order-2 order-lg-1">
                        <h1 class="hero-title"><?php single_cat_title(); ?></h1>
                        <div class="hero-desc">
                            <?= category_description(); ?>
                        </div>
                    </div>
                    <div class="col-lg-6 text-center   order-1 order-lg-2">
                        <?php
                        $category_image = get_term_meta( get_queried_object()->term_id, 'custom_image', true );

                        $image_url = $category_image['url'] ?? '';

                        $upload_dir = wp_upload_dir();

                        $image_path = str_replace(
                                $upload_dir['baseurl'],
                                $upload_dir['basedir'],
                                $image_url
                        );

                        if (!$image_url || !is_file($image_path)) {
                            $image_url = get_template_directory_uri() . '/images/no-image.png';
                        }

                        ?>
                            <div class="category-img-wrapper">
                                <img class="hero-img"
                                     title="<?php single_cat_title(); ?>"
                                     alt="<?php single_cat_title(); ?>"
                                     src="<?= $image_url; ?>">
                            </div>

                    </div>
                </div>
            </div>
        </section>
        <section class="products-section py-5 pt48 pb48">
            <div class="container">
                <div class="row g-5">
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

                    if ($posts_query->have_posts()) :
                        while ($posts_query->have_posts()) :
                            $posts_query->the_post();
                            ?>
                                <div class="col-md-6 col-lg-4">
                                    <?php
                                    $post = get_post();
                                    if (has_post_thumbnail($post)) {
                                    $post_thumbnail_id = get_post_thumbnail_id($post);
                                    $post_thumbnail_url = wp_get_attachment_url($post_thumbnail_id);
                                    }else{
                                        $post_thumbnail_url = get_template_directory_uri() . '/images/no-image.png';
                                    }
                                    $feature_description = get_post_meta($post->ID, 'feature_short_description', true);
                                    $feature_description = !empty($feature_description) ? $feature_description : wp_strip_all_tags(get_the_excerpt($post));

                                    ?>

                                    <a href="<?php the_permalink(); ?>" class="product-card">
                                        <div class="product-title"><?= apply_filters('the_title', $post->post_title, $post->ID); ?></div>
                                        <div class="product-img-wrapper">
                                            <img class="product-img"
                                                 title="<?php echo apply_filters('the_title', $post->post_title, $post->ID); ?>"
                                                 alt="<?php echo apply_filters('the_title', $post->post_title, $post->ID); ?>"
                                                 src="<?php echo $post_thumbnail_url; ?>">
                                        </div>
                                        <div class="card-specs slider-excerpt"><?=  wp_kses_post($feature_description); ?></div>
                                        <span class="btn-view">
                                            View Product <i class="bi bi-arrow-up-right"></i>
                                        </span>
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
