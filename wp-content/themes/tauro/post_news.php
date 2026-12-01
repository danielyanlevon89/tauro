<?php
/*
Template Name: News Item
Template Post Type: post
*/
?>
<?php get_header(); ?>
    <main class="site-main page-news-item">

        <?php if (have_posts()) : ?>
            <?php while (have_posts()) : the_post(); ?>
                <?php $id = get_the_ID();?>

                <!-- Article Header -->

                <div class="container  ">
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
                </div>
                <?php get_template_part('breadcrumbs'); ?>
                <div class="container">
                    <div class="content-wrapper">
                        <header class="article-header">
                            <h1 class="article-title"><?php the_title(); ?></h1>

                        </header>
                    </div>
                </div>

                <!-- Article Content -->
                <article class="container pb-5">
                    <div class="content-wrapper article-body">
                        <div class="row g-5">

                                    <?php
                                    $author_id   = get_post_field( 'post_author', get_the_ID() );
                                    $author_name = get_the_author_meta( 'display_name', $author_id );
                                    ?>

                                <div class="author-line">
                                    <div>
                                        <?= get_the_date('F j, Y'); ?> |  <?= $author_name ; ?>
                                    </div>
                                </div>

                        </div>
                        <?php the_content(); ?>
                    </div>
                </article>

            <?php endwhile; ?>
        <?php endif; ?>
        <?php
        if (!function_exists('dynamic_sidebar') || !dynamic_sidebar('news-post-sidebar')) : endif;
        ?>

    </main>
<?php get_footer(); ?>



