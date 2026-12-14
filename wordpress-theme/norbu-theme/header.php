<?php
/**
 * Site header.
 *
 * @package Norbu
 */
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?><?php echo is_front_page() ? ' data-home-motion="on"' : ' id="norbu-interior"'; ?>>
<?php wp_body_open(); ?>
<div class="page" id="top">
    <header class="topbar norbu-topbar">
        <a class="brand brand-link" href="<?php echo esc_url(home_url('/')); ?>" aria-label="<?php echo esc_attr(sprintf(__('%s home', 'norbu'), norbu_brand_name())); ?>">
            <?php if (has_custom_logo()) : ?>
                <?php echo wp_get_attachment_image(get_theme_mod('custom_logo'), 'full', false, array('class' => 'brand-logo')); ?>
            <?php else : ?>
                <div class="brand-mark" aria-hidden="true"></div><span><?php echo esc_html(norbu_brand_name()); ?></span>
            <?php endif; ?>
        </a>
        <div class="shell" id="site-shell">
            <nav class="nav" id="site-nav" aria-label="<?php esc_attr_e('Main navigation', 'norbu'); ?>">
                <?php norbu_primary_nav_links(); ?>
            </nav>
            <button class="menu-toggle" id="menu-toggle" type="button" aria-expanded="false" aria-controls="site-nav" aria-label="<?php esc_attr_e('Open navigation', 'norbu'); ?>">
                <span></span><span></span><span></span>
            </button>
        </div>
        <a class="book-btn" href="<?php echo esc_url(home_url('/practices/')); ?>"><?php echo esc_html(get_theme_mod('norbu_finder_label', __('Open finder', 'norbu'))); ?></a>
    </header>
