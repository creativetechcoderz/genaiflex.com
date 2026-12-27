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

<header class="site-header sticky">

    <div class="container header-inner">

        <!-- Gen AI Flex Logo -->
        <a
            class="logo"
            href="<?php echo esc_url( home_url('/') ); ?>"
            aria-label="Gen AI Flex Home"
        >
            <img
                src="https://genaiflex.com/wp-content/uploads/2025/12/logo_250x250.png"
                alt="Gen AI Flex"
                class="site-logo"
                width="210"
                height="60"
                decoding="async"
            >
        </a>

        <!-- Main Navigation -->
        <nav class="main-nav" aria-label="Main navigation">
            <?php
            wp_nav_menu( [
                'theme_location' => 'primary',
                'menu_class'     => 'nav-list',
                'container'      => false,
            ] );
            ?>
        </nav>

        <!-- Theme Toggle -->
        <button
            class="theme-toggle"
            type="button"
            aria-label="Toggle dark mode">
        </button>

    </div>

</header>

<?php genai_flex_breadcrumbs(); ?>

<main class="site-main">