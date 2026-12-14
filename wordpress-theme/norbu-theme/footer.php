<?php
/**
 * Site footer.
 *
 * @package Norbu
 */
?>
    <footer class="site-footer compass-footer">
        <div class="cf-lead">
            <div>
                <span class="cf-eyebrow"><?php echo esc_html(get_theme_mod('norbu_footer_eyebrow', __('Your compass for complementary care', 'norbu'))); ?></span>
                <h2><?php echo wp_kses_post(get_theme_mod('norbu_footer_title', __('A little curiosity.<br><em>Your next direction.</em>', 'norbu'))); ?></h2>
            </div>
            <a class="cf-action" href="<?php echo esc_url(home_url('/practices/')); ?>"><?php echo esc_html(get_theme_mod('norbu_footer_action', __('Explore practices', 'norbu'))); ?> <span aria-hidden="true">→</span></a>
        </div>
        <div class="cf-grid">
            <div class="cf-brand">
                <a class="brand brand-link" href="<?php echo esc_url(home_url('/')); ?>" aria-label="<?php echo esc_attr(sprintf(__('%s home', 'norbu'), norbu_brand_name())); ?>">
                    <div class="brand-mark" aria-hidden="true"></div><span><?php echo esc_html(norbu_brand_name()); ?></span>
                </a>
                <p><?php echo esc_html(get_theme_mod('norbu_footer_description', __('Discover approaches, compare practice listings and find your own starting point in the Netherlands.', 'norbu'))); ?></p>
            </div>
            <nav aria-label="<?php esc_attr_e('Explore Norbu', 'norbu'); ?>">
                <h3><?php esc_html_e('Explore', 'norbu'); ?></h3>
                <a href="<?php echo esc_url(home_url('/practices/')); ?>"><?php esc_html_e('Find a practice', 'norbu'); ?></a>
                <a href="<?php echo esc_url(home_url('/therapies/')); ?>"><?php esc_html_e('Therapies & approaches', 'norbu'); ?></a>
                <a href="<?php echo esc_url(home_url('/quiz/')); ?>"><?php esc_html_e('Find your starting point', 'norbu'); ?></a>
            </nav>
            <nav aria-label="<?php esc_attr_e('About Norbu', 'norbu'); ?>">
                <h3><?php esc_html_e('Get to know Norbu', 'norbu'); ?></h3>
                <a href="<?php echo esc_url(home_url('/about/')); ?>"><?php esc_html_e('Our approach', 'norbu'); ?></a>
                <a href="<?php echo esc_url(home_url('/faq/')); ?>"><?php esc_html_e('Questions & answers', 'norbu'); ?></a>
                <a href="<?php echo esc_url(norbu_get_blog_url()); ?>"><?php esc_html_e('The journal', 'norbu'); ?></a>
            </nav>
            <nav aria-label="<?php esc_attr_e('Practices by city', 'norbu'); ?>">
                <h3><?php esc_html_e('Closer to you', 'norbu'); ?></h3>
                <?php foreach (array('Amsterdam', 'Rotterdam', 'Utrecht') as $norbu_city) : ?>
                    <a href="<?php echo esc_url(add_query_arg('city', $norbu_city, home_url('/practices/'))); ?>"><?php echo esc_html($norbu_city); ?></a>
                <?php endforeach; ?>
                <a href="<?php echo esc_url(home_url('/practices/')); ?>"><?php esc_html_e('All locations', 'norbu'); ?> →</a>
            </nav>
        </div>
        <div class="cf-bottom">
            <span>© <span data-footer-year><?php echo esc_html(wp_date('Y')); ?></span> <?php echo esc_html(norbu_brand_name()); ?></span>
            <span><?php echo esc_html(get_theme_mod('norbu_footer_disclaimer', __('A directory to explore. Confirm details directly with the practice.', 'norbu'))); ?></span>
            <a href="#top" data-back-to-top><?php esc_html_e('Back to top', 'norbu'); ?> ↑</a>
        </div>
    </footer>
</div>
<?php wp_footer(); ?>
</body>
</html>
