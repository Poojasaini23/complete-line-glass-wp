<!doctype html>
<html <?php language_attributes(); ?> class="no-js">

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <title><?php wp_title(''); ?><?php if (wp_title('', false)) {
                                        echo ' :';
                                    } ?> <?php bloginfo('name'); ?></title>

    <link href="//www.google-analytics.com" rel="dns-prefetch">
    <link rel="shortcut icon" href="<?php echo $logo_image = get_field('favicon_ico', 'option'); ?>">
    <link rel="shortcut icon" href="<?php echo $logo_image = get_field('favicon_icon', 'option'); ?>">

    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <meta name="description" content="<?php bloginfo('description'); ?>">
    <meta name="theme-color" content="#0C5DC1">
    <meta name="format-detection" content="telephone=no">

    <script type="text/javascript" src="<?php bloginfo('template_url'); ?>/js/wow.min.js"></script>
    <script>
        new WOW().init({
            mobile: false
        }); 
    </script>
    <link rel="stylesheet" type="text/css" href="<?php bloginfo('template_directory'); ?>/css/animate.css" />
    <link rel="stylesheet" type="text/css" href="<?php bloginfo('template_directory'); ?>/css/bootstrap.min.css" />
    <link rel="stylesheet" type="text/css" href="<?php bloginfo('template_directory'); ?>/css/slick.css" />
    <link rel="stylesheet" type="text/css" href="<?php bloginfo('template_directory'); ?>/css/slick-theme.css" />
    <link rel="stylesheet" type="text/css" href="<?php bloginfo('template_directory'); ?>/css/jquery.fancybox.css" />
    <link rel="stylesheet" type="text/css" href="<?php bloginfo('template_directory'); ?>/css/style.css?v=1.12" />

    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.8.1/css/all.css" integrity="sha384-50oBUHEmvpQ+1lW4y57PTFmhCaXp0ML5d60M1M7uH2+nqUivzIebhndOJK28anvf" crossorigin="anonymous">
    
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
        
            <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    <link href="https://fonts.googleapis.com/css?family=Roboto:100,100i,300,300i,400,400i,500,500i,700,700i&display=swap" rel="stylesheet">

    <?php wp_head(); ?>

    <style>
        <?php echo  get_field('css_textarea', 'option'); ?>
    </style>
</head>

<body <?php body_class(); ?>>
    <a id="back-to-top" class="" href="#"><i class="fa fa-angle-up"></i></a>

    <header>
        <div class="container">
            <div class="row">
                <div class="col-md-12 navigation-section">
                    <nav class="navbar navbar-expand-lg navbar-light">
                        <a class="navbar-brand mr-auto rotate " href="<?php echo get_home_url(); ?>"> 
                            <img src="<?php the_field("header_logo", "options"); ?>" alt="" />
                        </a>
                        <input type="checkbox" id="toggle" style="display:none;">
                        <label class="toggle-btn toggle-btn__cross" for="toggle">

                            <div class="cross-btn-image">
                                <div class="bar"></div>
                                <div class="bar"></div>
                                <div class="bar"></div>
                            </div>
                        </label>
                        <div class="navbar-collapse collapse " id="navbarMobile">
                            <div class="navbar_content">
                                <div class="menu-logo">
                                    <a href="<?php echo get_home_url(); ?>">
                                        <img src="<?php the_field("header_menu_logo", "options"); ?>" alt="" />
                                    </a>
                                </div>
                                <?php
                                $defaults = array(
                                    'menu' => 'header menu',
                                    'menu_class' => 'nav navbar-nav',
                                    'walker' => new Custom_Walker_Nav_Menu()
                                );
                                wp_nav_menu($defaults);
                                ?>
                            </div>
                        </div>
                    </nav>
                </div>
            </div>
        </div>
    </header>


        <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
                <?php $option = get_field('header_choose_option');

                $banner = get_field('header_banner');
                if ($banner == "" || $banner == null || $banner == false) {
                    $banner = get_field('default_banner', "option");
                }
                ?>
                <?php if ($option == "Image") { ?>
                    <div class="header-banner" style="background-image:url('<?php echo $banner ?>');">
                        <img src="<?php echo $banner ?>" style="visibility:hidden; width: 100%;" />
                        <div class="header-banner-description">
                            <div class="container">
                                <div class="row">
                                    <div class="col-lg-10 mx-auto header-banner-content">
                                        <?php if (!empty(get_field('header_small_title'))) : ?>
                                            <div class="header-small-title"><?php the_field("header_small_title"); ?></div>         
                                        <?php endif; ?>
                                        
                                        <?php if (!empty(get_field('header_title'))) : ?>
                                            <h1><?php the_field("header_title"); ?></h1>
                                        <?php endif; ?>
                                         
                                        <?php if (!empty(get_field('header_content'))) : ?>
                                            <?php the_field("header_content"); ?>
                                        <?php endif; ?>
                                         
                                        <?php
                                            $link = get_field('header_button');
                                            if ($link) :
                                                $link_url = $link['url'];
                                                $link_title = $link['title'];
                                                $link_target = $link['target'] ? $link['target'] : '_self';
                                            ?>
                                                <div class="home-button">
                                                    <a href="<?php echo esc_url($link_url); ?>" target="<?php echo esc_attr($link_target); ?>">
                                                        <?php echo esc_html($link_title); ?>
                                                    </a>
                                                </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php }
                if ($option == "Video") { ?>
                    <div class="header-banner-video" style="background-image: url(<?php the_field('default_banner', "option"); ?>)">
                        <video autoplay muted loop playsinline preload="auto" id="myVideo" poster="<?php the_field("header_video"); ?>">
                            <source src="<?php the_field("header_video"); ?>" type="video/mp4">
                        </video>
                        <div class="header-banner-description">
                            <div class="container">
                                <div class="row">
                                    <div class="col-lg-10 mx-auto header-banner-content">
                                        <?php if (!empty(get_field('header_small_title'))) : ?>
                                            <div class="header-small-title"><?php the_field("header_small_title"); ?></div>         
                                        <?php endif; ?>
                                        
                                        <?php if (!empty(get_field('header_title'))) : ?>
                                            <h1><?php the_field("header_title"); ?></h1>
                                        <?php endif; ?>
                                         
                                        <?php if (!empty(get_field('header_content'))) : ?>
                                            <?php the_field("header_content"); ?>
                                        <?php endif; ?>
                                         
                                        <?php
                                            $link = get_field('header_button');
                                            if ($link) :
                                                $link_url = $link['url'];
                                                $link_title = $link['title'];
                                                $link_target = $link['target'] ? $link['target'] : '_self';
                                            ?>
                                                <div class="home-button">
                                                    <a href="<?php echo esc_url($link_url); ?>" target="<?php echo esc_attr($link_target); ?>">
                                                        <?php echo esc_html($link_title); ?>
                                                    </a>
                                                </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php }
                if ($option == "Hide") { ?>
                <?php } ?>
        <?php endwhile;
        endif; ?>