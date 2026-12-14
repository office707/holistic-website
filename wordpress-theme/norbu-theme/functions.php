<?php
/**
 * Norbu theme setup.
 *
 * @package Norbu
 */

if (! defined('ABSPATH')) {
    exit;
}

function norbu_setup(): void
{
    load_theme_textdomain('norbu', get_template_directory() . '/languages');

    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('responsive-embeds');
    add_theme_support('editor-styles');
    add_theme_support('wp-block-styles');
    add_theme_support('align-wide');
    add_theme_support(
        'html5',
        array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script')
    );
    add_theme_support(
        'custom-logo',
        array(
            'height'      => 80,
            'width'       => 240,
            'flex-height' => true,
            'flex-width'  => true,
        )
    );

    register_nav_menus(
        array(
            'primary' => __('Primary navigation', 'norbu'),
            'footer'  => __('Footer navigation', 'norbu'),
        )
    );

    add_editor_style(
        array(
            'assets/css/style.css',
            'assets/css/site-shell.css',
            'assets/css/compass-pages.css',
            'assets/css/wordpress.css',
        )
    );
}
add_action('after_setup_theme', 'norbu_setup');

/**
 * Version each asset by its file modification time so browsers and caches
 * fetch the new file as soon as a deploy changes it.
 */
function norbu_asset_version(string $relative_path): string
{
    $file = get_theme_file_path($relative_path);
    $modified = is_readable($file) ? filemtime($file) : false;
    return $modified ? (string) $modified : (string) wp_get_theme()->get('Version');
}

/**
 * Real permalink of a theme page, so links also work with plain permalinks
 * or a changed page address. Falls back to the pretty URL.
 */
function norbu_page_url(string $slug): string
{
    $page = get_page_by_path($slug);
    return $page instanceof WP_Post ? (string) get_permalink($page) : home_url('/' . $slug . '/');
}

function norbu_assets(): void
{
    $is_practices = is_page('practices');
    $is_profile = is_page('practice');
    $is_booking = is_page('booking');
    $is_portal_page = is_page(array('portal', 'my-space', 'practitioner-dashboard'));
    $needs_directory_data = is_front_page() || $is_practices || $is_profile || $is_booking;

    wp_enqueue_style('norbu-base', get_theme_file_uri('assets/css/style.css'), array(), norbu_asset_version('assets/css/style.css'));
    wp_enqueue_style('norbu-shell', get_theme_file_uri('assets/css/site-shell.css'), array('norbu-base'), norbu_asset_version('assets/css/site-shell.css'));
    wp_enqueue_style('norbu-pages', get_theme_file_uri('assets/css/compass-pages.css'), array('norbu-shell'), norbu_asset_version('assets/css/compass-pages.css'));
    wp_enqueue_style('norbu-wordpress', get_theme_file_uri('assets/css/wordpress.css'), array('norbu-pages'), norbu_asset_version('assets/css/wordpress.css'));

    $main_dependencies = array();
    if (is_front_page()) {
        wp_enqueue_style('norbu-home', get_theme_file_uri('assets/css/home.css'), array('norbu-shell'), norbu_asset_version('assets/css/home.css'));
        wp_enqueue_style('norbu-discovery', get_theme_file_uri('assets/css/discovery.css'), array('norbu-home'), norbu_asset_version('assets/css/discovery.css'));
    }
    if ($is_practices) {
        wp_enqueue_style('norbu-finder-layout', get_theme_file_uri('assets/css/finder-layout.css'), array('norbu-pages'), norbu_asset_version('assets/css/finder-layout.css'));
        wp_enqueue_style('norbu-discovery', get_theme_file_uri('assets/css/discovery.css'), array('norbu-finder-layout'), norbu_asset_version('assets/css/discovery.css'));
    }
    if ($is_portal_page) {
        wp_enqueue_style('norbu-portal', get_theme_file_uri('assets/css/portal.css'), array('norbu-pages'), norbu_asset_version('assets/css/portal.css'));
    }
    if ($is_profile) {
        wp_enqueue_style('norbu-profile-reviews', get_theme_file_uri('assets/css/profile-reviews.css'), array('norbu-pages'), norbu_asset_version('assets/css/profile-reviews.css'));
        wp_enqueue_style('norbu-discovery', get_theme_file_uri('assets/css/discovery.css'), array('norbu-profile-reviews'), norbu_asset_version('assets/css/discovery.css'));
    }
    if ($needs_directory_data) {
        wp_enqueue_script('norbu-practitioners', get_theme_file_uri('assets/js/practitioners-data.js'), array(), norbu_asset_version('assets/js/practitioners-data.js'), true);
        wp_localize_script(
            'norbu-practitioners',
            'NorbuThemeData',
            array(
                'assetsUrl'    => trailingslashit(get_theme_file_uri('assets/images')),
                'practicesUrl' => norbu_page_url('practices'),
                'profileUrl'   => norbu_page_url('practice'),
                'bookingUrl'   => norbu_page_url('booking'),
            )
        );
        $main_dependencies[] = 'norbu-practitioners';
    }

    wp_enqueue_script('norbu-main', get_theme_file_uri('assets/js/script.js'), $main_dependencies, norbu_asset_version('assets/js/script.js'), true);
    wp_enqueue_script('norbu-shell', get_theme_file_uri('assets/js/site-shell.js'), array(), norbu_asset_version('assets/js/site-shell.js'), true);
    wp_enqueue_script('norbu-pages', get_theme_file_uri('assets/js/compass-pages.js'), array(), norbu_asset_version('assets/js/compass-pages.js'), true);

    if (is_front_page()) {
        wp_enqueue_script('norbu-map-config', get_theme_file_uri('assets/js/maps-config.js'), array(), norbu_asset_version('assets/js/maps-config.js'), true);
        wp_enqueue_script('norbu-locations', get_theme_file_uri('assets/js/practitioner-locations.js'), array('norbu-practitioners'), norbu_asset_version('assets/js/practitioner-locations.js'), true);
        wp_enqueue_script('norbu-clusters', get_theme_file_uri('assets/js/map-clusters.js'), array('norbu-locations'), norbu_asset_version('assets/js/map-clusters.js'), true);
        wp_enqueue_script('norbu-finder-map', get_theme_file_uri('assets/js/finder-map.js'), array('norbu-clusters', 'norbu-map-config'), norbu_asset_version('assets/js/finder-map.js'), true);
        wp_enqueue_script('norbu-home-map', get_theme_file_uri('assets/js/home-map.js'), array('norbu-practitioners', 'norbu-finder-map'), norbu_asset_version('assets/js/home-map.js'), true);
        wp_enqueue_script('norbu-city-picker', get_theme_file_uri('assets/js/city-picker.js'), array('norbu-practitioners'), norbu_asset_version('assets/js/city-picker.js'), true);
        wp_enqueue_script('norbu-appointments', get_theme_file_uri('assets/js/appointment-preview.js'), array('norbu-practitioners'), norbu_asset_version('assets/js/appointment-preview.js'), true);
        wp_enqueue_script('norbu-home', get_theme_file_uri('assets/js/home.js'), array('norbu-practitioners'), norbu_asset_version('assets/js/home.js'), true);
    }
    if ($is_practices) {
        wp_enqueue_script('norbu-map-config', get_theme_file_uri('assets/js/maps-config.js'), array(), norbu_asset_version('assets/js/maps-config.js'), true);
        wp_enqueue_script('norbu-locations', get_theme_file_uri('assets/js/practitioner-locations.js'), array('norbu-practitioners'), norbu_asset_version('assets/js/practitioner-locations.js'), true);
        wp_enqueue_script('norbu-clusters', get_theme_file_uri('assets/js/map-clusters.js'), array('norbu-locations'), norbu_asset_version('assets/js/map-clusters.js'), true);
        wp_enqueue_script('norbu-finder-map', get_theme_file_uri('assets/js/finder-map.js'), array('norbu-clusters', 'norbu-map-config'), norbu_asset_version('assets/js/finder-map.js'), true);
        wp_enqueue_script('norbu-city-picker', get_theme_file_uri('assets/js/city-picker.js'), array('norbu-practitioners'), norbu_asset_version('assets/js/city-picker.js'), true);
    }
    if ($is_profile) {
        wp_enqueue_script('norbu-map-config', get_theme_file_uri('assets/js/maps-config.js'), array(), norbu_asset_version('assets/js/maps-config.js'), true);
        wp_enqueue_script('norbu-google-places', get_theme_file_uri('assets/js/google-places.js'), array('norbu-map-config'), norbu_asset_version('assets/js/google-places.js'), true);
        wp_enqueue_script('norbu-profile-reviews', get_theme_file_uri('assets/js/profile-reviews.js'), array('norbu-google-places'), norbu_asset_version('assets/js/profile-reviews.js'), true);
        wp_enqueue_script('norbu-appointments', get_theme_file_uri('assets/js/appointment-preview.js'), array('norbu-practitioners'), norbu_asset_version('assets/js/appointment-preview.js'), true);
    }
    if ($is_portal_page) {
        wp_enqueue_script('norbu-portal', get_theme_file_uri('assets/js/portal.js'), array(), norbu_asset_version('assets/js/portal.js'), true);
    }
}
add_action('wp_enqueue_scripts', 'norbu_assets');

/**
 * Return the original index.html markup as editable starter page content.
 */
function norbu_starter_home_content(): string
{
    return norbu_starter_page_content('index.html');
}

/**
 * Extract a page's original main content and translate static links to WordPress URLs.
 */
function norbu_starter_page_content(string $filename): string
{
    $source = get_theme_file_path('starter-content/' . basename($filename));
    if (! is_readable($source)) {
        return '';
    }

    $html = (string) file_get_contents($source);
    if (! preg_match('/<main[^>]*>(.*)<\/main>/s', $html, $matches)) {
        return '';
    }

    $content = trim($matches[1]);
    $links = array(
        'index.html'         => home_url('/'),
        'about.html'         => home_url('/about/'),
        'therapies.html'     => home_url('/therapies/'),
        'practitioners.html' => home_url('/practices/'),
        'quiz.html'          => home_url('/quiz/'),
        'blog.html'          => norbu_get_blog_url(),
        'faq.html'           => home_url('/faq/'),
        'platform.html'      => home_url('/portal/'),
        'practitioner-detail.html' => home_url('/practice/'),
        'booking.html'       => home_url('/booking/'),
        'user-dashboard.html' => home_url('/my-space/'),
        'doctor-dashboard.html' => home_url('/practitioner-dashboard/'),
    );

    foreach ($links as $old => $new) {
        $content = str_replace('href="' . $old . '"', 'href="' . esc_url($new) . '"', $content);
        $content = str_replace('href="' . $old . '?', 'href="' . esc_url($new) . '?', $content);
        $content = str_replace('action="' . $old . '"', 'action="' . esc_url($new) . '"', $content);
    }

    $content = str_replace(
        'src="home-acupuncture.jpg"',
        'src="' . esc_url(get_theme_file_uri('assets/images/home-acupuncture.jpg')) . '"',
        $content
    );

    foreach (array('about-space.jpg', 'therapies-care.jpg') as $image) {
        $content = str_replace(
            'src="' . $image . '"',
            'src="' . esc_url(get_theme_file_uri('assets/images/' . $image)) . '"',
            $content
        );
    }

    return $content;
}

/**
 * Add starter pages only when the installation has no configured content.
 * Existing page copy is never overwritten.
 */
function norbu_install_starter_content(): void
{
    $front_page_id = (int) get_option('page_on_front');

    if (! $front_page_id) {
        $home = get_page_by_path('home');
        if ($home instanceof WP_Post) {
            $front_page_id = (int) $home->ID;
        } else {
            $front_page_id = (int) wp_insert_post(
                array(
                    'post_title'   => __('Home', 'norbu'),
                    'post_name'    => 'home',
                    'post_status'  => 'publish',
                    'post_type'    => 'page',
                    'post_content' => norbu_starter_home_content(),
                )
            );
        }
    } else {
        $existing_content = (string) get_post_field('post_content', $front_page_id);
        $wrong_starter = false !== strpos($existing_content, 'style-one-why') || false !== strpos($existing_content, 'style-one-main');
        if ('' === trim($existing_content) || $wrong_starter) {
            wp_update_post(
                array(
                    'ID'           => $front_page_id,
                    'post_content' => norbu_starter_home_content(),
                )
            );
        }
    }

    $posts_page_id = (int) get_option('page_for_posts');
    $new_journal   = false;
    if (! $posts_page_id) {
        $journal = get_page_by_path('journal');
        if ($journal instanceof WP_Post) {
            $posts_page_id = (int) $journal->ID;
        } else {
            $posts_page_id = (int) wp_insert_post(
                array(
                    'post_title'  => __('Journal', 'norbu'),
                    'post_name'   => 'journal',
                    'post_status' => 'publish',
                    'post_type'   => 'page',
                )
            );
            $new_journal = true;
        }
    }

    if ($posts_page_id && 'Journal' === get_the_title($posts_page_id)) {
        wp_update_post(
            array(
                'ID'         => $posts_page_id,
                'post_title' => __('Blog', 'norbu'),
                'post_name'  => 'blog',
            )
        );
    }

    $starter_pages = array(
        'about'      => array(__('About', 'norbu'), 'about.html'),
        'therapies'  => array(__('Explore therapies', 'norbu'), 'therapies.html'),
        'practices'  => array(__('Find a practice', 'norbu'), 'practitioners.html'),
        'quiz'       => array(__('Quiz', 'norbu'), 'quiz.html'),
        'faq'        => array(__('FAQ', 'norbu'), 'faq.html'),
        'portal'     => array(__('Portal', 'norbu'), 'platform.html'),
        'practice'   => array(__('Practice profile', 'norbu'), 'practitioner-detail.html'),
        'booking'    => array(__('Book an appointment', 'norbu'), 'booking.html'),
        'my-space'   => array(__('My Norbu space', 'norbu'), 'user-dashboard.html'),
        'practitioner-dashboard' => array(__('Practitioner dashboard', 'norbu'), 'doctor-dashboard.html'),
    );
    $page_ids = array('home' => $front_page_id, 'blog' => $posts_page_id);

    foreach ($starter_pages as $slug => $page) {
        $existing = get_page_by_path($slug);
        if ($existing instanceof WP_Post) {
            $page_ids[$slug] = (int) $existing->ID;
            if ('' === trim((string) $existing->post_content)) {
                wp_update_post(
                    array(
                        'ID'           => $existing->ID,
                        'post_content' => norbu_starter_page_content($page[1]),
                    )
                );
            }
            continue;
        }

        $page_ids[$slug] = (int) wp_insert_post(
            array(
                'post_title'   => $page[0],
                'post_name'    => $slug,
                'post_status'  => 'publish',
                'post_type'    => 'page',
                'post_content' => norbu_starter_page_content($page[1]),
            )
        );
    }

    if ($front_page_id && ! is_wp_error($front_page_id)) {
        update_option('show_on_front', 'page');
        update_option('page_on_front', $front_page_id);
    }
    if ($posts_page_id && ! is_wp_error($posts_page_id)) {
        update_option('page_for_posts', $posts_page_id);
    }

    if ($new_journal) {
        norbu_install_sample_posts();
    }

    norbu_install_primary_menu($page_ids);
}
add_action('after_switch_theme', 'norbu_install_starter_content');

/**
 * Theme ZIP updates do not fire after_switch_theme when the theme stays active.
 * Run the non-destructive installer once per starter-content version as well.
 */
function norbu_maybe_install_starter_content(): void
{
    $content_version = '1.4.2-profile-page';
    if ($content_version === get_option('norbu_starter_content_version')) {
        return;
    }

    norbu_install_starter_content();
    update_option('norbu_starter_content_version', $content_version, false);
}
add_action('init', 'norbu_maybe_install_starter_content', 20);

/**
 * Create the original header navigation when no primary menu is assigned yet.
 */
function norbu_install_primary_menu(array $page_ids): void
{
    $locations = (array) get_theme_mod('nav_menu_locations', array());
    if (! empty($locations['primary'])) {
        return;
    }

    $menu_name = __('Norbu primary navigation', 'norbu');
    $menu      = wp_get_nav_menu_object($menu_name);
    $menu_id   = $menu ? (int) $menu->term_id : wp_create_nav_menu($menu_name);
    if (! $menu_id || is_wp_error($menu_id)) {
        return;
    }
    $menu_id = (int) $menu_id;

    $items = array(
        'home'      => __('Home', 'norbu'),
        'about'     => __('About', 'norbu'),
        'therapies' => __('Explore therapies', 'norbu'),
        'practices' => __('Find a practice', 'norbu'),
        'quiz'      => __('Quiz', 'norbu'),
        'blog'      => __('Blog', 'norbu'),
        'faq'       => __('FAQ', 'norbu'),
        'portal'    => __('Portal', 'norbu'),
    );

    foreach ($items as $slug => $label) {
        if (empty($page_ids[$slug])) {
            continue;
        }
        wp_update_nav_menu_item(
            $menu_id,
            0,
            array(
                'menu-item-title'     => $label,
                'menu-item-object-id' => (int) $page_ids[$slug],
                'menu-item-object'    => 'page',
                'menu-item-type'      => 'post_type',
                'menu-item-status'    => 'publish',
            )
        );
    }

    $locations['primary'] = $menu_id;
    set_theme_mod('nav_menu_locations', $locations);
}

/**
 * Convert the former static blog cards into normal, editable WordPress posts.
 */
function norbu_install_sample_posts(): void
{
    $existing = get_posts(array('post_type' => 'post', 'post_status' => 'publish', 'numberposts' => 2));
    if (count($existing) > 1) {
        return;
    }

    $samples = array(
        array('Nutrition', 'What a steady-energy plate actually looks like', 'A simple framework for building meals that support concentration, blood-sugar balance, and calmer afternoons without rigid rules.', 'https://images.unsplash.com/photo-1498837167922-ddd27525d352?auto=format&fit=crop&w=1600&q=80'),
        array('Therapies', 'Your first acupuncture appointment, step by step', 'What the intake covers, how point selection works, and what you may notice after a first session.', 'https://images.unsplash.com/photo-1512290923902-8a9f81dc236c?auto=format&fit=crop&w=1200&q=80'),
        array('Sleep & stress', 'A gentler evening routine for a busy nervous system', 'Four small changes that help the body recognize that the active part of the day is ending.', 'https://images.unsplash.com/photo-1455642305367-68834a5316cb?auto=format&fit=crop&w=1200&q=80'),
        array('Nutrition', 'Three breakfast upgrades for steadier mornings', 'How protein, fibre, and timing can change energy without making breakfast complicated.', 'https://images.unsplash.com/photo-1490645935967-10de6ba17061?auto=format&fit=crop&w=1200&q=80'),
        array('Therapies', 'Herbal medicine and supplements are not the same thing', 'Why formulation, dose, medication review, and follow-up matter in professional herbal care.', 'https://images.unsplash.com/photo-1512290923902-8a9f81dc236c?auto=format&fit=crop&w=1200&q=80'),
        array('Clinic news', 'Meet the practitioners joining Norbu this summer', 'New appointment capacity across nutrition, acupuncture, and restorative bodywork.', 'https://images.unsplash.com/photo-1559839734-2b71ea197ec2?auto=format&fit=crop&w=1200&q=80'),
        array('Sleep & stress', 'A two-minute breathing reset for demanding days', 'A short practice that does not require perfect silence, special equipment, or much time.', 'https://images.unsplash.com/photo-1506126613408-eca07ce68773?auto=format&fit=crop&w=1200&q=80'),
        array('Nutrition', 'How to keep a useful digestion journal', 'Track enough to see patterns without turning every meal into a stressful data project.', 'https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&fit=crop&w=1200&q=80'),
    );

    foreach ($samples as $sample) {
        $category    = term_exists($sample[0], 'category');
        $category_id = $category ? (int) (is_array($category) ? $category['term_id'] : $category) : 0;
        if (! $category_id) {
            $created = wp_insert_term($sample[0], 'category');
            if (! is_wp_error($created)) {
                $category_id = (int) $created['term_id'];
            }
        }
        $post_id     = wp_insert_post(
            array(
                'post_title'    => $sample[1],
                'post_excerpt'  => $sample[2],
                'post_content'  => '<p>' . esc_html($sample[2]) . '</p><p>' . esc_html__('Replace this starter copy with the full article in the WordPress editor.', 'norbu') . '</p>',
                'post_status'   => 'publish',
                'post_type'     => 'post',
                'post_category' => $category_id ? array($category_id) : array(),
            )
        );

        if ($post_id && ! is_wp_error($post_id)) {
            update_post_meta($post_id, '_norbu_placeholder_image', esc_url_raw($sample[3]));
        }
    }
}

function norbu_body_classes(array $classes): array
{
    $classes[] = 'compass-page';
    $classes[] = 'site-layout';

    if (is_front_page()) {
        $classes = array_diff($classes, array('compass-page'));
        $classes[] = 'norbu-site-page';
        $classes[] = 'home-refresh';
    }

    if (is_home() || is_archive() || is_search()) {
        $classes[] = 'catalog-page';
        $classes[] = 'blog-page';
    }

    if (is_page(array('portal', 'my-space', 'practitioner-dashboard'))) {
        $classes[] = 'portal-page';
        $classes[] = 'platform-page';
    }
    if (is_page('practices')) {
        $classes[] = 'norbu-finder-page';
        $classes[] = 'directory-page';
    }
    if (is_page('practice')) {
        $classes[] = 'practitioner-profile-page';
        $classes[] = 'norbu-profile-page';
    }
    if (is_page('booking')) {
        $classes[] = 'booking-page';
        $classes[] = 'mvp-profile-page';
    }
    if (is_page(array('my-space', 'practitioner-dashboard'))) {
        $classes[] = 'portal-dashboard-page';
        $classes[] = 'home-page';
    }

    return $classes;
}
add_filter('body_class', 'norbu_body_classes');

function norbu_excerpt_length(): int
{
    return 24;
}
add_filter('excerpt_length', 'norbu_excerpt_length');

function norbu_customize_register(WP_Customize_Manager $customizer): void
{
    $customizer->add_section(
        'norbu_content',
        array(
            'title'       => __('Norbu content', 'norbu'),
            'description' => __('Short global texts. Page and article content is edited directly in the WordPress block editor.', 'norbu'),
            'priority'    => 30,
        )
    );

    $settings = array(
        'norbu_blog_intro' => array(
            'label'   => __('Journal introduction', 'norbu'),
            'default' => __('Explore notes on therapies, wellbeing and the questions worth asking as you get to know complementary care.', 'norbu'),
        ),
        'norbu_footer_eyebrow' => array(
            'label'   => __('Footer eyebrow', 'norbu'),
            'default' => __('Your compass for complementary care', 'norbu'),
        ),
        'norbu_footer_title' => array(
            'label'   => __('Footer heading', 'norbu'),
            'default' => __('A little curiosity.<br><em>Your next direction.</em>', 'norbu'),
        ),
        'norbu_brand_name' => array(
            'label'   => __('Brand name in header and footer', 'norbu'),
            'default' => 'Norbu',
        ),
        'norbu_footer_description' => array(
            'label'   => __('Footer description', 'norbu'),
            'default' => __('Discover approaches, compare practice listings and find your own starting point in the Netherlands.', 'norbu'),
        ),
        'norbu_finder_label' => array(
            'label'   => __('Header finder button', 'norbu'),
            'default' => __('Open finder', 'norbu'),
        ),
        'norbu_footer_action' => array(
            'label'   => __('Footer action button', 'norbu'),
            'default' => __('Explore practices', 'norbu'),
        ),
        'norbu_footer_disclaimer' => array(
            'label'   => __('Footer disclaimer', 'norbu'),
            'default' => __('A directory to explore. Confirm details directly with the practice.', 'norbu'),
        ),
    );

    foreach ($settings as $id => $setting) {
        $customizer->add_setting(
            $id,
            array(
                'default'           => $setting['default'],
                'sanitize_callback' => 'wp_kses_post',
            )
        );
        $customizer->add_control(
            $id,
            array(
                'section' => 'norbu_content',
                'label'   => $setting['label'],
                'type'    => 'textarea',
            )
        );
    }

    $editable_pages = array(
        'home'      => __('Homepage', 'norbu'),
        'about'     => __('About', 'norbu'),
        'therapies' => __('Explore therapies', 'norbu'),
        'practices' => __('Find a practice', 'norbu'),
        'quiz'      => __('Quiz', 'norbu'),
        'faq'       => __('FAQ', 'norbu'),
        'portal'    => __('Portal', 'norbu'),
        'practice'  => __('Practice profile', 'norbu'),
        'booking'   => __('Book an appointment', 'norbu'),
        'my-space'  => __('My Norbu space', 'norbu'),
        'practitioner-dashboard' => __('Practitioner dashboard', 'norbu'),
    );

    foreach ($editable_pages as $slug => $page_label) {
        $page = get_page_by_path($slug);
        if (! $page instanceof WP_Post || '' === trim((string) $page->post_content)) {
            continue;
        }

        $section_id = 'norbu_page_' . sanitize_key($slug);
        $customizer->add_section(
            $section_id,
            array(
                'title'       => sprintf(__('%s texts', 'norbu'), $page_label),
                'description' => __('Edit the visible text here. Layout, links and functionality stay unchanged.', 'norbu'),
                'priority'    => 31,
            )
        );

        foreach (norbu_editable_text_segments((string) $page->post_content) as $index => $text) {
            $setting_id = norbu_page_text_setting_id((int) $page->ID, $index);
            $label_text = wp_html_excerpt(wp_strip_all_tags(html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8')), 72, '…');

            $customizer->add_setting(
                $setting_id,
                array(
                    'default'           => html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8'),
                    'sanitize_callback' => 'sanitize_textarea_field',
                    'transport'         => 'refresh',
                )
            );
            $customizer->add_control(
                $setting_id,
                array(
                    'section' => $section_id,
                    'label'   => sprintf('%02d — %s', $index + 1, $label_text),
                    'type'    => strlen($text) > 90 ? 'textarea' : 'text',
                )
            );
        }
    }
}
add_action('customize_register', 'norbu_customize_register');

/**
 * Extract visible text nodes while preserving the original HTML structure.
 */
function norbu_editable_text_segments(string $html): array
{
    preg_match_all('/>([^<>]+)</u', $html, $matches);
    $segments = array();

    foreach ($matches[1] as $text) {
        $trimmed = trim($text);
        if ('' !== $trimmed) {
            $segments[] = $trimmed;
        }
    }

    return $segments;
}

function norbu_page_text_setting_id(int $page_id, int $index): string
{
    return 'norbu_page_' . $page_id . '_text_' . $index;
}

/**
 * Apply Customizer text values to imported non-blog pages.
 */
function norbu_apply_customizer_page_text(string $content): string
{
    if (! is_page() && ! is_front_page()) {
        return $content;
    }

    $page_id = get_queried_object_id();
    if (! $page_id) {
        return $content;
    }

    $editable_slugs = array('home', 'about', 'therapies', 'practices', 'quiz', 'faq', 'portal', 'practice', 'booking', 'my-space', 'practitioner-dashboard');
    if (! in_array(get_post_field('post_name', $page_id), $editable_slugs, true)) {
        return $content;
    }

    $index = 0;
    return (string) preg_replace_callback(
        '/>([^<>]+)</u',
        static function (array $match) use ($page_id, &$index): string {
            $original = trim($match[1]);
            if ('' === $original) {
                return $match[0];
            }

            $setting_id = norbu_page_text_setting_id($page_id, $index);
            $value      = get_theme_mod(
                $setting_id,
                html_entity_decode($original, ENT_QUOTES | ENT_HTML5, 'UTF-8')
            );
            ++$index;

            $leading  = substr($match[1], 0, strlen($match[1]) - strlen(ltrim($match[1])));
            $trailing = substr($match[1], strlen(rtrim($match[1])));

            return '>' . $leading . esc_html((string) $value) . $trailing . '<';
        },
        $content
    );
}
add_filter('the_content', 'norbu_apply_customizer_page_text', 8);

function norbu_reading_time(int $post_id = 0): int
{
    $content = get_post_field('post_content', $post_id ?: get_the_ID());
    $words   = str_word_count(wp_strip_all_tags((string) $content));

    return max(1, (int) ceil($words / 220));
}

function norbu_get_blog_url(): string
{
    $posts_page_id = (int) get_option('page_for_posts');

    return $posts_page_id ? get_permalink($posts_page_id) : home_url('/');
}

function norbu_fallback_menu(): void
{
    echo '<ul class="menu">';
    wp_list_pages(array('title_li' => ''));
    echo '</ul>';
}

/**
 * Brand name shown next to the logo mark (independent of the WordPress site title).
 */
function norbu_brand_name(): string
{
    $name = trim(wp_strip_all_tags((string) get_theme_mod('norbu_brand_name', 'Norbu')));

    return '' !== $name ? $name : 'Norbu';
}

/**
 * Slugs of pages whose content is the original MVP HTML.
 */
function norbu_imported_page_slugs(): array
{
    return array('home', 'about', 'therapies', 'practices', 'quiz', 'faq', 'portal', 'practice', 'booking', 'my-space', 'practitioner-dashboard');
}

/**
 * The imported pages are hand-written HTML. WordPress' automatic paragraphs
 * (wpautop) and typography (wptexturize) insert <p>/<br> tags into that markup
 * and break the card grids, badges and forms, so switch them off there.
 */
function norbu_disable_autop_for_imported_pages(): void
{
    if (is_front_page() || is_page(norbu_imported_page_slugs())) {
        remove_filter('the_content', 'wpautop');
        remove_filter('the_content', 'wptexturize');
        remove_filter('the_content', 'shortcode_unautop');
    }
}
add_action('wp', 'norbu_disable_autop_for_imported_pages');

/**
 * Print the primary navigation as plain links, exactly like the original
 * header markup (<a> elements, the current page marked with .active).
 */
function norbu_primary_nav_links(): void
{
    $links     = array();
    $locations = get_nav_menu_locations();
    $current   = (int) get_queried_object_id();

    if (! empty($locations['primary'])) {
        $items = wp_get_nav_menu_items((int) $locations['primary']);
        foreach ((array) $items as $item) {
            if ((int) $item->menu_item_parent) {
                continue;
            }
            $is_current = ('post_type' === $item->type && (int) $item->object_id === $current)
                || (is_front_page() && untrailingslashit((string) $item->url) === untrailingslashit(home_url('/')));
            $links[] = array($item->url, $item->title, $is_current);
        }
    }

    if (! $links) {
        $fallback = array(
            array(home_url('/'), __('Home', 'norbu'), is_front_page()),
            array(home_url('/about/'), __('About', 'norbu'), is_page('about')),
            array(home_url('/therapies/'), __('Explore therapies', 'norbu'), is_page('therapies')),
            array(home_url('/practices/'), __('Find a practice', 'norbu'), is_page('practices')),
            array(home_url('/quiz/'), __('Quiz', 'norbu'), is_page('quiz')),
            array(norbu_get_blog_url(), __('Blog', 'norbu'), is_home()),
            array(home_url('/faq/'), __('FAQ', 'norbu'), is_page('faq')),
            array(home_url('/portal/'), __('Portal', 'norbu'), is_page('portal')),
        );
        $links = $fallback;
    }

    foreach ($links as $link) {
        printf(
            '<a%1$s href="%2$s">%3$s</a>',
            $link[2] ? ' class="active" aria-current="page"' : '',
            esc_url($link[0]),
            esc_html(wp_strip_all_tags($link[1]))
        );
    }
}
