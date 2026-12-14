<?php
/**
 * Posts page / journal archive.
 *
 * @package Norbu
 */

get_header();

$posts_page_id = (int) get_option('page_for_posts');
$journal_title = $posts_page_id ? get_the_title($posts_page_id) : __('The Norbu journal', 'norbu');
?>
<main class="catalog-main" id="main-content">
    <div class="cp-topline">
        <div><a href="<?php echo esc_url(home_url('/')); ?>"><?php bloginfo('name'); ?></a><span aria-hidden="true">/</span><span><?php echo esc_html($journal_title); ?></span></div>
    </div>

    <section class="blog-hero blog-hero--archive">
        <div class="blog-hero-copy">
            <div class="pill">✦ <?php echo esc_html($journal_title); ?></div>
            <h1><?php esc_html_e('A little reading.', 'norbu'); ?><br><em><?php esc_html_e('A fresh perspective.', 'norbu'); ?></em></h1>
            <p><?php echo esc_html(get_theme_mod('norbu_blog_intro', __('Explore notes on therapies, wellbeing and the questions worth asking as you get to know complementary care.', 'norbu'))); ?></p>
        </div>
    </section>

    <section class="catalog-toolbar blog-toolbar" aria-label="<?php esc_attr_e('Filter articles', 'norbu'); ?>">
        <div class="catalog-toolbar-head">
            <div><span class="catalog-kicker"><?php esc_html_e('Explore the journal', 'norbu'); ?></span><h2><?php esc_html_e('Latest articles', 'norbu'); ?></h2></div>
            <span class="catalog-result-count"><?php echo esc_html(sprintf(_n('%s article', '%s articles', (int) $wp_query->found_posts, 'norbu'), number_format_i18n($wp_query->found_posts))); ?></span>
        </div>
        <?php get_search_form(); ?>
        <?php if (get_categories()) : ?>
            <div class="catalog-filter-group">
                <span><?php esc_html_e('Topic', 'norbu'); ?></span>
                <div class="catalog-filter-row">
                    <a class="catalog-filter is-active" href="<?php echo esc_url(norbu_get_blog_url()); ?>"><?php esc_html_e('All topics', 'norbu'); ?></a>
                    <?php foreach (get_categories() as $category) : ?>
                        <a class="catalog-filter" href="<?php echo esc_url(get_category_link($category)); ?>"><?php echo esc_html($category->name); ?></a>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </section>

    <?php if (have_posts()) : ?>
        <section class="blog-grid">
            <?php while (have_posts()) : ?>
                <?php the_post(); ?>
                <?php get_template_part('template-parts/content', 'card'); ?>
            <?php endwhile; ?>
        </section>
        <?php the_posts_pagination(array('mid_size' => 1, 'prev_text' => '←', 'next_text' => '→')); ?>
    <?php else : ?>
        <div class="catalog-empty"><strong><?php esc_html_e('No articles found.', 'norbu'); ?></strong></div>
    <?php endif; ?>
</main>
<?php
get_footer();
