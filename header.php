<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<header class="site-header">
    <div class="container">
        <div class="site-branding">
            <?php
            // Get the Site Icon URL
            $site_icon_url = get_site_icon_url();

            if ( ! empty( $site_icon_url ) ) :
                ?>
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-icon-link">
                    <img src="<?php echo esc_url( $site_icon_url ); ?>" alt="<?php bloginfo( 'name' ); ?> Logo" class="site-icon-logo" width="60" height="60">
                </a>
            <?php endif; ?>

            <div class="site-title-tagline">
                <h1><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a></h1>
                <p class="site-description"><?php bloginfo( 'description' ); ?></p>
            </div>
        </div>

        <nav class="main-navigation">
            <?php
            wp_nav_menu(
                array(
                    'theme_location' => 'primary_menu',
                    'menu_id'        => 'primary-menu',
                )
            );
            ?>
        </nav>
    </div> </header>