<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="height=device-height,
                      width=device-width, initial-scale=1.0,
                      minimum-scale=1.0, maximum-scale=1.0,
                      user-scalable=no, target-densitydpi=device-dpi">
    <meta name="business-profile-verification" content="dPp_FxkC5uvBgPTXD1LeqfJVD7DlYsLN9eN4GdXAWz8">
    <?php wp_head(); ?>
    <?php
    $meta_key=get_theme_mod('default_meta_key');
    $meta_desc=get_theme_mod('default_meta_desc');
    $white_logo=get_option('white_logo_image');

        if(isset($post) && isset($post->ID)){
            $custom_meta_tags = get_post_meta($post->ID, 'custom_meta_tags', true);
            $custom_meta_tags_arr = explode("[--1--]", $custom_meta_tags);
            if($custom_meta_tags_arr && is_array($custom_meta_tags_arr)){
                ($custom_meta_tags_arr[0])??'';
                ($custom_meta_tags_arr[1])??'';
            }
        }

     ?>
    <meta name="description" content="<?php echo $meta_desc; ?>">
    <meta name="keywords" content="<?php echo $meta_key; ?>">

</head>
<body>
<div class="ghost-nav-wrap empty site-navigation"></div>
<!-- Site Header -->
<header class="site-header  style-4">
<!-- Navbar -->
<nav class="navbar navbar-expand-lg">
    <div class="container">
        <div class="logo-section header-logo">
            <a href="<?php echo esc_url(home_url('/')); ?>" title="Logo">
            <img class="site-logo"
                 title="logo"
                 alt="logo"
                 src="<?php echo get_template_directory_uri() . '/images/tauro-logo.svg'; ?>">
            </a>
        </div>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
            <?php
            wp_nav_menu([
                    'theme_location' => 'primary-menu',
                    'menu_id' => 'primary-menu',
                    'container' => false,
                    'items_wrap'     => '%3$s',
                    'walker' => new Header_Menu_Walker()
            ]);
            ?>
            </ul>

            <div class="d-flex gap-2">
                <a href="https://portal.taurotech.com/" target="_blank" class="btn btn-outline-light-custom"><?= __('Customer portal', 'tauro');?></a>
                <a href="/contact-us/" class="btn btn-primary-custom hero-cta"><?= __('Contact us', 'tauro');?></a>
            </div>
        </div>
    </div>
</nav>
<!--<div class="site">-->
</header>
<!-- /Site Header -->






