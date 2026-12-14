<?php
/**
 * Journal card.
 *
 * @package Norbu
 */
?>
<article <?php post_class('blog-card'); ?>>
    <a class="blog-card-image" href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
        <?php if (has_post_thumbnail()) : ?>
            <?php the_post_thumbnail('large', array('loading' => 'lazy')); ?>
        <?php elseif (get_post_meta(get_the_ID(), '_norbu_placeholder_image', true)) : ?>
            <img src="<?php echo esc_url(get_post_meta(get_the_ID(), '_norbu_placeholder_image', true)); ?>" alt="" loading="lazy">
        <?php else : ?>
            <span class="norbu-image-placeholder"></span>
        <?php endif; ?>
    </a>
    <div class="blog-card-body">
        <span class="blog-category"><?php echo wp_kses_post(get_the_category_list(', ')); ?></span>
        <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
        <?php the_excerpt(); ?>
        <div class="blog-card-meta">
            <span><?php echo esc_html(norbu_reading_time()); ?> <?php esc_html_e('min read', 'norbu'); ?></span>
            <time datetime="<?php echo esc_attr(get_the_date(DATE_W3C)); ?>"><?php echo esc_html(get_the_date()); ?></time>
        </div>
        <a href="<?php the_permalink(); ?>"><?php esc_html_e('Read article', 'norbu'); ?> <span aria-hidden="true">→</span></a>
    </div>
</article>
