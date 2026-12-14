<?php
/**
 * Generic fallback template.
 *
 * @package Norbu
 */

get_header();
?>
<main class="catalog-main" id="main-content">
    <header class="norbu-archive-header"><h1><?php echo esc_html(get_the_archive_title() ?: __('Articles', 'norbu')); ?></h1></header>
    <?php if (have_posts()) : ?>
        <section class="blog-grid">
            <?php while (have_posts()) : ?>
                <?php the_post(); ?>
                <?php get_template_part('template-parts/content', 'card'); ?>
            <?php endwhile; ?>
        </section>
        <?php the_posts_pagination(); ?>
    <?php else : ?>
        <div class="catalog-empty"><strong><?php esc_html_e('Nothing found.', 'norbu'); ?></strong></div>
    <?php endif; ?>
</main>
<?php
get_footer();
