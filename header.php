<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main-content"><?php esc_html_e( 'Skip to content', 'booster-starter' ); ?></a>
<?php if ( ! bs_location( 'header' ) ) : ?>
<header class="bs-header"><div class="bs-wrap">
<?php if ( has_custom_logo() ) { the_custom_logo(); } else { ?>
<a class="bs-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a>
<?php } ?>
<nav class="bs-nav" aria-label="<?php esc_attr_e( 'Primary navigation', 'booster-starter' ); ?>">
<?php wp_nav_menu( array( 'theme_location' => 'primary', 'container' => false ) ); ?>
</nav>
</div></header>
<?php endif; ?>
