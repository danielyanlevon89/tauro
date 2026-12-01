<?php
/*
Template Name: Blog Item
Template Post Type: post
*/
?>
<?php get_header(); ?>
    <main class="site-main page-blog-item">
        <?php get_template_part('breadcrumbs'); ?>
        <?php if (have_posts()) : ?>
            <?php while (have_posts()) : the_post(); ?>
                <?php $id = get_the_ID();?>



                <div class="container pb-5 ">
                    <div class="row">
                        <?php
                        $background_image = get_post_meta($post->ID, 'custom_background', true);
                        $show_background = get_post_meta($post->ID, 'show_background', true);

                        $image_url = '';

                        if (
                            !empty($show_background) &&
                            !empty($background_image['url'])
                        ) {
                            $image_url = $background_image['url'];
                        } else {
                            $post_thumbnail_id = get_post_thumbnail_id($post->ID);

                            if ($post_thumbnail_id) {
                                $image_url = wp_get_attachment_url($post_thumbnail_id);
                            }
                        }
                        ?>

                        <?php if (!empty($image_url)): ?>
                        <img
                                class="blog-main-image"
                                title="<?= esc_attr(get_the_title($post->ID)); ?>"
                                alt="<?= esc_attr(get_the_title($post->ID)); ?>"
                                src="<?= esc_url($image_url); ?>"
                        >
                        <?php endif; ?>
                    </div>
                    <div class="row g-5">
                        <!-- Article -->
                        <div class="col-lg-8">
                            <article class="article-meta">
                                <div class="d-flex flex-wrap align-items-center gap-3 mb-3">
                                    <div class="article-meta-badge">
                                          <span class="meta-badge">
                                            <?= get_the_date('F j, Y'); ?>
                                          </span>
                                            <?= reading_time(); ?> min read
                                    </div>
                                </div>
                                <h1 class="article-title"><?php the_title(); ?></h1>
                                <div>
                                    <?php
                                    $post = get_post();
                                    $tags = get_the_tags($post->ID);
                                    if ($tags) :
                                        $tags = array_slice($tags, 0, 3);
                                        foreach ($tags as $tag) : ?>
                                            <a href="<?= esc_url(get_tag_link($tag->term_id)); ?>" class="article-tag"><?= esc_html($tag->name); ?></a>
                                        <?php endforeach;
                                    endif;

                                    $author_id   = get_post_field( 'post_author', get_the_ID() );
                                    $author_bio  = get_the_author_meta( 'description', $author_id );

                                    $first_name = get_the_author_meta('first_name', $author_id);
                                    $last_name  = get_the_author_meta('last_name', $author_id);
                                    $author_name = trim($first_name . ' ' . $last_name);
                                    ?>
                                </div>
                                <div class="author-line">
                                    <div>
                                        <strong>By <?= $author_name ; ?></strong>
                                        <div class="u-fs-08"><?= $author_bio ; ?></div>
                                    </div>
                                </div>
                            </article>
                            <div class="article-content" id="article-content">
                                <?php the_content(); ?>
                            </div>

                        </div>

                        <!-- Sidebar -->
                        <aside class="col-lg-4 d-none d-md-block">

                            <div class="sticky-lg-top u-sticky-offset-90">
                                <div class="sidebar-card">
                                    <div class="sidebar-title">Table of content</div>
                                    <ul class="toc-list">
                                    </ul>
                                    <div class="social-share">
                                        <a href="<?= get_theme_mod('linkedin_url'); ?>" target="_blank"><i class="bi bi-linkedin"></i></a>
                                    </div>
                                </div>

                            </div>
                        </aside>

                    </div>
                </div>

                <script>

                    document.addEventListener('DOMContentLoaded', function () {

                        const content = document.querySelector('.article-content');
                        const tocList = document.querySelector('.toc-list');
                        console.log(content,tocList)
                        if (!content || !tocList) return;

                        const headings = content.querySelectorAll('h2');
                        console.log(headings)
                        headings.forEach((heading, index) => {

                            // Generate unique ID for heading
                            if (!heading.id) {
                                heading.id = 'section-' + (index + 1);
                            }

                            // Create TOC item
                            const li = document.createElement('li');
                            const link = document.createElement('a');

                            link.href = '#' + heading.id;
                            link.textContent = heading.textContent.trim();

                            li.appendChild(link);
                            tocList.appendChild(li);
                        });

                    });

                </script>

            <?php endwhile; ?>
        <?php endif; ?>
        <?php
        if (!function_exists('dynamic_sidebar') || !dynamic_sidebar('blog-post-sidebar')) : endif;
        ?>

    </main>
<?php get_footer(); ?>



