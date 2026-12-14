<?php
/**
 * Front-page template. All page content remains editable in the block editor.
 *
 * @package Norbu
 */

get_header();
?>
<main class="compass-home" id="main-content">
    <?php while (have_posts()) : ?>
        <?php the_post(); ?>
        <?php if (trim((string) get_the_content())) : ?>
            <?php the_content(); ?>
        <?php else : ?>
            <?php echo norbu_starter_home_content(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- trusted theme file. ?>
        <?php endif; ?>
    <?php endwhile; ?>
</main>
<?php
get_footer();
