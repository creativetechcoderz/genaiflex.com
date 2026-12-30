<?php
/**
 * Header template
 */
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>

</head>

<body <?php body_class(); ?>>

<header class="site-header gaf-header sticky">

    <div class="container header-inner">

        <!-- Gen AI Flex Logo -->
        <a
            class="logo"
            href="<?php echo esc_url( home_url( '/' ) ); ?>"
            aria-label="Gen AI Flex Home"
        >
            <picture>
                <source srcset="<?php echo esc_url( get_template_directory_uri() . '/assets/logo.webp' ); ?>" type="image/webp">
                <img
                    src="<?php echo esc_url( get_template_directory_uri() . '/assets/logo.png' ); ?>"
                    alt="Gen AI Flex"
                    class="site-logo"
                    width="167"
                    height="195"
                    decoding="async"
                    fetchpriority="high"
                >
            </picture>
        </a>

        <!-- Mobile menu button -->
        <button
            class="gaf-menu-toggle"
            type="button"
            aria-controls="gaf-primary-nav"
            aria-expanded="false"
            aria-label="Open menu"
        >
            <span class="gaf-menu-bars" aria-hidden="true"><span></span><span></span><span></span></span>
        </button>

        <!-- Main Navigation -->
        <nav class="main-nav" id="gaf-primary-nav" aria-label="Main navigation">
            <?php
            wp_nav_menu( [
                'theme_location' => 'primary',
                'menu_class'     => 'nav-list',
                'container'      => false,
            ] );
            ?>
        </nav>

    </div>

</header>

<?php genai_flex_breadcrumbs(); ?>

<main class="site-main">
