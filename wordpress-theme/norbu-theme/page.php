<?php
/**
 * Default page template.
 *
 * @package Norbu
 */

get_header();

$norbu_page_classes = array(
    'about'     => 'about-main',
    'therapies' => 'catalog-main',
    'practices' => 'directory-main',
    'quiz'      => 'quiz-main',
    'faq'       => 'faq-main norbu-faq-main',
    'portal'    => 'portal-main',
    'practice'  => 'profile-main',
    'booking'   => 'booking-main',
    'my-space'  => 'portal-main',
    'practitioner-dashboard' => 'portal-main',
);
$norbu_slug = get_post_field('post_name', get_queried_object_id());
$norbu_is_imported_page = isset($norbu_page_classes[$norbu_slug]);
$norbu_main_id = 'practice' === $norbu_slug ? 'practitioner-profile' : 'main-content';
$norbu_main_data = '';
if ('my-space' === $norbu_slug) {
    $norbu_main_data = ' data-portal-app data-portal-mode="personal"';
} elseif ('practitioner-dashboard' === $norbu_slug) {
    $norbu_main_data = ' data-portal-app data-portal-mode="practitioner"';
}
?>
<main class="<?php echo esc_attr($norbu_is_imported_page ? $norbu_page_classes[$norbu_slug] : 'norbu-standard-page'); ?>" id="<?php echo esc_attr($norbu_main_id); ?>"<?php echo $norbu_main_data; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
    <?php while (have_posts()) : ?>
        <?php the_post(); ?>
        <?php if ($norbu_is_imported_page) : ?>
            <?php the_content(); ?>
        <?php else : ?>
            <article <?php post_class(); ?>>
                <header class="norbu-page-header"><h1><?php the_title(); ?></h1></header>
                <div class="norbu-entry-content"><?php the_content(); ?></div>
            </article>
        <?php endif; ?>
    <?php endwhile; ?>
</main>
<?php
get_footer();
