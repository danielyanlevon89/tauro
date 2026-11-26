<?php get_header(); ?>

    <main class="site-main blogs-category">
        <?php get_template_part('breadcrumbs'); ?>


        <section class="page-blog">

            <?php
            $current_category = get_queried_object();
            $post_id = 0;
            $latest_post_query = new WP_Query([
                    'post_type'           => 'post',
                    'posts_per_page'      => 1,
                    'cat'                 => $current_category->term_id,
                    'post_status'         => 'publish',
                    'ignore_sticky_posts' => true,
            ]);

            if ($latest_post_query->have_posts()) :
                while ($latest_post_query->have_posts()) :
                    $latest_post_query->the_post();

                    $post_id = get_the_ID();

                    $author_id = (int) get_post_field('post_author', $post_id);
                    $author_bio = get_the_author_meta('description', $author_id);
                    $author_name = get_the_author_meta('display_name', $author_id);
                    $tags = get_the_tags($post_id);


                    $background_image = get_post_meta($post->ID, 'custom_background', true);
                    $show_background = get_post_meta($post->ID, 'show_background', true);

                    $image_url = '';

                    if (
                            !empty($show_background) &&
                            !empty($background_image['url'])
                    ) {
                        $image_url = $background_image['url'];
                    } else {
                        $post_thumbnail_id = get_post_thumbnail_id($post_id);

                        if ($post_thumbnail_id) {
                            $image_url = wp_get_attachment_url($post_thumbnail_id);
                        }
                    }

                    ?>

                    <div class="container pb-5">
                        <div class="row">
                            <p>Our Blog</p>

                            <div class="blog_latest_item">
                                <h2 class="section-title">Engineering the edge</h2>
                            </div>
                            <div class="article-content mb-3">
                                The latest embedded system design, firmware, and IoT breakthroughs.
                            </div>
                        </div>
                        <div class="row">
                            <?php if (!empty($image_url)): ?>
                                <img
                                        class="blog-main-image"
                                        title="<?php echo esc_attr(get_the_title()); ?>"
                                        alt="<?php echo esc_attr(get_the_title()); ?>"
                                        src="<?php echo esc_url($image_url); ?>"
                                >
                            <?php endif; ?>

                            <article class="article-meta">

                                <div class="blog_latest_item">
                                    <a href="<?php echo esc_url(get_permalink()); ?>">
                                        <?php the_title(); ?>
                                    </a>
                                    <i class="bi bi-arrow-up-right  float-end"></i>
                                </div>
                                <div class="article-content mb-3">
                                    <?php
                                    $content = wp_strip_all_tags(strip_shortcodes(get_the_content()));
                                    $words = preg_split('/\s+/', trim($content), -1, PREG_SPLIT_NO_EMPTY);

                                    echo esc_html(implode(' ', array_slice($words, 0, 15))) . '...';
                                    ?>
                                </div>
                                <div class="row">
                                    <div class="d-flex flex-column align-items-start gap-2 col-6 col-lg-2 ">

                                            <p>Published on</p>
                                            <p class="meta-badge">
                                                <?php echo esc_html(get_the_date('F j, Y')); ?>
                                            </p>


                                    </div>
                                    <div class="d-flex flex-column align-items-start gap-2 col-6 col-lg-10">
                                        <p>File under</p>
                                        <div>
                                        <?php
                                        if ($tags) :
                                            foreach (array_slice($tags, 0, 3) as $tag) :
                                                ?>
                                                <a
                                                        href="<?php echo esc_url(get_tag_link($tag->term_id)); ?>"
                                                        class="tag tag-white"
                                                >
                                                    <?php echo esc_html($tag->name); ?>
                                                </a>
                                            <?php
                                            endforeach;
                                        endif;
                                        ?>
                                        </div>
                                    </div>
                                </div>

                            </article>
                        </div>
                    </div>

                <?php
                endwhile;
                wp_reset_postdata();
            endif;
            ?>

            <div class="container">
                <div class="row g-4">

                    <?php
                    $paged = max(1, get_query_var('paged'), get_query_var('page'));

                    $args = [
                            'post_type'           => 'post',
                            'post_status'         => 'publish',
                            'posts_per_page'      => 9,
                            'category_name'       => 'blogs',
                            'orderby'             => 'date',
                            'order'               => 'DESC',
                            'ignore_sticky_posts' => true,
                            'paged'               => $paged,
                    ];

                    $all_blogs = new WP_Query($args);
                    ?>

                    <?php if ($all_blogs->have_posts()) : ?>

                        <?php while ($all_blogs->have_posts()) : $all_blogs->the_post(); ?>

                            <div class="col-md-6 col-lg-4">
                                <article class="blog-card">
                                    <?php
                                    $post = get_post();
                                    if (has_post_thumbnail($post)) {
                                        $post_thumbnail_id  = get_post_thumbnail_id( $post );
                                        $post_thumbnail_url = wp_get_attachment_url( $post_thumbnail_id );
                                    }else{
                                        $post_thumbnail_url = get_template_directory_uri() . '/images/no-image.png';
                                    }
                                    ?>

                                    <div class="blog-card-image">
                                        <a href="<?php the_permalink(); ?>"><img class="product-img"
                                             title="<?php echo apply_filters('the_title', $post->post_title, $post->ID); ?>"
                                             alt="<?php echo apply_filters('the_title', $post->post_title, $post->ID); ?>"
                                             src="<?php echo $post_thumbnail_url; ?>"></a>
                                    </div>
                                    <p class="blog-card-date"><?= get_the_date('j M Y'); ?></p>
                                    <h3 class="blog-card-title">
                                        <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                        <i class="bi bi-arrow-up-right"></i>
                                    </h3>
                                    <div class="blog-card-tags">
                                        <?php
                                        $post = get_post();
                                        $tags = get_the_tags($post->ID);
                                        if ($tags) :
                                            $tags = array_slice($tags, 0, 3);
                                            foreach ($tags as $tag) : ?>
                                                <a href="<?= esc_url(get_tag_link($tag->term_id)); ?>" class="tag tag-blue"><?= esc_html($tag->name); ?></a>
                                            <?php endforeach;
                                        endif;
                                        ?>
                                    </div>



                                </article>
                            </div>

                        <?php endwhile; ?>

                    <?php else : ?>

                        <div class="blog_post no-results">
                            <?php esc_html_e('Nothing found!', 'tauro'); ?>
                        </div>

                    <?php endif; ?>

                </div>
            </div>




            <!-- Pagination -->
            <?php
            $total_pages = (int) $all_blogs->max_num_pages;
            $current_page = (int) $paged;

            if ($total_pages > 1) :
                $pagination_links = paginate_links([
                        'base'      => str_replace(
                                999999999,
                                '%#%',
                                esc_url(get_pagenum_link(999999999))
                        ),
                        'format'    => '?paged=%#%',
                        'current'   => $current_page,
                        'total'     => $total_pages,
                        'prev_next' => false,
                        'type'      => 'array',
                        'end_size'  => 1,
                        'mid_size'  => 1,
                ]);
                ?>

                <section class="pagination-section">
                    <div class="container">
                        <div class="pagination-custom">

                            <?php if ($current_page > 1) : ?>
                                <a href="<?php echo esc_url(get_pagenum_link($current_page - 1)); ?>"
                                   class="pagination-nav">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                         stroke-width="2" stroke-linecap="round"
                                         stroke-linejoin="round">
                                        <polyline points="15 18 9 12 15 6"></polyline>
                                    </svg>
                                    Previous
                                </a>
                            <?php else : ?>
                                <span class="pagination-nav disabled">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                         stroke-width="2" stroke-linecap="round"
                         stroke-linejoin="round">
                        <polyline points="15 18 9 12 15 6"></polyline>
                    </svg>
                    Previous
                </span>
                            <?php endif; ?>

                            <div class="pagination-pages">
                                <?php foreach ($pagination_links as $link) : ?>
                                    <?php
                                    if (strpos($link, 'dots') !== false) {
                                        continue;
                                    }

                                    if (strpos($link, 'current') !== false) {
                                        preg_match('/>(.*?)</', $link, $matches);
                                        $page_number = $matches[1] ?? $current_page;
                                        ?>
                                        <span class="pagination-page active"
                                              aria-current="page">
                            <?php echo esc_html($page_number); ?>
                        </span>
                                        <?php
                                    } else {
                                        preg_match('/href="([^"]+)"/', $link, $url_match);
                                        preg_match('/>(.*?)<\/a>/', $link, $text_match);

                                        $page_url = $url_match[1] ?? '';
                                        $page_number = $text_match[1] ?? '';
                                        ?>
                                        <a href="<?php echo esc_url($page_url); ?>"
                                           class="pagination-page">
                                            <?php echo esc_html(wp_strip_all_tags($page_number)); ?>
                                        </a>
                                    <?php } ?>
                                <?php endforeach; ?>
                            </div>

                            <?php if ($current_page < $total_pages) : ?>
                                <a href="<?php echo esc_url(get_pagenum_link($current_page + 1)); ?>"
                                   class="pagination-nav">
                                    Next
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                         stroke-width="2" stroke-linecap="round"
                                         stroke-linejoin="round">
                                        <polyline points="9 18 15 12 9 6"></polyline>
                                    </svg>
                                </a>
                            <?php else : ?>
                                <span class="pagination-nav disabled">
                    Next
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                         stroke-width="2" stroke-linecap="round"
                         stroke-linejoin="round">
                        <polyline points="9 18 15 12 9 6"></polyline>
                    </svg>
                </span>
                            <?php endif; ?>

                        </div>
                    </div>
                </section>

            <?php endif; ?>




        </section>
    </main>

<?php get_footer(); ?>