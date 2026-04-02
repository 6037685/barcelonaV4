<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>

<header class="site-header">
    <div class="top-nav-blue">
        <div class="container header-flex-wrapper">
            <div class="site-logo">
                <a href="<?php echo home_url(); ?>">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/logo.png" alt="BarcaForum Logo">
                    <span class="logo-text">Barca<span>Forum</span></span>
                </a>
            </div>

            <div class="header-right-side">
                <nav class="main-navigation">
                    <?php
                    wp_nav_menu( array(
                        'theme_location' => 'primary-menu',
                        'container'      => false,
                        'menu_class'     => 'nav-list-horizontal',
                        'fallback_cb'    => false,
                    ) );
                    ?>
                </nav>
                
                <div class="user-actions">
                    <?php if ( is_user_logged_in() ) : ?>
                        <?php $profile_url = (function_exists('um_get_core_page_url')) ? um_get_core_page_url('user') : home_url('/account'); ?>
                        <a href="<?php echo $profile_url; ?>" class="btn-user"><i class="fa fa-user"></i> Mijn Account</a>
                        <a href="<?php echo wp_logout_url( home_url() ); ?>" class="btn-logout">Uitloggen</a>
                    <?php else : ?>
                        <?php 
                        $login_url = (function_exists('um_get_core_page_url')) ? um_get_core_page_url('login') : home_url('/login');
                        $register_url = (function_exists('um_get_core_page_url')) ? um_get_core_page_url('register') : home_url('/register');
                        ?>
                        <a href="<?php echo $login_url; ?>" class="link-login">Log in</a>
                        <a href="<?php echo $register_url; ?>" class="btn-register">Registreren</a>
                    <?php endif; ?>
                    
                    <a href="<?php echo (function_exists('bbp_get_search_url')) ? bbp_get_search_url() : '#'; ?>" class="search-icon">
                        <i class="fa fa-search"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="sub-nav-gold">
        <div class="container">
            <ul class="sub-menu">
                <?php if ( function_exists( 'bbp_get_active_topics_url' ) ) : ?>
                    <li><a href="<?php echo bbp_get_active_topics_url(); ?>"><i class="fa fa-bolt"></i> New posts</a></li>
                    <li><a href="<?php echo bbp_get_search_url(); ?>"><i class="fa fa-search"></i> Search forums</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</header>