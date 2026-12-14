<?php
/**
 * Search form.
 *
 * @package Norbu
 */
?>
<form class="catalog-search" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
    <label for="norbu-search"><?php esc_html_e('Search', 'norbu'); ?></label>
    <input id="norbu-search" type="search" name="s" value="<?php echo esc_attr(get_search_query()); ?>" placeholder="<?php esc_attr_e('Search articles, topics, or therapies…', 'norbu'); ?>">
</form>
