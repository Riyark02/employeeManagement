<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Halden — Sound Studio</title>

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />

    <link
        href="https://fonts.googleapis.com/css2?family=Inter+Tight:wght@400;500;600&family=Fraunces:ital,opsz,wght@1,9..144,300;1,9..144,400&family=JetBrains+Mono:wght@400&display=swap"
        rel="stylesheet" />

    <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/html-design/css/style.css" />

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <?php wp_head(); ?>

</head>

<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>

    <div id="app">
        <!-- Header -->
        <main class="view <?php echo is_front_page() ? 'view--dark' : 'view--light'; ?>" data-view="<?php echo is_front_page() ? 'home' : 'project'; ?>">
            <div class="view__inner">
                <header class="nav">
                    <a class="nav__logo" href="<?php echo esc_url(home_url('/')); ?>" data-link>
                        Halden<sup>®</sup>
                    </a>

                    <!-- <nav class="nav__links">
                        <a href="#/" data-link class="is-current">Work<sup>01</sup></a>
                        <a href="#/">Studio<sup>02</sup></a>
                        <a href="#/">Listening<sup>03</sup></a>
                        <a href="#/">Contact<sup>04</sup></a>
                    </nav> -->
                    <nav class="nav__links">
                        <?php
                        wp_nav_menu(
                            array(
                                'theme_location' => 'primary-menu',
                                'container'      => false,
                                'menu_class'     => '',
                                'fallback_cb'    => false,
                            )
                        );
                        ?>
                    </nav>

                    <a class="nav__cta" href="javascript:void(0)">Book a session</a>
                </header>