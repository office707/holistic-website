<?php
/**
 * Page not found.
 *
 * @package Norbu
 */

get_header();
?>
<main class="catalog-main" id="main-content">
    <header class="norbu-archive-header"><h1><?php esc_html_e('Page not found', 'norbu'); ?></h1></header>
    <div class="catalog-empty">
        <p><?php esc_html_e('This page does not exist or has moved.', 'norbu'); ?></p>
        <p><a class="btn btn-primary" href="<?php echo esc_url(norbu_page_url('practices')); ?>"><?php esc_html_e('Find a practice', 'norbu'); ?></a></p>
    </div>
</main>
<?php
get_footer();
