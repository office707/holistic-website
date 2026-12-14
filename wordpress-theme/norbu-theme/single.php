<?php
/**
 * Single journal entry.
 *
 * @package Norbu
 */

get_header();
?>
<main class="norbu-single" id="main-content">
    <?php while (have_posts()) : ?>
        <?php the_post(); ?>
        <article <?php post_class(); ?>>
            <header class="norbu-entry-header">
                <a class="norbu-back-link" href="<?php echo esc_url(norbu_get_blog_url()); ?>">← <?php esc_html_e('Back to the journal', 'norbu'); ?></a>
                <span class="blog-category"><?php echo wp_kses_post(get_the_category_list(', ')); ?></span>
                <h1><?php the_title(); ?></h1>
                <div class="blog-card-meta">
                    <span><?php echo esc_html(norbu_reading_time()); ?> <?php esc_html_e('min read', 'norbu'); ?></span>
                    <time datetime="<?php echo esc_attr(get_the_date(DATE_W3C)); ?>"><?php echo esc_html(get_the_date()); ?></time>
                </div>
                <?php if (has_excerpt()) : ?><p class="norbu-entry-intro"><?php echo esc_html(get_the_excerpt()); ?></p><?php endif; ?>
            </header>
            <?php if (has_post_thumbnail()) : ?>
                <figure class="norbu-entry-image"><?php the_post_thumbnail('full'); ?></figure>
            <?php elseif (get_post_meta(get_the_ID(), '_norbu_placeholder_image', true)) : ?>
                <figure class="norbu-entry-image"><img src="<?php echo esc_url(get_post_meta(get_the_ID(), '_norbu_placeholder_image', true)); ?>" alt=""></figure>
            <?php endif; ?>
            <div class="norbu-entry-content"><?php the_content(); ?></div>
            <footer class="norbu-entry-footer"><?php the_tags('<div class="norbu-tags">', ' ', '</div>'); ?></footer>
        </article>
        <?php the_post_navigation(array('prev_text' => '← %title', 'next_text' => '%title →')); ?>
    <?php endwhile; ?>
</main>
<?php
get_footer();
