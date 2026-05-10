<?php
/**
 * EBEB Butcher Training Centre Theme Functions
 */

if (!defined('ABSPATH')) {
    exit;
}

function ebeb_theme_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script'));
    add_theme_support('custom-logo', array(
        'height'      => 80,
        'width'       => 240,
        'flex-height' => true,
        'flex-width'  => true,
    ));

    register_nav_menus(array(
        'primary' => __('Primary Menu', 'ebeb-butcher-theme'),
        'footer'  => __('Footer Menu', 'ebeb-butcher-theme'),
    ));
}
add_action('after_setup_theme', 'ebeb_theme_setup');

// Strip hardcoded width/height attributes from the custom logo so CSS controls the size.
add_filter( 'get_custom_logo', function( $html ) {
    $html = preg_replace( '/ width="\d+"/', '', $html );
    $html = preg_replace( '/ height="\d+"/', '', $html );
    return $html;
} );

function ebeb_enqueue_assets() {
    $version = wp_get_theme()->get('Version');
    wp_enqueue_style('ebeb-style', get_stylesheet_uri(), array(), $version);
    wp_enqueue_script('ebeb-theme-js', get_template_directory_uri() . '/assets/js/theme.js', array(), $version, true);
}
add_action('wp_enqueue_scripts', 'ebeb_enqueue_assets');

function ebeb_body_classes($classes) {
    if (is_front_page()) {
        $classes[] = 'ebeb-home';
    }
    if (is_page_template()) {
        $classes[] = 'ebeb-template-page';
    }
    return $classes;
}
add_filter('body_class', 'ebeb_body_classes');

function ebeb_fallback_menu() {
    echo '<ul>';
    echo '<li><a href="' . esc_url(home_url('/')) . '">Home</a></li>';
    echo '<li><a href="' . esc_url(home_url('/about')) . '">About</a></li>';
    echo '<li><a href="' . esc_url(home_url('/programs')) . '">Programs</a></li>';
    echo '<li><a href="' . esc_url(home_url('/gallery')) . '">Gallery</a></li>';
    echo '<li><a href="' . esc_url(home_url('/testimonials')) . '">Testimonials</a></li>';
    echo '<li><a href="' . esc_url(home_url('/admissions')) . '">Admissions</a></li>';
    echo '<li><a href="' . esc_url(home_url('/contact')) . '">Contact</a></li>';
    echo '</ul>';
}

function ebeb_programs_data() {
    return array(
        array(
            'title' => 'Foundation Butchery Skills',
            'slug' => 'foundation-butchery-skills',
            'duration' => '6 Weeks',
            'level' => 'Beginner',
            'hours' => '95 Practical Hours',
            'cert' => 'Certification Included',
            'overview' => 'Knife fundamentals, cuts identification, trimming systems, hygiene discipline, and workstation flow.'
        ),
        array(
            'title' => 'Retail & Display Butchery',
            'slug' => 'retail-display-butchery',
            'duration' => '8 Weeks',
            'level' => 'Intermediate',
            'hours' => '120 Practical Hours',
            'cert' => 'Certification Included',
            'overview' => 'Retail display architecture, portioning precision, value-added products, and service-ready presentation.'
        ),
        array(
            'title' => 'Whole Carcass Breakdown',
            'slug' => 'whole-carcass-breakdown',
            'duration' => '10 Weeks',
            'level' => 'Advanced',
            'hours' => '160 Practical Hours',
            'cert' => 'Certification Included',
            'overview' => 'Professional seam breakdown techniques, yield strategy, and production throughput for industry operations.'
        ),
        array(
            'title' => 'Knife Mastery & Safety',
            'slug' => 'knife-mastery-safety',
            'duration' => '4 Weeks',
            'level' => 'All Levels',
            'hours' => '60 Practical Hours',
            'cert' => 'Safety Competency Certificate',
            'overview' => 'Advanced knife handling, sharpening, edge control, injury prevention, and speed with precision.'
        ),
        array(
            'title' => 'Hygiene & Food Safety',
            'slug' => 'hygiene-food-safety',
            'duration' => '3 Weeks',
            'level' => 'All Levels',
            'hours' => '40 Practical Hours',
            'cert' => 'Food Safety Certification',
            'overview' => 'HACCP-aligned workflows, contamination control, sanitation routines, and compliance readiness.'
        ),
        array(
            'title' => 'Industrial Meat Processing',
            'slug' => 'industrial-meat-processing',
            'duration' => '12 Weeks',
            'level' => 'Professional',
            'hours' => '180 Practical Hours',
            'cert' => 'Industrial Processing Certificate',
            'overview' => 'Processing line systems, packaging operations, cold chain integrity, and industrial safety protocols.'
        ),
    );
}

function ebeb_testimonials_data() {
    return array(
        array(
            'name' => 'Daniel Okoro',
            'role' => 'Retail Butcher, PrimeMart',
            'quote' => 'EBEB transformed my confidence and technical precision. I moved from trainee to lead butcher in less than a year.',
            'company' => 'PrimeMart Supermarkets'
        ),
        array(
            'name' => 'Grace Adebayo',
            'role' => 'Meat Processing Technician',
            'quote' => 'The practical intensity is unmatched. Every week felt like direct preparation for a real production environment.',
            'company' => 'FreshLine Foods'
        ),
        array(
            'name' => 'Ifeanyi James',
            'role' => 'Hospitality Butcher',
            'quote' => 'The trainers are elite. The knife safety and carcass modules gave me immediate workplace advantage.',
            'company' => 'Regal Hotels Group'
        ),
    );
}

function ebeb_faq_data() {
    return array(
        array('q' => 'How long is the training?', 'a' => 'Training duration ranges from 3 weeks short courses to 12 weeks intensive professional tracks.'),
        array('q' => 'Is certification included?', 'a' => 'Yes. Every complete program includes assessment-based certification.'),
        array('q' => 'Are beginners allowed?', 'a' => 'Yes. We offer beginner-friendly pathways and progressive tracks.'),
        array('q' => 'What careers are available?', 'a' => 'Graduates work in supermarkets, hotels, restaurants, meat processors, and food production companies.'),
        array('q' => 'Is practical training included?', 'a' => 'Practical training is core to our model with high hands-on hours in professional setups.'),
        array('q' => 'How does admissions work?', 'a' => 'Complete the application form, speak with admissions, and secure your slot for the next intake.'),
    );
}

function ebeb_output_basic_meta() {
    if (is_admin()) {
        return;
    }

    $title = wp_get_document_title();
    $description = 'EBEB Butcher Training Centre - Professional butcher training, certification, and job-ready meat processing skills.';
    $url = (is_ssl() ? 'https://' : 'http://') . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];

    echo '<meta name="description" content="' . esc_attr($description) . '">' . "\n";
    echo '<meta property="og:title" content="' . esc_attr($title) . '">' . "\n";
    echo '<meta property="og:description" content="' . esc_attr($description) . '">' . "\n";
    echo '<meta property="og:type" content="website">' . "\n";
    echo '<meta property="og:url" content="' . esc_url($url) . '">' . "\n";
}
add_action('wp_head', 'ebeb_output_basic_meta', 5);

function ebeb_output_faq_schema() {
    if ( ! is_front_page() ) {
        return;
    }

    $faq_query = new WP_Query( array(
        'post_type'      => 'ebeb_faq',
        'posts_per_page' => -1,
        'post_status'    => 'publish',
        'orderby'        => 'menu_order',
        'order'          => 'ASC',
        'no_found_rows'  => true,
    ) );

    $items = array();
    if ( $faq_query->have_posts() ) {
        while ( $faq_query->have_posts() ) {
            $faq_query->the_post();
            $items[] = array(
                '@type' => 'Question',
                'name'  => get_the_title(),
                'acceptedAnswer' => array(
                    '@type' => 'Answer',
                    'text'  => wp_strip_all_tags( get_the_content() ),
                ),
            );
        }
        wp_reset_postdata();
    } else {
        foreach ( ebeb_faq_data() as $faq ) {
            $items[] = array(
                '@type' => 'Question',
                'name'  => $faq['q'],
                'acceptedAnswer' => array(
                    '@type' => 'Answer',
                    'text'  => $faq['a'],
                ),
            );
        }
    }

    if ( empty( $items ) ) {
        return;
    }

    echo '<script type="application/ld+json">' . wp_json_encode( array(
        '@context'   => 'https://schema.org',
        '@type'      => 'FAQPage',
        'mainEntity' => $items,
    ) ) . '</script>';
}
add_action( 'wp_head', 'ebeb_output_faq_schema', 25 );

function ebeb_create_or_get_page($title, $slug, $template = '') {
    $page = get_page_by_path($slug);
    if ($page) {
        $page_id = $page->ID;
    } else {
        $page_id = wp_insert_post(array(
            'post_title'   => $title,
            'post_name'    => $slug,
            'post_status'  => 'publish',
            'post_type'    => 'page',
            'post_content' => '',
        ));
    }

    if ($page_id && $template) {
        update_post_meta($page_id, '_wp_page_template', $template);
    }

    return $page_id;
}

function ebeb_theme_activation_setup() {
    $pages = array(
        array('Home', 'home', 'front-page.php'),
        array('About', 'about', 'template-about.php'),
        array('Programs', 'programs', 'template-courses.php'),
        array('Gallery', 'gallery', 'template-gallery.php'),
        array('Testimonials', 'testimonials', 'template-testimonials.php'),
        array('Admissions', 'admissions', 'template-admissions.php'),
        array('Contact', 'contact', 'template-contact.php'),
        array('Program Details', 'program-details', 'template-program-details.php'),
    );

    $ids = array();
    foreach ($pages as $item) {
        $ids[$item[1]] = ebeb_create_or_get_page($item[0], $item[1], $item[2]);
    }

    if (!empty($ids['home'])) {
        update_option('show_on_front', 'page');
        update_option('page_on_front', (int) $ids['home']);
    }

    $menu_name = 'Primary Menu';
    $menu = wp_get_nav_menu_object($menu_name);
    $menu_id = $menu ? $menu->term_id : wp_create_nav_menu($menu_name);

    if ($menu_id && !is_wp_error($menu_id)) {
        $menu_items = array(
            'home' => 'Home',
            'about' => 'About',
            'programs' => 'Programs',
            'gallery' => 'Gallery',
            'testimonials' => 'Testimonials',
            'admissions' => 'Admissions',
            'contact' => 'Contact',
        );

        $existing_items = wp_get_nav_menu_items($menu_id);
        $existing_object_ids = array();
        if (!empty($existing_items)) {
            foreach ($existing_items as $existing_item) {
                $existing_object_ids[] = (int) $existing_item->object_id;
            }
        }

        foreach ($menu_items as $slug => $label) {
            if (!empty($ids[$slug]) && !in_array((int) $ids[$slug], $existing_object_ids, true)) {
                wp_update_nav_menu_item($menu_id, 0, array(
                    'menu-item-title' => $label,
                    'menu-item-object' => 'page',
                    'menu-item-object-id' => (int) $ids[$slug],
                    'menu-item-type' => 'post_type',
                    'menu-item-status' => 'publish'
                ));
            }
        }

        $locations = get_theme_mod('nav_menu_locations');
        if (!is_array($locations)) {
            $locations = array();
        }
        $locations['primary'] = (int) $menu_id;
        set_theme_mod('nav_menu_locations', $locations);
    }
}
add_action('after_switch_theme', 'ebeb_theme_activation_setup');

function ebeb_customize_register( $wp_customize ) {

    // ── Remove unused built-in WordPress sections ──────────────────────────────
    $wp_customize->remove_section( 'colors' );
    $wp_customize->remove_section( 'header_image' );
    $wp_customize->remove_section( 'background_image' );
    $wp_customize->remove_section( 'static_front_page' );
    $wp_customize->remove_section( 'custom_css' );

    // ── Footer Contact ─────────────────────────────────────────────────────────
    $wp_customize->add_section( 'ebeb_footer_contact', array(
        'title'    => __( 'Footer Contact Info', 'ebeb-butcher-theme' ),
        'priority' => 30,
    ) );

    $footer_settings = array(
        'ebeb_footer_email'          => array( 'admissions@ebebbutchertraining.com', 'text' ),
        'ebeb_footer_phone'          => array( '+234 800 000 0000',                  'text' ),
        'ebeb_footer_hours'          => array( 'Mon - Fri, 8:00 AM - 5:00 PM',       'text' ),
        'ebeb_footer_whatsapp_text'  => array( 'WhatsApp Quick Inquiry',              'text' ),
        'ebeb_footer_whatsapp_url'   => array( '/contact',                            'url'  ),
    );

    foreach ( $footer_settings as $key => $meta ) {
        list( $default, $type ) = $meta;

        $wp_customize->add_setting( $key, array(
            'default'           => $default,
            'sanitize_callback' => $type === 'url' ? 'esc_url_raw' : 'sanitize_text_field',
            'transport'         => 'refresh',
        ) );

        $wp_customize->add_control( new WP_Customize_Control( $wp_customize, $key, array(
            'label'    => ucwords( str_replace( array( 'ebeb_footer_', '_' ), array( '', ' ' ), $key ) ),
            'section'  => 'ebeb_footer_contact',
            'settings' => $key,
            'type'     => $type === 'url' ? 'url' : 'text',
        ) ) );
    }
}
add_action( 'customize_register', 'ebeb_customize_register' );

function ebeb_option($key, $fallback = '') {
    $value = get_theme_mod($key, $fallback);
    if ($value === '' || $value === null) {
        return $fallback;
    }
    return $value;
}

function ebeb_asset_uri($relative_path) {
    $file_path = get_template_directory() . '/' . ltrim($relative_path, '/');
    if (file_exists($file_path)) {
        return get_template_directory_uri() . '/' . ltrim($relative_path, '/');
    }
    return '';
}

function ebeb_image_url($key, $fallback_relative = '') {
    $remote = array(
        'hero' => 'https://images.unsplash.com/photo-1607623814075-e51df1bdc82f?auto=format&fit=crop&w=1600&q=80',
        'gallery_1' => 'https://images.unsplash.com/photo-1603048297172-c92544798d5a?auto=format&fit=crop&w=1200&q=80',
        'gallery_2' => 'https://images.unsplash.com/photo-1529692236671-f1dc89c7f74c?auto=format&fit=crop&w=1200&q=80',
        'gallery_3' => 'https://images.unsplash.com/photo-1594041680534-e8c8cdebd659?auto=format&fit=crop&w=1200&q=80',
        'coldroom' => 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=1200&q=80',
        'facility' => 'https://images.unsplash.com/photo-1556911220-bff31c812dba?auto=format&fit=crop&w=1200&q=80',
        'trainer_1' => 'https://images.unsplash.com/photo-1541534401786-2077eed87a72?auto=format&fit=crop&w=900&q=80',
        'trainer_2' => 'https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?auto=format&fit=crop&w=900&q=80',
    );

    if (isset($remote[$key]) && !empty($remote[$key])) {
        return esc_url($remote[$key]);
    }

    if (!empty($fallback_relative)) {
        return esc_url(ebeb_asset_uri($fallback_relative));
    }

    return '';
}

/* =========================================================
 * CUSTOM POST TYPES
 * Programs, Testimonials, FAQ Items and Instructors use
 * native WordPress CPTs — no ACF PRO repeater required.
 * ========================================================= */

function ebeb_register_cpts() {
    $types = array(
        'ebeb_program'      => array( 'Programs',      'Program',      'dashicons-awards',        array( 'title', 'excerpt', 'thumbnail', 'page-attributes' ) ),
        'ebeb_testimonial'  => array( 'Testimonials',  'Testimonial',  'dashicons-format-quote',  array( 'title', 'excerpt', 'page-attributes' ) ),
        'ebeb_faq'          => array( 'FAQ Items',     'FAQ Item',     'dashicons-editor-help',   array( 'title', 'editor', 'page-attributes' ) ),
        'ebeb_instructor'   => array( 'Instructors',   'Instructor',   'dashicons-businessman',   array( 'title', 'thumbnail', 'page-attributes' ) ),
        'ebeb_gallery_item' => array( 'Gallery Items', 'Gallery Item', 'dashicons-format-image',  array( 'title', 'thumbnail', 'page-attributes' ) ),
    );
    foreach ( $types as $slug => $cfg ) {
        register_post_type( $slug, array(
            'labels'       => array( 'name' => $cfg[0], 'singular_name' => $cfg[1], 'add_new_item' => 'Add New ' . $cfg[1], 'edit_item' => 'Edit ' . $cfg[1] ),
            'public'       => ( 'ebeb_program' === $slug ),
            'show_ui'      => true,
            'show_in_menu' => true,
            'menu_icon'    => $cfg[2],
            'supports'     => $cfg[3],
            'has_archive'  => false,
        ) );
    }
}
add_action( 'init', 'ebeb_register_cpts' );

/* =========================================================
 * PROGRAM META BOX — no ACF Pro required
 * Adds Level / Duration / Practical Hours / Certification
 * fields to each ebeb_program post in the admin.
 * ========================================================= */

function ebeb_program_meta_box_register() {
    add_meta_box(
        'ebeb_program_details',
        'Program Details',
        'ebeb_program_meta_box_render',
        'ebeb_program',
        'normal',
        'high'
    );
}
add_action( 'add_meta_boxes', 'ebeb_program_meta_box_register' );

function ebeb_program_meta_box_render( $post ) {
    wp_nonce_field( 'ebeb_program_save', 'ebeb_program_nonce' );
    $level    = get_post_meta( $post->ID, '_program_level',    true );
    $duration = get_post_meta( $post->ID, '_program_duration', true );
    $hours    = get_post_meta( $post->ID, '_program_hours',    true );
    $cert     = get_post_meta( $post->ID, '_program_cert',     true );
    ?>
    <p class="description" style="margin-bottom:12px;">
        Set the program <strong>Title</strong> and <strong>Overview</strong> in the standard Title and Excerpt fields above.
        Set the <strong>thumbnail image</strong> in the Featured Image panel.
    </p>
    <table class="form-table">
        <tr>
            <th><label for="program_level">Level</label></th>
            <td><input type="text" id="program_level" name="program_level" value="<?php echo esc_attr( $level ); ?>" class="regular-text" placeholder="e.g. Beginner, Intermediate, Advanced, All Levels"></td>
        </tr>
        <tr>
            <th><label for="program_duration">Duration</label></th>
            <td><input type="text" id="program_duration" name="program_duration" value="<?php echo esc_attr( $duration ); ?>" class="regular-text" placeholder="e.g. 6 Weeks"></td>
        </tr>
        <tr>
            <th><label for="program_hours">Practical Hours</label></th>
            <td><input type="text" id="program_hours" name="program_hours" value="<?php echo esc_attr( $hours ); ?>" class="regular-text" placeholder="e.g. 95 Practical Hours"></td>
        </tr>
        <tr>
            <th><label for="program_cert">Certification</label></th>
            <td><input type="text" id="program_cert" name="program_cert" value="<?php echo esc_attr( $cert ); ?>" class="regular-text" placeholder="e.g. Certification Included"></td>
        </tr>
    </table>
    <?php
}

function ebeb_program_meta_box_save( $post_id ) {
    if ( ! isset( $_POST['ebeb_program_nonce'] ) ) {
        return;
    }
    if ( ! wp_verify_nonce( $_POST['ebeb_program_nonce'], 'ebeb_program_save' ) ) {
        return;
    }
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
        return;
    }
    if ( ! current_user_can( 'edit_post', $post_id ) ) {
        return;
    }
    foreach ( array( 'program_level', 'program_duration', 'program_hours', 'program_cert' ) as $field ) {
        if ( isset( $_POST[ $field ] ) ) {
            update_post_meta( $post_id, '_' . $field, sanitize_text_field( wp_unslash( $_POST[ $field ] ) ) );
        }
    }
}
add_action( 'save_post_ebeb_program', 'ebeb_program_meta_box_save' );

/* =========================================================
 * TESTIMONIAL META BOX — Role and Company fields
 * ========================================================= */

function ebeb_testimonial_meta_box_register() {
    add_meta_box(
        'ebeb_testimonial_details',
        'Testimonial Details',
        'ebeb_testimonial_meta_box_render',
        'ebeb_testimonial',
        'normal',
        'high'
    );
}
add_action( 'add_meta_boxes', 'ebeb_testimonial_meta_box_register' );

function ebeb_testimonial_meta_box_render( $post ) {
    wp_nonce_field( 'ebeb_testimonial_save', 'ebeb_testimonial_nonce' );
    $role    = get_post_meta( $post->ID, '_testimonial_role',    true );
    $company = get_post_meta( $post->ID, '_testimonial_company', true );
    ?>
    <p class="description" style="margin-bottom:12px;">
        Set the graduate <strong>Name</strong> in the Title field above. Set the <strong>Quote</strong> in the Excerpt field.
    </p>
    <table class="form-table">
        <tr>
            <th><label for="testimonial_role">Role / Job Title</label></th>
            <td><input type="text" id="testimonial_role" name="testimonial_role" value="<?php echo esc_attr( $role ); ?>" class="regular-text" placeholder="e.g. Retail Butcher, PrimeMart"></td>
        </tr>
        <tr>
            <th><label for="testimonial_company">Company</label></th>
            <td><input type="text" id="testimonial_company" name="testimonial_company" value="<?php echo esc_attr( $company ); ?>" class="regular-text" placeholder="e.g. PrimeMart Supermarkets"></td>
        </tr>
    </table>
    <?php
}

function ebeb_testimonial_meta_box_save( $post_id ) {
    if ( ! isset( $_POST['ebeb_testimonial_nonce'] ) ) {
        return;
    }
    if ( ! wp_verify_nonce( $_POST['ebeb_testimonial_nonce'], 'ebeb_testimonial_save' ) ) {
        return;
    }
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
        return;
    }
    if ( ! current_user_can( 'edit_post', $post_id ) ) {
        return;
    }
    foreach ( array( 'testimonial_role', 'testimonial_company' ) as $field ) {
        if ( isset( $_POST[ $field ] ) ) {
            update_post_meta( $post_id, '_' . $field, sanitize_text_field( wp_unslash( $_POST[ $field ] ) ) );
        }
    }
}
add_action( 'save_post_ebeb_testimonial', 'ebeb_testimonial_meta_box_save' );

/* =========================================================
 * INSTRUCTOR META BOX — Specialization field
 * ========================================================= */

function ebeb_instructor_meta_box_register() {
    add_meta_box(
        'ebeb_instructor_details',
        'Instructor Details',
        'ebeb_instructor_meta_box_render',
        'ebeb_instructor',
        'normal',
        'high'
    );
}
add_action( 'add_meta_boxes', 'ebeb_instructor_meta_box_register' );

function ebeb_instructor_meta_box_render( $post ) {
    wp_nonce_field( 'ebeb_instructor_save', 'ebeb_instructor_nonce' );
    $role = get_post_meta( $post->ID, '_instructor_role',           true );
    $spec = get_post_meta( $post->ID, '_instructor_specialization', true );
    ?>
    <p class="description" style="margin-bottom:12px;">
        Set the instructor <strong>Name</strong> in the Title field above. Set the <strong>photo</strong> in the Featured Image panel.
    </p>
    <table class="form-table">
        <tr>
            <th><label for="instructor_role">Job Role / Title</label></th>
            <td><input type="text" id="instructor_role" name="instructor_role" value="<?php echo esc_attr( $role ); ?>" class="regular-text" placeholder="e.g. Lead Instructor — 15+ Years"></td>
        </tr>
        <tr>
            <th><label for="instructor_specialization">Specialization</label></th>
            <td><input type="text" id="instructor_specialization" name="instructor_specialization" value="<?php echo esc_attr( $spec ); ?>" class="regular-text" placeholder="e.g. Carcass Breakdown & Yield Optimization"></td>
        </tr>
    </table>
    <?php
}

function ebeb_instructor_meta_box_save( $post_id ) {
    if ( ! isset( $_POST['ebeb_instructor_nonce'] ) ) {
        return;
    }
    if ( ! wp_verify_nonce( $_POST['ebeb_instructor_nonce'], 'ebeb_instructor_save' ) ) {
        return;
    }
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
        return;
    }
    if ( ! current_user_can( 'edit_post', $post_id ) ) {
        return;
    }
    if ( isset( $_POST['instructor_role'] ) ) {
        update_post_meta( $post_id, '_instructor_role', sanitize_text_field( wp_unslash( $_POST['instructor_role'] ) ) );
    }
    if ( isset( $_POST['instructor_specialization'] ) ) {
        update_post_meta( $post_id, '_instructor_specialization', sanitize_text_field( wp_unslash( $_POST['instructor_specialization'] ) ) );
    }
}
add_action( 'save_post_ebeb_instructor', 'ebeb_instructor_meta_box_save' );

/* =========================================================
 * ACF / ADMIN-EDITABLE HOMEPAGE LAYER
 * All functions fall back gracefully when ACF is not active.
 * ========================================================= */

function ebeb_acf( $field_name, $fallback = '', $post_id = null ) {
    if ( ! function_exists( 'get_field' ) ) {
        return $fallback;
    }
    if ( $post_id === null ) {
        $post_id = (int) get_option( 'page_on_front' );
    }
    if ( ! $post_id ) {
        return $fallback;
    }
    $val = get_field( $field_name, $post_id );
    return ( $val !== null && $val !== false && $val !== '' && $val !== [] ) ? $val : $fallback;
}

function ebeb_acf_image( $field_name, $fallback_key = '', $fallback_relative = '', $post_id = null ) {
    if ( function_exists( 'get_field' ) ) {
        if ( $post_id === null ) {
            $post_id = (int) get_option( 'page_on_front' );
        }
        $img = get_field( $field_name, $post_id );
        if ( ! empty( $img ) ) {
            $url = is_array( $img ) ? ( $img['url'] ?? '' ) : $img;
            if ( $url ) {
                return esc_url( $url );
            }
        }
    }
    return ebeb_image_url( $fallback_key, $fallback_relative );
}

function ebeb_acf_href( $acf_field, $fallback_path ) {
    $acf_val = ebeb_acf( $acf_field, '' );
    if ( ! empty( $acf_val ) ) {
        return esc_url( $acf_val );
    }
    return esc_url( home_url( $fallback_path ) );
}

function ebeb_homepage_trust_stats() {
    $defaults = [
        [ 'value' => '1200+', 'label' => 'Graduates Trained' ],
        [ 'value' => '98%',   'label' => 'Safety Compliance Score' ],
        [ 'value' => '3500+', 'label' => 'Training Hours Delivered' ],
        [ 'value' => '900+',  'label' => 'Certifications Issued' ],
    ];
    if ( ! function_exists( 'get_field' ) ) {
        return $defaults;
    }
    $result = [];
    for ( $i = 1; $i <= 4; $i++ ) {
        $v = ebeb_acf( 'ebeb_ts_' . $i . '_value', $defaults[ $i - 1 ]['value'] );
        $l = ebeb_acf( 'ebeb_ts_' . $i . '_label', $defaults[ $i - 1 ]['label'] );
        $result[] = [ 'value' => $v, 'label' => $l ];
    }
    return $result;
}

function ebeb_homepage_career_stats() {
    $defaults = [
        [ 'value' => '91%',   'label' => 'Graduate Employment Rate' ],
        [ 'value' => '1800+', 'label' => 'Industry Placements' ],
        [ 'value' => '4200+', 'label' => 'Practical Sessions' ],
        [ 'value' => '65+',   'label' => 'Hiring Partners' ],
    ];
    if ( ! function_exists( 'get_field' ) ) {
        return $defaults;
    }
    $result = [];
    for ( $i = 1; $i <= 4; $i++ ) {
        $v = ebeb_acf( 'ebeb_cs_' . $i . '_value', $defaults[ $i - 1 ]['value'] );
        $l = ebeb_acf( 'ebeb_cs_' . $i . '_label', $defaults[ $i - 1 ]['label'] );
        $result[] = [ 'value' => $v, 'label' => $l ];
    }
    return $result;
}

function ebeb_homepage_features() {
    $defaults = [
        [ 'number' => '01', 'title' => 'Industry-Led Training',      'description' => 'Instructors with field expertise from retail, hospitality, and processing operations.' ],
        [ 'number' => '02', 'title' => 'Modern Equipment Practice',  'description' => 'Hands-on sessions with modern tools, professional stations, and operational systems.' ],
        [ 'number' => '03', 'title' => 'Certification Path',         'description' => 'Competency-based assessment with recognized certification at program completion.' ],
        [ 'number' => '04', 'title' => 'Workplace Safety Standards', 'description' => 'Deep hygiene, food safety, and injury prevention protocols integrated throughout training.' ],
    ];
    if ( ! function_exists( 'get_field' ) ) {
        return $defaults;
    }
    $result = [];
    for ( $i = 1; $i <= 4; $i++ ) {
        $n = ebeb_acf( 'ebeb_feat_' . $i . '_number', $defaults[ $i - 1 ]['number'] );
        $t = ebeb_acf( 'ebeb_feat_' . $i . '_title',  $defaults[ $i - 1 ]['title'] );
        $d = ebeb_acf( 'ebeb_feat_' . $i . '_desc',   $defaults[ $i - 1 ]['description'] );
        $result[] = [ 'number' => $n, 'title' => $t, 'description' => $d ];
    }
    return $result;
}

function ebeb_homepage_programs() {
    $acf = ebeb_acf( 'ebeb_programs' );
    if ( ! empty( $acf ) && is_array( $acf ) ) {
        return array_map( function ( $r ) {
            $img = '';
            if ( ! empty( $r['image'] ) ) {
                $img = is_array( $r['image'] ) ? esc_url( $r['image']['url'] ?? '' ) : esc_url( $r['image'] );
            }
            return [
                'title'     => $r['title']    ?? '',
                'level'     => $r['level']    ?? '',
                'duration'  => $r['duration'] ?? '',
                'hours'     => $r['hours']    ?? '',
                'cert'      => $r['cert']     ?? '',
                'overview'  => $r['overview'] ?? '',
                'image_url' => $img,
            ];
        }, $acf );
    }
    return array_map( function ( $p ) {
        $p['image_url'] = '';
        return $p;
    }, ebeb_programs_data() );
}

function ebeb_homepage_testimonials() {
    $q = new WP_Query( array(
        'post_type'      => 'ebeb_testimonial',
        'posts_per_page' => 6,
        'post_status'    => 'publish',
        'orderby'        => 'menu_order',
        'order'          => 'ASC',
    ) );
    if ( $q->have_posts() ) {
        $items = [];
        while ( $q->have_posts() ) {
            $q->the_post();
            $id      = get_the_ID();
            $items[] = [
                'name'    => get_the_title(),
                'quote'   => get_the_excerpt(),
                'role'    => get_post_meta( $id, '_testimonial_role',    true ),
                'company' => get_post_meta( $id, '_testimonial_company', true ),
            ];
        }
        wp_reset_postdata();
        return $items;
    }
    return ebeb_testimonials_data();
}

function ebeb_homepage_faq() {
    $q = new WP_Query( array(
        'post_type'      => 'ebeb_faq',
        'posts_per_page' => 10,
        'post_status'    => 'publish',
        'orderby'        => 'menu_order',
        'order'          => 'ASC',
    ) );
    if ( $q->have_posts() ) {
        $items = [];
        while ( $q->have_posts() ) {
            $q->the_post();
            $items[] = [
                'q' => get_the_title(),
                'a' => get_the_content(),
            ];
        }
        wp_reset_postdata();
        return $items;
    }
    return ebeb_faq_data();
}

function ebeb_homepage_instructors() {
    $q = new WP_Query( array(
        'post_type'      => 'ebeb_instructor',
        'posts_per_page' => 6,
        'post_status'    => 'publish',
        'orderby'        => 'menu_order',
        'order'          => 'ASC',
    ) );
    if ( $q->have_posts() ) {
        $items = [];
        while ( $q->have_posts() ) {
            $q->the_post();
            $id    = get_the_ID();
            $name  = get_the_title();
            $thumb = has_post_thumbnail( $id ) ? get_the_post_thumbnail_url( $id, 'large' ) : ebeb_image_url( 'trainer_1', 'assets/images/trainer-1.svg' );
            $items[] = [
                'image_url'      => esc_url( $thumb ),
                'name'           => $name,
                'specialization' => get_post_meta( $id, '_instructor_specialization', true ),
                'alt'            => $name,
            ];
        }
        wp_reset_postdata();
        return $items;
    }
    return [
        [ 'image_url' => ebeb_image_url( 'trainer_1', 'assets/images/trainer-1.svg' ), 'name' => 'Chief Trainer — 15+ Years',    'specialization' => 'Carcass Breakdown & Yield Optimization',  'alt' => 'Lead trainer' ],
        [ 'image_url' => ebeb_image_url( 'trainer_2', 'assets/images/trainer-2.svg' ), 'name' => 'Safety Specialist — 12+ Years', 'specialization' => 'Hygiene Systems & Workplace Compliance',   'alt' => 'Safety trainer' ],
        [ 'image_url' => ebeb_image_url( 'trainer_1', 'assets/images/trainer-1.svg' ), 'name' => 'Retail Mentor — 10+ Years',    'specialization' => 'Display Butchery & Customer Experience',  'alt' => 'Retail operations trainer' ],
    ];
}

function ebeb_register_acf_fields() {
    if ( ! function_exists( 'acf_add_local_field_group' ) ) {
        return;
    }

    acf_add_local_field_group( array(
        'key'             => 'group_ebeb_homepage',
        'title'           => 'EBEB Homepage Content',
        'menu_order'      => 0,
        'position'        => 'acf_after_title',
        'style'           => 'seamless',
        'label_placement' => 'top',
        'hide_on_screen'  => array( 'the_content', 'excerpt', 'custom_fields', 'discussion', 'comments', 'slug', 'author', 'format', 'page_attributes', 'featured_image', 'tags', 'send-trackbacks' ),
        'location'        => array(
            array( array( 'param' => 'page_type', 'operator' => '==', 'value' => 'front_page' ) ),
        ),
        'fields' => array(

            // ── HERO ─────────────────────────────────────────────────
            array( 'key' => 'field_ebeb_hp_tab_hero', 'label' => 'Hero', 'type' => 'tab' ),
            array( 'key' => 'field_ebeb_hp_hero_eyebrow',    'name' => 'ebeb_hero_eyebrow',          'label' => 'Eyebrow Text',         'type' => 'text',     'default_value' => 'PRACTICAL • PROFESSIONAL • JOB-READY' ),
            array( 'key' => 'field_ebeb_hp_hero_title',      'name' => 'ebeb_hero_title',            'label' => 'Headline',             'type' => 'text',     'default_value' => 'Become a Certified Professional Butcher' ),
            array( 'key' => 'field_ebeb_hp_hero_subtitle',   'name' => 'ebeb_hero_subtitle',         'label' => 'Subtitle',             'type' => 'textarea', 'default_value' => 'Hands-on butcher training designed for retail, hospitality, and meat processing careers. Build precision, confidence, and employable expertise in modern training environments.' ),
            array( 'key' => 'field_ebeb_hp_hero_image',      'name' => 'ebeb_hero_image',            'label' => 'Hero Image',           'type' => 'image',    'return_format' => 'array' ),
            array( 'key' => 'field_ebeb_hp_hero_btn1_text',  'name' => 'ebeb_hero_btn_primary_text', 'label' => 'Primary Button Text',  'type' => 'text',     'default_value' => 'Apply for Admission' ),
            array( 'key' => 'field_ebeb_hp_hero_btn1_url',   'name' => 'ebeb_hero_btn_primary_url',  'label' => 'Primary Button URL',   'type' => 'url',      'default_value' => '' ),
            array( 'key' => 'field_ebeb_hp_hero_btn2_text',  'name' => 'ebeb_hero_btn_secondary_text','label' => 'Secondary Button Text','type' => 'text',    'default_value' => 'Watch Training Tour' ),
            array( 'key' => 'field_ebeb_hp_hero_btn2_url',   'name' => 'ebeb_hero_btn_secondary_url', 'label' => 'Secondary Button URL', 'type' => 'url',     'default_value' => '' ),
            array( 'key' => 'field_ebeb_hp_hero_fs1v', 'name' => 'ebeb_hero_fstat_1_value', 'label' => 'Floating Stat 1 Value', 'type' => 'text', 'default_value' => '95%' ),
            array( 'key' => 'field_ebeb_hp_hero_fs1l', 'name' => 'ebeb_hero_fstat_1_label', 'label' => 'Floating Stat 1 Label', 'type' => 'text', 'default_value' => 'Practical Learning' ),
            array( 'key' => 'field_ebeb_hp_hero_fs2v', 'name' => 'ebeb_hero_fstat_2_value', 'label' => 'Floating Stat 2 Value', 'type' => 'text', 'default_value' => '8+' ),
            array( 'key' => 'field_ebeb_hp_hero_fs2l', 'name' => 'ebeb_hero_fstat_2_label', 'label' => 'Floating Stat 2 Label', 'type' => 'text', 'default_value' => 'Industry Trainers' ),
            array( 'key' => 'field_ebeb_hp_hero_fs3v', 'name' => 'ebeb_hero_fstat_3_value', 'label' => 'Floating Stat 3 Value', 'type' => 'text', 'default_value' => '100%' ),
            array( 'key' => 'field_ebeb_hp_hero_fs3l', 'name' => 'ebeb_hero_fstat_3_label', 'label' => 'Floating Stat 3 Label', 'type' => 'text', 'default_value' => 'Certification Path' ),
            array( 'key' => 'field_ebeb_hp_hero_fs4v', 'name' => 'ebeb_hero_fstat_4_value', 'label' => 'Floating Stat 4 Value', 'type' => 'text', 'default_value' => 'Job' ),
            array( 'key' => 'field_ebeb_hp_hero_fs4l', 'name' => 'ebeb_hero_fstat_4_label', 'label' => 'Floating Stat 4 Label', 'type' => 'text', 'default_value' => 'Ready Skills' ),
            array( 'key' => 'field_ebeb_hp_hero_trust_1', 'name' => 'ebeb_hero_trust_1', 'label' => 'Trust Badge 1', 'type' => 'text', 'default_value' => 'Industry-standard training' ),
            array( 'key' => 'field_ebeb_hp_hero_trust_2', 'name' => 'ebeb_hero_trust_2', 'label' => 'Trust Badge 2', 'type' => 'text', 'default_value' => 'Practical hands-on learning' ),
            array( 'key' => 'field_ebeb_hp_hero_trust_3', 'name' => 'ebeb_hero_trust_3', 'label' => 'Trust Badge 3', 'type' => 'text', 'default_value' => 'Certification included' ),

            // ── TRUST STATS ───────────────────────────────────────────
            array( 'key' => 'field_ebeb_hp_tab_trust', 'label' => 'Trust Stats', 'type' => 'tab' ),
            array( 'key' => 'field_ebeb_hp_trust_eyebrow', 'name' => 'ebeb_trust_eyebrow', 'label' => 'Eyebrow Text',  'type' => 'text',     'default_value' => 'TRUST & CERTIFICATION' ),
            array( 'key' => 'field_ebeb_hp_trust_title',   'name' => 'ebeb_trust_title',   'label' => 'Section Title', 'type' => 'text',     'default_value' => 'Industry Compliance and Certified Training Standards' ),
            array( 'key' => 'field_ebeb_hp_trust_intro',   'name' => 'ebeb_trust_intro',   'label' => 'Intro Text',    'type' => 'textarea', 'default_value' => 'Our training structure aligns with practical workplace expectations, hygiene standards, and safety-first operating systems trusted by employers.' ),
            array( 'key' => 'field_ebeb_hp_ts_1v', 'name' => 'ebeb_ts_1_value', 'label' => 'Stat 1 Value', 'type' => 'text', 'default_value' => '1200+' ),
            array( 'key' => 'field_ebeb_hp_ts_1l', 'name' => 'ebeb_ts_1_label', 'label' => 'Stat 1 Label', 'type' => 'text', 'default_value' => 'Graduates Trained' ),
            array( 'key' => 'field_ebeb_hp_ts_2v', 'name' => 'ebeb_ts_2_value', 'label' => 'Stat 2 Value', 'type' => 'text', 'default_value' => '98%' ),
            array( 'key' => 'field_ebeb_hp_ts_2l', 'name' => 'ebeb_ts_2_label', 'label' => 'Stat 2 Label', 'type' => 'text', 'default_value' => 'Safety Compliance Score' ),
            array( 'key' => 'field_ebeb_hp_ts_3v', 'name' => 'ebeb_ts_3_value', 'label' => 'Stat 3 Value', 'type' => 'text', 'default_value' => '3500+' ),
            array( 'key' => 'field_ebeb_hp_ts_3l', 'name' => 'ebeb_ts_3_label', 'label' => 'Stat 3 Label', 'type' => 'text', 'default_value' => 'Training Hours Delivered' ),
            array( 'key' => 'field_ebeb_hp_ts_4v', 'name' => 'ebeb_ts_4_value', 'label' => 'Stat 4 Value', 'type' => 'text', 'default_value' => '900+' ),
            array( 'key' => 'field_ebeb_hp_ts_4l', 'name' => 'ebeb_ts_4_label', 'label' => 'Stat 4 Label', 'type' => 'text', 'default_value' => 'Certifications Issued' ),

            // ── WHY CHOOSE ────────────────────────────────────────────
            array( 'key' => 'field_ebeb_hp_tab_features', 'label' => 'Why Choose', 'type' => 'tab' ),
            array( 'key' => 'field_ebeb_hp_feat_eyebrow', 'name' => 'ebeb_features_eyebrow', 'label' => 'Eyebrow Text',  'type' => 'text', 'default_value' => 'WHY CHOOSE EBEB' ),
            array( 'key' => 'field_ebeb_hp_feat_title',   'name' => 'ebeb_features_title',   'label' => 'Section Title', 'type' => 'text', 'default_value' => 'Built for Professional Excellence' ),
            array( 'key' => 'field_ebeb_hp_f1_num',  'name' => 'ebeb_feat_1_number', 'label' => 'Feature 1 Number',      'type' => 'text',     'default_value' => '01' ),
            array( 'key' => 'field_ebeb_hp_f1_ttl',  'name' => 'ebeb_feat_1_title',  'label' => 'Feature 1 Title',       'type' => 'text',     'default_value' => 'Industry-Led Training' ),
            array( 'key' => 'field_ebeb_hp_f1_dsc',  'name' => 'ebeb_feat_1_desc',   'label' => 'Feature 1 Description', 'type' => 'textarea', 'default_value' => 'Instructors with field expertise from retail, hospitality, and processing operations.' ),
            array( 'key' => 'field_ebeb_hp_f2_num',  'name' => 'ebeb_feat_2_number', 'label' => 'Feature 2 Number',      'type' => 'text',     'default_value' => '02' ),
            array( 'key' => 'field_ebeb_hp_f2_ttl',  'name' => 'ebeb_feat_2_title',  'label' => 'Feature 2 Title',       'type' => 'text',     'default_value' => 'Modern Equipment Practice' ),
            array( 'key' => 'field_ebeb_hp_f2_dsc',  'name' => 'ebeb_feat_2_desc',   'label' => 'Feature 2 Description', 'type' => 'textarea', 'default_value' => 'Hands-on sessions with modern tools, professional stations, and operational systems.' ),
            array( 'key' => 'field_ebeb_hp_f3_num',  'name' => 'ebeb_feat_3_number', 'label' => 'Feature 3 Number',      'type' => 'text',     'default_value' => '03' ),
            array( 'key' => 'field_ebeb_hp_f3_ttl',  'name' => 'ebeb_feat_3_title',  'label' => 'Feature 3 Title',       'type' => 'text',     'default_value' => 'Certification Path' ),
            array( 'key' => 'field_ebeb_hp_f3_dsc',  'name' => 'ebeb_feat_3_desc',   'label' => 'Feature 3 Description', 'type' => 'textarea', 'default_value' => 'Competency-based assessment with recognized certification at program completion.' ),
            array( 'key' => 'field_ebeb_hp_f4_num',  'name' => 'ebeb_feat_4_number', 'label' => 'Feature 4 Number',      'type' => 'text',     'default_value' => '04' ),
            array( 'key' => 'field_ebeb_hp_f4_ttl',  'name' => 'ebeb_feat_4_title',  'label' => 'Feature 4 Title',       'type' => 'text',     'default_value' => 'Workplace Safety Standards' ),
            array( 'key' => 'field_ebeb_hp_f4_dsc',  'name' => 'ebeb_feat_4_desc',   'label' => 'Feature 4 Description', 'type' => 'textarea', 'default_value' => 'Deep hygiene, food safety, and injury prevention protocols integrated throughout training.' ),

            // ── PROGRAMS ──────────────────────────────────────────────
            // Eyebrow + title only. The repeater is created manually in
            // WP Admin → ACF → Field Groups → "Homepage Programs".
            array( 'key' => 'field_ebeb_hp_tab_programs', 'label' => 'Programs', 'type' => 'tab' ),
            array( 'key' => 'field_ebeb_hp_prog_eyebrow', 'name' => 'ebeb_programs_eyebrow', 'label' => 'Eyebrow Text',  'type' => 'text', 'default_value' => 'POPULAR PROGRAMS' ),
            array( 'key' => 'field_ebeb_hp_prog_title',   'name' => 'ebeb_programs_title',   'label' => 'Section Title', 'type' => 'text', 'default_value' => 'Premium Programs Designed for Career Outcomes' ),

            // ── GALLERY PREVIEW ───────────────────────────────────────
            array( 'key' => 'field_ebeb_hp_tab_gallery', 'label' => 'Gallery Preview', 'type' => 'tab' ),
            array( 'key' => 'field_ebeb_hp_gal_eyebrow', 'name' => 'ebeb_gallery_eyebrow', 'label' => 'Eyebrow Text',  'type' => 'text', 'default_value' => 'TRAINING GALLERY' ),
            array( 'key' => 'field_ebeb_hp_gal_title',   'name' => 'ebeb_gallery_title',   'label' => 'Section Title', 'type' => 'text', 'default_value' => 'Cinematic Practical Training Moments' ),
            array( 'key' => 'field_ebeb_hp_gal_i1_img', 'name' => 'ebeb_gallery_item_1_image',   'label' => 'Item 1 Image',   'type' => 'image', 'return_format' => 'array' ),
            array( 'key' => 'field_ebeb_hp_gal_i1_cap', 'name' => 'ebeb_gallery_item_1_caption', 'label' => 'Item 1 Caption', 'type' => 'text', 'default_value' => 'Workshop Training' ),
            array( 'key' => 'field_ebeb_hp_gal_i2_img', 'name' => 'ebeb_gallery_item_2_image',   'label' => 'Item 2 Image',   'type' => 'image', 'return_format' => 'array' ),
            array( 'key' => 'field_ebeb_hp_gal_i2_cap', 'name' => 'ebeb_gallery_item_2_caption', 'label' => 'Item 2 Caption', 'type' => 'text', 'default_value' => 'Knife Handling' ),
            array( 'key' => 'field_ebeb_hp_gal_i3_img', 'name' => 'ebeb_gallery_item_3_image',   'label' => 'Item 3 Image',   'type' => 'image', 'return_format' => 'array' ),
            array( 'key' => 'field_ebeb_hp_gal_i3_cap', 'name' => 'ebeb_gallery_item_3_caption', 'label' => 'Item 3 Caption', 'type' => 'text', 'default_value' => 'Meat Cutting' ),
            array( 'key' => 'field_ebeb_hp_gal_btn',    'name' => 'ebeb_gallery_btn_text',        'label' => 'Button Text',    'type' => 'text', 'default_value' => 'Explore Full Gallery' ),
            array( 'key' => 'field_ebeb_hp_gal_yt',     'name' => 'ebeb_gallery_youtube_url',     'label' => 'YouTube Video URL', 'type' => 'url',  'default_value' => '', 'instructions' => 'Paste a YouTube URL (e.g. https://www.youtube.com/watch?v=xxxxx). Leave blank to hide the video embed.' ),

            // ── CAREER STATS ──────────────────────────────────────────
            array( 'key' => 'field_ebeb_hp_tab_career', 'label' => 'Career Stats', 'type' => 'tab' ),
            array( 'key' => 'field_ebeb_hp_career_eyebrow', 'name' => 'ebeb_career_eyebrow', 'label' => 'Eyebrow Text',  'type' => 'text',     'default_value' => 'CAREER OPPORTUNITIES' ),
            array( 'key' => 'field_ebeb_hp_career_title',   'name' => 'ebeb_career_title',   'label' => 'Section Title', 'type' => 'text',     'default_value' => 'Build a Career in the Meat Industry' ),
            array( 'key' => 'field_ebeb_hp_career_intro',   'name' => 'ebeb_career_intro',   'label' => 'Intro Text',    'type' => 'textarea', 'default_value' => 'Our graduates secure opportunities in supermarkets, hotels, restaurants, meat processors, and food production companies.' ),
            array( 'key' => 'field_ebeb_hp_cs_1v', 'name' => 'ebeb_cs_1_value', 'label' => 'Career Stat 1 Value', 'type' => 'text', 'default_value' => '91%' ),
            array( 'key' => 'field_ebeb_hp_cs_1l', 'name' => 'ebeb_cs_1_label', 'label' => 'Career Stat 1 Label', 'type' => 'text', 'default_value' => 'Graduate Employment Rate' ),
            array( 'key' => 'field_ebeb_hp_cs_2v', 'name' => 'ebeb_cs_2_value', 'label' => 'Career Stat 2 Value', 'type' => 'text', 'default_value' => '1800+' ),
            array( 'key' => 'field_ebeb_hp_cs_2l', 'name' => 'ebeb_cs_2_label', 'label' => 'Career Stat 2 Label', 'type' => 'text', 'default_value' => 'Industry Placements' ),
            array( 'key' => 'field_ebeb_hp_cs_3v', 'name' => 'ebeb_cs_3_value', 'label' => 'Career Stat 3 Value', 'type' => 'text', 'default_value' => '4200+' ),
            array( 'key' => 'field_ebeb_hp_cs_3l', 'name' => 'ebeb_cs_3_label', 'label' => 'Career Stat 3 Label', 'type' => 'text', 'default_value' => 'Practical Sessions' ),
            array( 'key' => 'field_ebeb_hp_cs_4v', 'name' => 'ebeb_cs_4_value', 'label' => 'Career Stat 4 Value', 'type' => 'text', 'default_value' => '65+' ),
            array( 'key' => 'field_ebeb_hp_cs_4l', 'name' => 'ebeb_cs_4_label', 'label' => 'Career Stat 4 Label', 'type' => 'text', 'default_value' => 'Hiring Partners' ),

            // ── TESTIMONIALS ──────────────────────────────────────────
            array( 'key' => 'field_ebeb_hp_tab_testimonials', 'label' => 'Testimonials', 'type' => 'tab' ),
            array( 'key' => 'field_ebeb_hp_testi_eyebrow', 'name' => 'ebeb_testimonials_eyebrow', 'label' => 'Eyebrow Text',  'type' => 'text', 'default_value' => 'TESTIMONIALS' ),
            array( 'key' => 'field_ebeb_hp_testi_title',   'name' => 'ebeb_testimonials_title',   'label' => 'Section Title', 'type' => 'text', 'default_value' => 'Success Stories from Our Graduates' ),
            array( 'key' => 'field_ebeb_hp_testi_note', 'label' => 'Manage testimonials via WP Admin → Testimonials', 'type' => 'message', 'message' => 'Add or edit individual testimonials in <strong>WP Admin → Testimonials</strong>. Each testimonial post uses the Title (name), Excerpt (quote), and the Testimonial Details meta box (Role, Company).' ),

            // ── INSTRUCTORS ───────────────────────────────────────────
            array( 'key' => 'field_ebeb_hp_tab_instructors', 'label' => 'Instructors', 'type' => 'tab' ),
            array( 'key' => 'field_ebeb_hp_instr_eyebrow', 'name' => 'ebeb_instructors_eyebrow', 'label' => 'Eyebrow Text',  'type' => 'text', 'default_value' => 'INSTRUCTOR HIGHLIGHTS' ),
            array( 'key' => 'field_ebeb_hp_instr_title',   'name' => 'ebeb_instructors_title',   'label' => 'Section Title', 'type' => 'text', 'default_value' => 'Learn from Recognized Industry Experts' ),
            array( 'key' => 'field_ebeb_hp_instr_note', 'label' => 'Manage instructors via WP Admin → Instructors', 'type' => 'message', 'message' => 'Add or edit instructors in <strong>WP Admin → Instructors</strong>. Each post uses the Title (name), Featured Image (photo), and the Instructor Details meta box (Specialization).' ),

            // ── FAQ ───────────────────────────────────────────────────
            array( 'key' => 'field_ebeb_hp_tab_faq', 'label' => 'FAQ', 'type' => 'tab' ),
            array( 'key' => 'field_ebeb_hp_faq_eyebrow', 'name' => 'ebeb_faq_eyebrow', 'label' => 'Eyebrow Text',  'type' => 'text', 'default_value' => 'FAQ PREVIEW' ),
            array( 'key' => 'field_ebeb_hp_faq_title',   'name' => 'ebeb_faq_title',   'label' => 'Section Title', 'type' => 'text', 'default_value' => 'Admissions & Training Questions' ),
            array( 'key' => 'field_ebeb_hp_faq_note', 'label' => 'Manage FAQ items via WP Admin → FAQ Items', 'type' => 'message', 'message' => 'Add or edit FAQ items in <strong>WP Admin → FAQ Items</strong>. The post Title is the question; the post Content is the answer. Use Menu Order (Page Attributes) to control display order.' ),

            // ── FINAL CTA ─────────────────────────────────────────────
            array( 'key' => 'field_ebeb_hp_tab_cta', 'label' => 'Final CTA', 'type' => 'tab' ),
            array( 'key' => 'field_ebeb_hp_cta_eyebrow',   'name' => 'ebeb_cta_eyebrow',           'label' => 'Eyebrow Text',          'type' => 'text',     'default_value' => 'LIMITED SEATS AVAILABLE' ),
            array( 'key' => 'field_ebeb_hp_cta_title',     'name' => 'ebeb_cta_title',             'label' => 'Title',                 'type' => 'text',     'default_value' => 'Start Your Professional Butchery Career Today' ),
            array( 'key' => 'field_ebeb_hp_cta_subtitle',  'name' => 'ebeb_cta_subtitle',          'label' => 'Subtitle',              'type' => 'textarea', 'default_value' => 'Secure your place in the next training intake and gain practical, industry-standard expertise that employers trust.' ),
            array( 'key' => 'field_ebeb_hp_cta_btn1_text', 'name' => 'ebeb_cta_btn_primary_text',   'label' => 'Primary Button Text',   'type' => 'text', 'default_value' => 'Apply Now' ),
            array( 'key' => 'field_ebeb_hp_cta_btn1_url',  'name' => 'ebeb_cta_btn_primary_url',    'label' => 'Primary Button URL',    'type' => 'url',  'default_value' => '' ),
            array( 'key' => 'field_ebeb_hp_cta_btn2_text', 'name' => 'ebeb_cta_btn_secondary_text', 'label' => 'Secondary Button Text', 'type' => 'text', 'default_value' => 'Contact Admissions' ),
            array( 'key' => 'field_ebeb_hp_cta_btn2_url',  'name' => 'ebeb_cta_btn_secondary_url',  'label' => 'Secondary Button URL',  'type' => 'url',  'default_value' => '' ),
        ),
    ) );
}
add_action( 'acf/init', 'ebeb_register_acf_fields' );

// Force classic editor for front page and all custom-template pages so ACF tabs are visible.
add_filter( 'use_block_editor_for_post', function ( $use_block_editor, $post ) {
    if ( ! $post || $post->post_type !== 'page' ) {
        return $use_block_editor;
    }
    if ( (int) $post->ID === (int) get_option( 'page_on_front' ) ) {
        return false;
    }
    $custom_templates = array(
        'template-about.php',
        'template-contact.php',
        'template-admissions.php',
        'template-testimonials.php',
        'template-gallery.php',
        'template-courses.php',
        'template-program-details.php',
    );
    if ( in_array( get_page_template_slug( $post->ID ), $custom_templates, true ) ) {
        return false;
    }
    return $use_block_editor;
}, 10, 2 );


function ebeb_seed_acf_defaults() {
    if ( ! function_exists( 'update_field' ) ) {
        return;
    }
    $post_id = (int) get_option( 'page_on_front' );
    if ( ! $post_id ) {
        return;
    }
    $flag = 'ebeb_acf_seeded_v5_' . $post_id;
    if ( get_option( $flag ) ) {
        return;
    }

    // ── HERO ──────────────────────────────────────────────────────────────────
    update_field( 'ebeb_hero_eyebrow',            'PRACTICAL • PROFESSIONAL • JOB-READY',  $post_id );
    update_field( 'ebeb_hero_title',              'Become a Certified Professional Butcher', $post_id );
    update_field( 'ebeb_hero_subtitle',           'Hands-on butcher training designed for retail, hospitality, and meat processing careers. Build precision, confidence, and employable expertise in modern training environments.', $post_id );
    update_field( 'ebeb_hero_btn_primary_text',   'Apply for Admission',     $post_id );
    update_field( 'ebeb_hero_btn_primary_url',    home_url( '/admissions' ), $post_id );
    update_field( 'ebeb_hero_btn_secondary_text', 'Watch Training Tour',     $post_id );
    update_field( 'ebeb_hero_btn_secondary_url',  home_url( '/gallery' ),    $post_id );
    update_field( 'ebeb_hero_fstat_1_value',      '95%',                     $post_id );
    update_field( 'ebeb_hero_fstat_1_label',      'Practical Learning',      $post_id );
    update_field( 'ebeb_hero_fstat_2_value',      '8+',                      $post_id );
    update_field( 'ebeb_hero_fstat_2_label',      'Industry Trainers',       $post_id );
    update_field( 'ebeb_hero_fstat_3_value',      '100%',                    $post_id );
    update_field( 'ebeb_hero_fstat_3_label',      'Certification Path',      $post_id );
    update_field( 'ebeb_hero_fstat_4_value',      'Job',                     $post_id );
    update_field( 'ebeb_hero_fstat_4_label',      'Ready Skills',            $post_id );
    update_field( 'ebeb_hero_trust_1',            'Industry-standard training',  $post_id );
    update_field( 'ebeb_hero_trust_2',            'Practical hands-on learning', $post_id );
    update_field( 'ebeb_hero_trust_3',            'Certification included',       $post_id );

    // ── TRUST & CERTIFICATION ─────────────────────────────────────────────────
    update_field( 'ebeb_trust_eyebrow', 'TRUST & CERTIFICATION', $post_id );
    update_field( 'ebeb_trust_title',   'Industry Compliance and Certified Training Standards', $post_id );
    update_field( 'ebeb_trust_intro',   'Our training structure aligns with practical workplace expectations, hygiene standards, and safety-first operating systems trusted by employers.', $post_id );
    update_field( 'ebeb_ts_1_value', '1200+',                    $post_id );
    update_field( 'ebeb_ts_1_label', 'Graduates Trained',        $post_id );
    update_field( 'ebeb_ts_2_value', '98%',                      $post_id );
    update_field( 'ebeb_ts_2_label', 'Safety Compliance Score',  $post_id );
    update_field( 'ebeb_ts_3_value', '3500+',                    $post_id );
    update_field( 'ebeb_ts_3_label', 'Training Hours Delivered', $post_id );
    update_field( 'ebeb_ts_4_value', '900+',                     $post_id );
    update_field( 'ebeb_ts_4_label', 'Certifications Issued',    $post_id );

    // ── WHY CHOOSE EBEB (FEATURES) ────────────────────────────────────────────
    update_field( 'ebeb_features_eyebrow', 'WHY CHOOSE EBEB', $post_id );
    update_field( 'ebeb_features_title',   'Built for Professional Excellence', $post_id );
    update_field( 'ebeb_feat_1_number', '01',                                                                                   $post_id );
    update_field( 'ebeb_feat_1_title',  'Industry-Led Training',                                                               $post_id );
    update_field( 'ebeb_feat_1_desc',   'Instructors with field expertise from retail, hospitality, and processing operations.', $post_id );
    update_field( 'ebeb_feat_2_number', '02',                                                                                   $post_id );
    update_field( 'ebeb_feat_2_title',  'Modern Equipment Practice',                                                           $post_id );
    update_field( 'ebeb_feat_2_desc',   'Hands-on sessions with modern tools, professional stations, and operational systems.',  $post_id );
    update_field( 'ebeb_feat_3_number', '03',                                                                                   $post_id );
    update_field( 'ebeb_feat_3_title',  'Certification Path',                                                                  $post_id );
    update_field( 'ebeb_feat_3_desc',   'Competency-based assessment with recognized certification at program completion.',      $post_id );
    update_field( 'ebeb_feat_4_number', '04',                                                                                   $post_id );
    update_field( 'ebeb_feat_4_title',  'Workplace Safety Standards',                                                          $post_id );
    update_field( 'ebeb_feat_4_desc',   'Deep hygiene, food safety, and injury prevention protocols integrated throughout training.', $post_id );

    // ── PROGRAMS eyebrow + title only (repeater is admin-managed) ────────────
    update_field( 'ebeb_programs_eyebrow', 'POPULAR PROGRAMS', $post_id );
    update_field( 'ebeb_programs_title',   'Premium Programs Designed for Career Outcomes', $post_id );

    // ── GALLERY PREVIEW ───────────────────────────────────────────────────────
    update_field( 'ebeb_gallery_eyebrow',        'TRAINING GALLERY',                     $post_id );
    update_field( 'ebeb_gallery_title',          'Cinematic Practical Training Moments', $post_id );
    update_field( 'ebeb_gallery_item_1_caption', 'Workshop Training',                    $post_id );
    update_field( 'ebeb_gallery_item_2_caption', 'Knife Handling',                       $post_id );
    update_field( 'ebeb_gallery_item_3_caption', 'Meat Cutting',                         $post_id );
    update_field( 'ebeb_gallery_btn_text',       'Explore Full Gallery',                 $post_id );

    // ── CAREER OPPORTUNITIES ──────────────────────────────────────────────────
    update_field( 'ebeb_career_eyebrow', 'CAREER OPPORTUNITIES', $post_id );
    update_field( 'ebeb_career_title',   'Build a Career in the Meat Industry', $post_id );
    update_field( 'ebeb_career_intro',   'Our graduates secure opportunities in supermarkets, hotels, restaurants, meat processors, and food production companies.', $post_id );
    update_field( 'ebeb_cs_1_value', '91%',                      $post_id );
    update_field( 'ebeb_cs_1_label', 'Graduate Employment Rate', $post_id );
    update_field( 'ebeb_cs_2_value', '1800+',                    $post_id );
    update_field( 'ebeb_cs_2_label', 'Industry Placements',      $post_id );
    update_field( 'ebeb_cs_3_value', '4200+',                    $post_id );
    update_field( 'ebeb_cs_3_label', 'Practical Sessions',       $post_id );
    update_field( 'ebeb_cs_4_value', '65+',                      $post_id );
    update_field( 'ebeb_cs_4_label', 'Hiring Partners',          $post_id );

    // ── TESTIMONIALS eyebrow + title only (CPT-managed) ──────────────────────
    update_field( 'ebeb_testimonials_eyebrow', 'TESTIMONIALS', $post_id );
    update_field( 'ebeb_testimonials_title',   'Success Stories from Our Graduates', $post_id );

    // ── INSTRUCTORS eyebrow + title only (CPT-managed) ───────────────────────
    update_field( 'ebeb_instructors_eyebrow', 'INSTRUCTOR HIGHLIGHTS', $post_id );
    update_field( 'ebeb_instructors_title',   'Learn from Recognized Industry Experts', $post_id );

    // ── FAQ eyebrow + title only (CPT-managed) ───────────────────────────────
    update_field( 'ebeb_faq_eyebrow', 'FAQ PREVIEW', $post_id );
    update_field( 'ebeb_faq_title',   'Admissions & Training Questions', $post_id );

    // ── FINAL CTA ─────────────────────────────────────────────────────────────
    update_field( 'ebeb_cta_eyebrow',            'LIMITED SEATS AVAILABLE',  $post_id );
    update_field( 'ebeb_cta_title',              'Start Your Professional Butchery Career Today', $post_id );
    update_field( 'ebeb_cta_subtitle',           'Secure your place in the next training intake and gain practical, industry-standard expertise that employers trust.', $post_id );
    update_field( 'ebeb_cta_btn_primary_text',   'Apply Now',                $post_id );
    update_field( 'ebeb_cta_btn_primary_url',    home_url( '/admissions' ),  $post_id );
    update_field( 'ebeb_cta_btn_secondary_text', 'Contact Admissions',       $post_id );
    update_field( 'ebeb_cta_btn_secondary_url',  home_url( '/contact' ),     $post_id );

    update_option( $flag, '1' );
}
add_action( 'admin_init', 'ebeb_seed_acf_defaults' );

/**
 * One-time seed: create default CPT posts for Testimonials, Instructors, and FAQ Items.
 * Only runs once per site (flag is stored in wp_options, not per-page).
 */
function ebeb_seed_cpt_defaults() {
    $flag = 'ebeb_cpt_seeded_v1';
    if ( get_option( $flag ) ) {
        return;
    }

    // ── TESTIMONIALS ──────────────────────────────────────────────────────────
    $testimonials = array(
        array(
            'name'    => 'Daniel Okoro',
            'role'    => 'Retail Butcher, PrimeMart',
            'company' => 'PrimeMart Supermarkets',
            'quote'   => 'EBEB transformed my confidence and technical precision. I moved from trainee to lead butcher in less than a year.',
            'order'   => 1,
        ),
        array(
            'name'    => 'Grace Adebayo',
            'role'    => 'Meat Processing Technician',
            'company' => 'FreshLine Foods',
            'quote'   => 'The practical intensity is unmatched. Every week felt like direct preparation for a real production environment.',
            'order'   => 2,
        ),
        array(
            'name'    => 'Ifeanyi James',
            'role'    => 'Hospitality Butcher',
            'company' => 'Regal Hotels Group',
            'quote'   => 'The trainers are elite. The knife safety and carcass modules gave me immediate workplace advantage.',
            'order'   => 3,
        ),
    );
    foreach ( $testimonials as $t ) {
        $existing = get_posts( array( 'post_type' => 'ebeb_testimonial', 'title' => $t['name'], 'post_status' => 'any', 'numberposts' => 1 ) );
        if ( ! empty( $existing ) ) {
            continue;
        }
        $pid = wp_insert_post( array(
            'post_type'      => 'ebeb_testimonial',
            'post_title'     => $t['name'],
            'post_excerpt'   => $t['quote'],
            'post_status'    => 'publish',
            'menu_order'     => $t['order'],
        ) );
        if ( $pid && ! is_wp_error( $pid ) ) {
            update_post_meta( $pid, '_testimonial_role',    $t['role'] );
            update_post_meta( $pid, '_testimonial_company', $t['company'] );
        }
    }

    // ── INSTRUCTORS ───────────────────────────────────────────────────────────
    $instructors = array(
        array( 'name' => 'Chief Trainer — 15+ Years',     'spec' => 'Carcass Breakdown & Yield Optimization', 'order' => 1 ),
        array( 'name' => 'Safety Specialist — 12+ Years', 'spec' => 'Hygiene Systems & Workplace Compliance', 'order' => 2 ),
        array( 'name' => 'Retail Mentor — 10+ Years',     'spec' => 'Display Butchery & Customer Experience', 'order' => 3 ),
    );
    foreach ( $instructors as $instr ) {
        $existing = get_posts( array( 'post_type' => 'ebeb_instructor', 'title' => $instr['name'], 'post_status' => 'any', 'numberposts' => 1 ) );
        if ( ! empty( $existing ) ) {
            continue;
        }
        $pid = wp_insert_post( array(
            'post_type'   => 'ebeb_instructor',
            'post_title'  => $instr['name'],
            'post_status' => 'publish',
            'menu_order'  => $instr['order'],
        ) );
        if ( $pid && ! is_wp_error( $pid ) ) {
            update_post_meta( $pid, '_instructor_specialization', $instr['spec'] );
        }
    }

    // ── FAQ ITEMS ─────────────────────────────────────────────────────────────
    $faqs = array(
        array( 'q' => 'How long is the training?',       'a' => 'Training duration ranges from 3 weeks short courses to 12 weeks intensive professional tracks.',              'order' => 1 ),
        array( 'q' => 'Is certification included?',      'a' => 'Yes. Every complete program includes assessment-based certification.',                                         'order' => 2 ),
        array( 'q' => 'Are beginners allowed?',          'a' => 'Yes. We offer beginner-friendly pathways and progressive tracks.',                                             'order' => 3 ),
        array( 'q' => 'What careers are available?',     'a' => 'Graduates work in supermarkets, hotels, restaurants, meat processors, and food production companies.',        'order' => 4 ),
        array( 'q' => 'Is practical training included?', 'a' => 'Practical training is core to our model with high hands-on hours in professional setups.',                    'order' => 5 ),
        array( 'q' => 'How does admissions work?',       'a' => 'Complete the application form, speak with admissions, and secure your slot for the next intake.',             'order' => 6 ),
    );
    foreach ( $faqs as $faq ) {
        $existing = get_posts( array( 'post_type' => 'ebeb_faq', 'title' => $faq['q'], 'post_status' => 'any', 'numberposts' => 1 ) );
        if ( ! empty( $existing ) ) {
            continue;
        }
        wp_insert_post( array(
            'post_type'    => 'ebeb_faq',
            'post_title'   => $faq['q'],
            'post_content' => $faq['a'],
            'post_status'  => 'publish',
            'menu_order'   => $faq['order'],
        ) );
    }

    update_option( $flag, '1' );
}
add_action( 'admin_init', 'ebeb_seed_cpt_defaults' );

// One-time cleanup: wipe all stale ebeb_programs repeater meta left
// by previous seeding attempts so the manually-created ACF field starts clean.
function ebeb_purge_programs_meta() {
    $post_id = (int) get_option( 'page_on_front' );
    if ( ! $post_id ) {
        return;
    }
    $flag = 'ebeb_programs_meta_purged_v1_' . $post_id;
    if ( get_option( $flag ) ) {
        return;
    }
    for ( $i = 0; $i < 12; $i++ ) {
        foreach ( array( 'title', 'level', 'duration', 'hours', 'cert', 'overview', 'image' ) as $sub ) {
            delete_post_meta( $post_id, 'ebeb_programs_' . $i . '_' . $sub );
            delete_post_meta( $post_id, '_ebeb_programs_' . $i . '_' . $sub );
        }
    }
    delete_post_meta( $post_id, 'ebeb_programs' );
    delete_post_meta( $post_id, '_ebeb_programs' );
    update_option( $flag, '1' );
}
add_action( 'admin_init', 'ebeb_purge_programs_meta' );

/* =========================================================
 * HELPER — read an ACF field from the current page post
 * ========================================================= */
function ebeb_page_acf( $field, $fallback = '' ) {
    if ( ! function_exists( 'get_field' ) ) {
        return $fallback;
    }
    $val = get_field( $field );
    return ( $val !== null && $val !== false && $val !== '' ) ? $val : $fallback;
}

/* =========================================================
 * ABOUT PAGE — ACF FIELD GROUP
 * ========================================================= */
function ebeb_register_about_acf_fields() {
    if ( ! function_exists( 'acf_add_local_field_group' ) ) return;
    acf_add_local_field_group( array(
        'key'      => 'group_ebeb_about',
        'title'    => 'About Page Content',
        'location' => array( array( array( 'param' => 'page_template', 'operator' => '==', 'value' => 'template-about.php' ) ) ),
        'position' => 'acf_after_title', 'style' => 'seamless',
        'hide_on_screen' => array( 'the_content', 'excerpt', 'custom_fields', 'discussion', 'comments', 'slug', 'author', 'format', 'page_attributes', 'featured_image', 'tags', 'send-trackbacks' ),
        'fields' => array(
            array( 'key' => 'field_ab_tab_hero',   'label' => 'Hero',             'type' => 'tab' ),
            array( 'key' => 'field_ab_eyebrow',    'name' => 'ebeb_about_eyebrow',  'label' => 'Eyebrow',     'type' => 'text',     'default_value' => 'ABOUT EBEB' ),
            array( 'key' => 'field_ab_title',      'name' => 'ebeb_about_title',    'label' => 'Headline',    'type' => 'text',     'default_value' => 'Building the Future of Professional Butchery Training' ),
            array( 'key' => 'field_ab_intro',      'name' => 'ebeb_about_intro',    'label' => 'Intro Text',  'type' => 'textarea', 'default_value' => 'EBEB Butcher Training Centre develops practical, disciplined, and job-ready professionals through elite hands-on education.' ),

            array( 'key' => 'field_ab_tab_story',  'label' => 'Story & Mission',   'type' => 'tab' ),
            array( 'key' => 'field_ab_story_t',    'name' => 'ebeb_about_story_title',  'label' => 'Story Title',    'type' => 'text',     'default_value' => 'Our Story' ),
            array( 'key' => 'field_ab_story_txt',  'name' => 'ebeb_about_story_text',   'label' => 'Story Text',     'type' => 'textarea', 'rows' => 6, 'default_value' => "EBEB was founded to solve one critical industry gap: practical butcher training that meets real employer expectations. From retail counters to industrial processing floors, our model prioritizes precision, safety, and operational discipline.\n\nWe have evolved into a premium vocational institution trusted by students, employers, and food-industry operators for producing graduates who are truly workplace ready." ),
            array( 'key' => 'field_ab_mv_t',       'name' => 'ebeb_about_mv_title',     'label' => 'M&V Title',      'type' => 'text',     'default_value' => 'Mission & Vision' ),
            array( 'key' => 'field_ab_mission',    'name' => 'ebeb_about_mission',      'label' => 'Mission',        'type' => 'textarea', 'default_value' => 'To produce highly skilled butchers equipped with modern practical competence, food safety excellence, and professional ethics.' ),
            array( 'key' => 'field_ab_vision',     'name' => 'ebeb_about_vision',       'label' => 'Vision',         'type' => 'textarea', 'default_value' => 'To become the #1 butcher training institution in the region, recognized for elite practical outcomes and graduate employability.' ),

            array( 'key' => 'field_ab_tab_vals',   'label' => 'Core Values',       'type' => 'tab' ),
            array( 'key' => 'field_ab_cv1n',  'name' => 'ebeb_about_cv1_num',   'label' => 'Value 1 Number',      'type' => 'text',     'default_value' => '01' ),
            array( 'key' => 'field_ab_cv1t',  'name' => 'ebeb_about_cv1_title', 'label' => 'Value 1 Title',       'type' => 'text',     'default_value' => 'Safety First' ),
            array( 'key' => 'field_ab_cv1d',  'name' => 'ebeb_about_cv1_desc',  'label' => 'Value 1 Description', 'type' => 'textarea', 'default_value' => 'Food hygiene and workplace safety are embedded into every module and practical session.' ),
            array( 'key' => 'field_ab_cv2n',  'name' => 'ebeb_about_cv2_num',   'label' => 'Value 2 Number',      'type' => 'text',     'default_value' => '02' ),
            array( 'key' => 'field_ab_cv2t',  'name' => 'ebeb_about_cv2_title', 'label' => 'Value 2 Title',       'type' => 'text',     'default_value' => 'Practical Mastery' ),
            array( 'key' => 'field_ab_cv2d',  'name' => 'ebeb_about_cv2_desc',  'label' => 'Value 2 Description', 'type' => 'textarea', 'default_value' => 'High repetition training builds confidence, speed, and professional precision.' ),
            array( 'key' => 'field_ab_cv3n',  'name' => 'ebeb_about_cv3_num',   'label' => 'Value 3 Number',      'type' => 'text',     'default_value' => '03' ),
            array( 'key' => 'field_ab_cv3t',  'name' => 'ebeb_about_cv3_title', 'label' => 'Value 3 Title',       'type' => 'text',     'default_value' => 'Professional Discipline' ),
            array( 'key' => 'field_ab_cv3d',  'name' => 'ebeb_about_cv3_desc',  'label' => 'Value 3 Description', 'type' => 'textarea', 'default_value' => 'We train students to perform with consistency, ethics, and production reliability.' ),
            array( 'key' => 'field_ab_cv4n',  'name' => 'ebeb_about_cv4_num',   'label' => 'Value 4 Number',      'type' => 'text',     'default_value' => '04' ),
            array( 'key' => 'field_ab_cv4t',  'name' => 'ebeb_about_cv4_title', 'label' => 'Value 4 Title',       'type' => 'text',     'default_value' => 'Industry Relevance' ),
            array( 'key' => 'field_ab_cv4d',  'name' => 'ebeb_about_cv4_desc',  'label' => 'Value 4 Description', 'type' => 'textarea', 'default_value' => 'Curriculum aligns with current workforce and compliance standards.' ),

            array( 'key' => 'field_ab_tab_phil',   'label' => 'Philosophy & Facilities', 'type' => 'tab' ),
            array( 'key' => 'field_ab_phil_t',  'name' => 'ebeb_about_phil_title', 'label' => 'Philosophy Title', 'type' => 'text',     'default_value' => 'Training Philosophy' ),
            array( 'key' => 'field_ab_phil_tx', 'name' => 'ebeb_about_phil_text',  'label' => 'Philosophy Text',  'type' => 'textarea', 'rows' => 5, 'default_value' => "Our philosophy is simple: technical confidence is built through guided repetition in realistic environments. We combine instructor-led demonstrations, supervised practice, and measurable assessment to build genuine competence.\n\nStudents graduate with practical confidence in carcass handling, cutting systems, hygiene protocols, and commercial workflow readiness." ),
            array( 'key' => 'field_ab_fac_t',  'name' => 'ebeb_about_fac_title',  'label' => 'Facility Section Title', 'type' => 'text', 'default_value' => 'Facility Showcase' ),
            array( 'key' => 'field_ab_fac1i',  'name' => 'ebeb_about_fac1_img',   'label' => 'Facility 1 Image',   'type' => 'image', 'return_format' => 'array' ),
            array( 'key' => 'field_ab_fac1c',  'name' => 'ebeb_about_fac1_cap',   'label' => 'Facility 1 Caption', 'type' => 'text',  'default_value' => 'Practical Skills Lab' ),
            array( 'key' => 'field_ab_fac2i',  'name' => 'ebeb_about_fac2_img',   'label' => 'Facility 2 Image',   'type' => 'image', 'return_format' => 'array' ),
            array( 'key' => 'field_ab_fac2c',  'name' => 'ebeb_about_fac2_cap',   'label' => 'Facility 2 Caption', 'type' => 'text',  'default_value' => 'Cold Room Operations' ),

            array( 'key' => 'field_ab_tab_lead',   'label' => 'Team',              'type' => 'tab' ),
            array( 'key' => 'field_ab_team_ey', 'name' => 'ebeb_about_team_eyebrow',          'label' => 'Eyebrow',          'type' => 'text',     'default_value' => 'OUR TEAM' ),
            array( 'key' => 'field_ab_lead_st', 'name' => 'ebeb_about_lead_section_title',    'label' => 'Section Title',    'type' => 'text',     'default_value' => 'Meet the Instructors' ),
            array( 'key' => 'field_ab_team_in', 'name' => 'ebeb_about_team_intro',            'label' => 'Intro Text',       'type' => 'textarea', 'default_value' => 'Industry veterans with real-world experience in retail butchery, carcass processing, and food safety compliance.' ),
            array( 'key' => 'field_ab_team_note', 'label' => 'Team members are managed via WP Admin → Instructors', 'type' => 'message', 'message' => 'Add or edit team members in <strong>WP Admin → Instructors</strong>. Each member supports: Title (name), Featured Image (photo), and the Instructor Details meta box (Role, Specialization). Use Menu Order to control display order.' ),

            array( 'key' => 'field_ab_tab_journey', 'label' => 'Journey',          'type' => 'tab' ),
            array( 'key' => 'field_ab_jour_st', 'name' => 'ebeb_about_journey_title', 'label' => 'Section Title',     'type' => 'text',     'default_value' => 'Our Journey' ),
            array( 'key' => 'field_ab_ms1y',    'name' => 'ebeb_about_ms1_year',      'label' => 'Milestone 1 Year',  'type' => 'text',     'default_value' => '2018' ),
            array( 'key' => 'field_ab_ms1t',    'name' => 'ebeb_about_ms1_text',      'label' => 'Milestone 1 Text',  'type' => 'textarea', 'default_value' => 'EBEB founded with practical-first training model.' ),
            array( 'key' => 'field_ab_ms2y',    'name' => 'ebeb_about_ms2_year',      'label' => 'Milestone 2 Year',  'type' => 'text',     'default_value' => '2020' ),
            array( 'key' => 'field_ab_ms2t',    'name' => 'ebeb_about_ms2_text',      'label' => 'Milestone 2 Text',  'type' => 'textarea', 'default_value' => 'Expanded curriculum with industry-certified modules.' ),
            array( 'key' => 'field_ab_ms3y',    'name' => 'ebeb_about_ms3_year',      'label' => 'Milestone 3 Year',  'type' => 'text',     'default_value' => '2022' ),
            array( 'key' => 'field_ab_ms3t',    'name' => 'ebeb_about_ms3_text',      'label' => 'Milestone 3 Text',  'type' => 'textarea', 'default_value' => 'Launched advanced processing and cold-chain tracks.' ),
            array( 'key' => 'field_ab_ms4y',    'name' => 'ebeb_about_ms4_year',      'label' => 'Milestone 4 Year',  'type' => 'text',     'default_value' => '2025' ),
            array( 'key' => 'field_ab_ms4t',    'name' => 'ebeb_about_ms4_text',      'label' => 'Milestone 4 Text',  'type' => 'textarea', 'default_value' => 'Recognized as one of the region\'s fastest-growing vocational brands.' ),
        ),
    ) );
}
add_action( 'acf/init', 'ebeb_register_about_acf_fields' );

/* =========================================================
 * CONTACT PAGE — ACF FIELD GROUP
 * ========================================================= */
function ebeb_register_contact_acf_fields() {
    if ( ! function_exists( 'acf_add_local_field_group' ) ) return;
    acf_add_local_field_group( array(
        'key'      => 'group_ebeb_contact',
        'title'    => 'Contact Page Content',
        'location' => array( array( array( 'param' => 'page_template', 'operator' => '==', 'value' => 'template-contact.php' ) ) ),
        'position' => 'acf_after_title', 'style' => 'seamless',
        'hide_on_screen' => array( 'the_content', 'excerpt', 'custom_fields', 'discussion', 'comments', 'slug', 'author', 'format', 'page_attributes', 'featured_image', 'tags', 'send-trackbacks' ),
        'fields' => array(
            array( 'key' => 'field_ct_tab_hero',  'label' => 'Hero',         'type' => 'tab' ),
            array( 'key' => 'field_ct_eyebrow',   'name' => 'ebeb_contact_eyebrow', 'label' => 'Eyebrow',    'type' => 'text',     'default_value' => 'CONTACT' ),
            array( 'key' => 'field_ct_title',     'name' => 'ebeb_contact_title',   'label' => 'Headline',   'type' => 'text',     'default_value' => 'Contact Admissions & Training Support' ),
            array( 'key' => 'field_ct_intro',     'name' => 'ebeb_contact_intro',   'label' => 'Intro Text', 'type' => 'textarea', 'default_value' => 'Reach our admissions team for enrollment guidance, program advice, tuition details, and quick support.' ),

            array( 'key' => 'field_ct_tab_info',  'label' => 'Contact Info', 'type' => 'tab' ),
            array( 'key' => 'field_ct_address',   'name' => 'ebeb_contact_address', 'label' => 'Address',      'type' => 'text',    'default_value' => '12 Skills Avenue, Training District' ),
            array( 'key' => 'field_ct_phone',     'name' => 'ebeb_contact_phone',   'label' => 'Phone',        'type' => 'text',    'default_value' => '+234 800 000 0000' ),
            array( 'key' => 'field_ct_email',     'name' => 'ebeb_contact_email',   'label' => 'Email',        'type' => 'text',    'default_value' => 'admissions@ebebbutchertraining.com' ),
            array( 'key' => 'field_ct_hours',     'name' => 'ebeb_contact_hours',   'label' => 'Office Hours', 'type' => 'text',    'default_value' => 'Mon - Fri, 8:00 AM - 5:00 PM' ),
            array( 'key' => 'field_ct_whatsapp',  'name' => 'ebeb_contact_whatsapp_url', 'label' => 'WhatsApp URL', 'type' => 'url', 'default_value' => '' ),

            array( 'key' => 'field_ct_tab_extra', 'label' => 'Checklist & Quick Text', 'type' => 'tab' ),
            array( 'key' => 'field_ct_quick_t',   'name' => 'ebeb_contact_quick_title', 'label' => 'Quick Actions Title', 'type' => 'text',     'default_value' => 'Quick Actions' ),
            array( 'key' => 'field_ct_quick_txt', 'name' => 'ebeb_contact_quick_text',  'label' => 'Quick Actions Text',  'type' => 'textarea', 'default_value' => 'Need urgent support? Contact admissions directly for same-day response.' ),
            array( 'key' => 'field_ct_checklist', 'name' => 'ebeb_contact_checklist',   'label' => 'Admissions Checklist (one item per line)', 'type' => 'textarea', 'default_value' => "Completed application form\nValid identification\nPassport photograph\nProgram consultation with admissions" ),
        ),
    ) );
}
add_action( 'acf/init', 'ebeb_register_contact_acf_fields' );

/* =========================================================
 * ADMISSIONS PAGE — ACF FIELD GROUP
 * ========================================================= */
function ebeb_register_admissions_acf_fields() {
    if ( ! function_exists( 'acf_add_local_field_group' ) ) return;
    acf_add_local_field_group( array(
        'key'      => 'group_ebeb_admissions',
        'title'    => 'Admissions Page Content',
        'location' => array( array( array( 'param' => 'page_template', 'operator' => '==', 'value' => 'template-admissions.php' ) ) ),
        'position' => 'acf_after_title', 'style' => 'seamless',
        'hide_on_screen' => array( 'the_content', 'excerpt', 'custom_fields', 'discussion', 'comments', 'slug', 'author', 'format', 'page_attributes', 'featured_image', 'tags', 'send-trackbacks' ),
        'fields' => array(
            array( 'key' => 'field_adm_tab_hero',  'label' => 'Hero',           'type' => 'tab' ),
            array( 'key' => 'field_adm_eyebrow',   'name' => 'ebeb_adm_eyebrow', 'label' => 'Eyebrow',    'type' => 'text',     'default_value' => 'ADMISSIONS' ),
            array( 'key' => 'field_adm_title',     'name' => 'ebeb_adm_title',   'label' => 'Headline',   'type' => 'text',     'default_value' => 'Join the Next Professional Butchery Intake' ),
            array( 'key' => 'field_adm_intro',     'name' => 'ebeb_adm_intro',   'label' => 'Intro Text', 'type' => 'textarea', 'default_value' => 'Limited seats available. Complete your application and secure a practical training slot.' ),

            array( 'key' => 'field_adm_tab_process', 'label' => 'Process & Requirements', 'type' => 'tab' ),
            array( 'key' => 'field_adm_proc_t',    'name' => 'ebeb_adm_process_title', 'label' => 'Process Title', 'type' => 'text', 'default_value' => 'Admissions Process' ),
            array( 'key' => 'field_adm_steps',     'name' => 'ebeb_adm_steps',    'label' => 'Process Steps (one per line)', 'type' => 'textarea', 'default_value' => "Submit online application form.\nAdmissions consultation call.\nProgram suitability check.\nFee guidance and payment confirmation.\nEnrollment and intake onboarding." ),
            array( 'key' => 'field_adm_reqs',      'name' => 'ebeb_adm_requirements', 'label' => 'Requirements (one per line)', 'type' => 'textarea', 'default_value' => "Valid identification\nCompleted applicant details\nProgram selection preference" ),

            array( 'key' => 'field_adm_tab_tuition', 'label' => 'Tuition Table',  'type' => 'tab' ),
            array( 'key' => 'field_adm_tuit_t',    'name' => 'ebeb_adm_tuition_title', 'label' => 'Section Title', 'type' => 'text', 'default_value' => 'Tuition & Schedule' ),
            array( 'key' => 'field_adm_tr1n',      'name' => 'ebeb_adm_track1_name',     'label' => 'Track 1 Name',     'type' => 'text', 'default_value' => 'Foundation' ),
            array( 'key' => 'field_adm_tr1d',      'name' => 'ebeb_adm_track1_duration', 'label' => 'Track 1 Duration', 'type' => 'text', 'default_value' => '6 Weeks' ),
            array( 'key' => 'field_adm_tr1s',      'name' => 'ebeb_adm_track1_schedule', 'label' => 'Track 1 Schedule', 'type' => 'text', 'default_value' => 'Weekday' ),
            array( 'key' => 'field_adm_tr2n',      'name' => 'ebeb_adm_track2_name',     'label' => 'Track 2 Name',     'type' => 'text', 'default_value' => 'Retail & Display' ),
            array( 'key' => 'field_adm_tr2d',      'name' => 'ebeb_adm_track2_duration', 'label' => 'Track 2 Duration', 'type' => 'text', 'default_value' => '8 Weeks' ),
            array( 'key' => 'field_adm_tr2s',      'name' => 'ebeb_adm_track2_schedule', 'label' => 'Track 2 Schedule', 'type' => 'text', 'default_value' => 'Weekend' ),
            array( 'key' => 'field_adm_tr3n',      'name' => 'ebeb_adm_track3_name',     'label' => 'Track 3 Name',     'type' => 'text', 'default_value' => 'Industrial' ),
            array( 'key' => 'field_adm_tr3d',      'name' => 'ebeb_adm_track3_duration', 'label' => 'Track 3 Duration', 'type' => 'text', 'default_value' => '12 Weeks' ),
            array( 'key' => 'field_adm_tr3s',      'name' => 'ebeb_adm_track3_schedule', 'label' => 'Track 3 Schedule', 'type' => 'text', 'default_value' => 'Intensive' ),
            array( 'key' => 'field_adm_payment',   'name' => 'ebeb_adm_payment_info', 'label' => 'Payment Info', 'type' => 'textarea', 'default_value' => 'Payment methods: bank transfer, installment plan, sponsored employer payment.' ),
        ),
    ) );
}
add_action( 'acf/init', 'ebeb_register_admissions_acf_fields' );

/* =========================================================
 * TESTIMONIALS PAGE — ACF FIELD GROUP
 * ========================================================= */
function ebeb_register_tpage_acf_fields() {
    if ( ! function_exists( 'acf_add_local_field_group' ) ) return;
    acf_add_local_field_group( array(
        'key'      => 'group_ebeb_tpage',
        'title'    => 'Testimonials Page Content',
        'location' => array( array( array( 'param' => 'page_template', 'operator' => '==', 'value' => 'template-testimonials.php' ) ) ),
        'position' => 'acf_after_title', 'style' => 'seamless',
        'hide_on_screen' => array( 'the_content', 'excerpt', 'custom_fields', 'discussion', 'comments', 'slug', 'author', 'format', 'page_attributes', 'featured_image', 'tags', 'send-trackbacks' ),
        'fields' => array(
            array( 'key' => 'field_tp_tab_hero',  'label' => 'Hero',            'type' => 'tab' ),
            array( 'key' => 'field_tp_eyebrow',   'name' => 'ebeb_tpage_eyebrow', 'label' => 'Eyebrow',    'type' => 'text',     'default_value' => 'TESTIMONIALS' ),
            array( 'key' => 'field_tp_title',     'name' => 'ebeb_tpage_title',   'label' => 'Headline',   'type' => 'text',     'default_value' => 'Graduate Success Stories & Employer Trust' ),
            array( 'key' => 'field_tp_intro',     'name' => 'ebeb_tpage_intro',   'label' => 'Intro Text', 'type' => 'textarea', 'default_value' => 'Real outcomes from students who transitioned into confident professional roles in the meat industry.' ),

            array( 'key' => 'field_tp_tab_stats', 'label' => 'Stats Strip',     'type' => 'tab' ),
            array( 'key' => 'field_tp_s1v', 'name' => 'ebeb_tpage_stat1_value', 'label' => 'Stat 1 Value', 'type' => 'text', 'default_value' => '91%' ),
            array( 'key' => 'field_tp_s1l', 'name' => 'ebeb_tpage_stat1_label', 'label' => 'Stat 1 Label', 'type' => 'text', 'default_value' => 'Employment Rate' ),
            array( 'key' => 'field_tp_s2v', 'name' => 'ebeb_tpage_stat2_value', 'label' => 'Stat 2 Value', 'type' => 'text', 'default_value' => '1200+' ),
            array( 'key' => 'field_tp_s2l', 'name' => 'ebeb_tpage_stat2_label', 'label' => 'Stat 2 Label', 'type' => 'text', 'default_value' => 'Graduates' ),
            array( 'key' => 'field_tp_s3v', 'name' => 'ebeb_tpage_stat3_value', 'label' => 'Stat 3 Value', 'type' => 'text', 'default_value' => '65+' ),
            array( 'key' => 'field_tp_s3l', 'name' => 'ebeb_tpage_stat3_label', 'label' => 'Stat 3 Label', 'type' => 'text', 'default_value' => 'Employer Partners' ),
            array( 'key' => 'field_tp_s4v', 'name' => 'ebeb_tpage_stat4_value', 'label' => 'Stat 4 Value', 'type' => 'text', 'default_value' => '4.9/5' ),
            array( 'key' => 'field_tp_s4l', 'name' => 'ebeb_tpage_stat4_label', 'label' => 'Stat 4 Label', 'type' => 'text', 'default_value' => 'Graduate Satisfaction' ),

            array( 'key' => 'field_tp_tab_emp',   'label' => 'Employer Feedback', 'type' => 'tab' ),
            array( 'key' => 'field_tp_emp_t',  'name' => 'ebeb_tpage_emp_title',   'label' => 'Section Title',    'type' => 'text',     'default_value' => 'Employer Feedback' ),
            array( 'key' => 'field_tp_emp1',   'name' => 'ebeb_tpage_emp_quote1',  'label' => 'Employer Quote 1', 'type' => 'textarea', 'default_value' => '"EBEB graduates join our teams with strong safety awareness and practical confidence from day one." — Operations Manager, FreshLine Foods' ),
            array( 'key' => 'field_tp_emp2',   'name' => 'ebeb_tpage_emp_quote2',  'label' => 'Employer Quote 2', 'type' => 'textarea', 'default_value' => '"Their retail butchery graduates are polished, disciplined, and customer-ready." — Regional Supervisor, PrimeMart' ),
        ),
    ) );
}
add_action( 'acf/init', 'ebeb_register_tpage_acf_fields' );

/* =========================================================
 * GALLERY PAGE — ACF FIELD GROUP (hero only; items via CPT)
 * ========================================================= */
function ebeb_register_gallery_page_acf_fields() {
    if ( ! function_exists( 'acf_add_local_field_group' ) ) return;
    acf_add_local_field_group( array(
        'key'      => 'group_ebeb_gallery_page',
        'title'    => 'Gallery Page Content',
        'location' => array( array( array( 'param' => 'page_template', 'operator' => '==', 'value' => 'template-gallery.php' ) ) ),
        'position' => 'acf_after_title', 'style' => 'seamless',
        'hide_on_screen' => array( 'the_content', 'excerpt', 'custom_fields', 'discussion', 'comments', 'slug', 'author', 'format', 'page_attributes', 'featured_image', 'tags', 'send-trackbacks' ),
        'fields' => array(
            array( 'key' => 'field_gal_eyebrow', 'name' => 'ebeb_gal_eyebrow', 'label' => 'Eyebrow',    'type' => 'text',     'default_value' => 'GALLERY' ),
            array( 'key' => 'field_gal_title',   'name' => 'ebeb_gal_title',   'label' => 'Headline',   'type' => 'text',     'default_value' => 'Cinematic Training Gallery' ),
            array( 'key' => 'field_gal_intro',   'name' => 'ebeb_gal_intro',   'label' => 'Intro Text', 'type' => 'textarea', 'default_value' => 'Explore workshops, knife skills practice, practical sessions, cold room operations, and graduation highlights.' ),
            array( 'key' => 'field_gal_note', 'label' => 'Gallery items are managed via WP Admin → Gallery Items', 'type' => 'message', 'message' => 'Add or reorder gallery images in <strong>WP Admin → Gallery Items</strong>. Each post uses the Title (caption) and Featured Image (photo). Use Menu Order to control display order.' ),
        ),
    ) );
}
add_action( 'acf/init', 'ebeb_register_gallery_page_acf_fields' );

function ebeb_register_courses_acf_fields() {
    if ( ! function_exists( 'acf_add_local_field_group' ) ) return;
    acf_add_local_field_group( array(
        'key'      => 'group_ebeb_courses',
        'title'    => 'Programs Page Content',
        'location' => array( array( array( 'param' => 'page_template', 'operator' => '==', 'value' => 'template-courses.php' ) ) ),
        'position' => 'acf_after_title', 'style' => 'seamless',
        'hide_on_screen' => array( 'the_content', 'excerpt', 'custom_fields', 'discussion', 'comments', 'slug', 'author', 'format', 'page_attributes', 'featured_image', 'tags', 'send-trackbacks' ),
        'fields' => array(
            array( 'key' => 'field_crs_eyebrow', 'name' => 'ebeb_courses_eyebrow', 'label' => 'Eyebrow',    'type' => 'text',     'default_value' => 'PROGRAMS' ),
            array( 'key' => 'field_crs_title',   'name' => 'ebeb_courses_title',   'label' => 'Headline',   'type' => 'text',     'default_value' => 'Premium Butcher Training Programs' ),
            array( 'key' => 'field_crs_intro',   'name' => 'ebeb_courses_intro',   'label' => 'Intro Text', 'type' => 'textarea', 'default_value' => 'Career-focused practical programs designed for beginners, upskillers, and industry professionals.' ),
            array( 'key' => 'field_crs_note', 'label' => 'Program cards are managed via WP Admin → Programs', 'type' => 'message', 'message' => 'Add, edit, or reorder programs in <strong>WP Admin → Programs</strong>. Each program uses Title, Excerpt (overview), Featured Image, and the Program Details meta box (Level, Duration, Hours, Certification).' ),
        ),
    ) );
}
add_action( 'acf/init', 'ebeb_register_courses_acf_fields' );

function ebeb_register_program_detail_acf_fields() {
    if ( ! function_exists( 'acf_add_local_field_group' ) ) return;
    acf_add_local_field_group( array(
        'key'      => 'group_ebeb_program_detail',
        'title'    => 'Program Detail Page Content',
        'location' => array( array( array( 'param' => 'page_template', 'operator' => '==', 'value' => 'template-program-details.php' ) ) ),
        'position' => 'acf_after_title', 'style' => 'seamless',
        'hide_on_screen' => array( 'the_content', 'excerpt', 'custom_fields', 'discussion', 'comments', 'slug', 'author', 'format', 'page_attributes', 'featured_image', 'tags', 'send-trackbacks' ),
        'fields' => array(
            // Hero
            array( 'key' => 'field_pd_eyebrow', 'name' => 'ebeb_pd_eyebrow', 'label' => 'Eyebrow',    'type' => 'text',     'default_value' => 'PROGRAM DETAILS' ),
            array( 'key' => 'field_pd_title',   'name' => 'ebeb_pd_title',   'label' => 'Headline',   'type' => 'text',     'default_value' => 'Foundation Butchery Skills' ),
            array( 'key' => 'field_pd_intro',   'name' => 'ebeb_pd_intro',   'label' => 'Intro Text', 'type' => 'textarea', 'default_value' => 'Comprehensive practical pathway for mastering foundational butcher competencies and workplace readiness.' ),
            // Curriculum
            array( 'key' => 'field_pd_curr_desc',  'name' => 'ebeb_pd_curriculum_desc', 'label' => 'Curriculum Description', 'type' => 'textarea', 'default_value' => 'This program blends practical workshops, live demonstrations, and supervised workstation tasks.' ),
            array( 'key' => 'field_pd_mod1_t', 'name' => 'ebeb_pd_mod1_title', 'label' => 'Module 1 Title', 'type' => 'text',     'default_value' => 'Module 1: Knife Fundamentals & Safety' ),
            array( 'key' => 'field_pd_mod1_d', 'name' => 'ebeb_pd_mod1_desc', 'label' => 'Module 1 Desc',  'type' => 'textarea', 'default_value' => 'Grip, control, sharpening basics, safe movement, and cutting discipline.' ),
            array( 'key' => 'field_pd_mod2_t', 'name' => 'ebeb_pd_mod2_title', 'label' => 'Module 2 Title', 'type' => 'text',     'default_value' => 'Module 2: Cuts Identification & Trimming' ),
            array( 'key' => 'field_pd_mod2_d', 'name' => 'ebeb_pd_mod2_desc', 'label' => 'Module 2 Desc',  'type' => 'textarea', 'default_value' => 'Meat anatomy basics, precision trimming, and wastage minimization techniques.' ),
            array( 'key' => 'field_pd_mod3_t', 'name' => 'ebeb_pd_mod3_title', 'label' => 'Module 3 Title', 'type' => 'text',     'default_value' => 'Module 3: Hygiene & Food Safety' ),
            array( 'key' => 'field_pd_mod3_d', 'name' => 'ebeb_pd_mod3_desc', 'label' => 'Module 3 Desc',  'type' => 'textarea', 'default_value' => 'Sanitation systems, contamination prevention, and practical compliance standards.' ),
            array( 'key' => 'field_pd_mod4_t', 'name' => 'ebeb_pd_mod4_title', 'label' => 'Module 4 Title', 'type' => 'text',     'default_value' => 'Module 4: Retail Prep & Presentation' ),
            array( 'key' => 'field_pd_mod4_d', 'name' => 'ebeb_pd_mod4_desc', 'label' => 'Module 4 Desc',  'type' => 'textarea', 'default_value' => 'Portioning consistency, product presentation, and customer-facing readiness.' ),
            // Program facts
            array( 'key' => 'field_pd_duration',    'name' => 'ebeb_pd_duration',    'label' => 'Duration',          'type' => 'text', 'default_value' => '6 Weeks' ),
            array( 'key' => 'field_pd_level',       'name' => 'ebeb_pd_level',       'label' => 'Skill Level',       'type' => 'text', 'default_value' => 'Beginner' ),
            array( 'key' => 'field_pd_hours',       'name' => 'ebeb_pd_hours',       'label' => 'Practical Hours',   'type' => 'text', 'default_value' => '95 Hours' ),
            array( 'key' => 'field_pd_cert',        'name' => 'ebeb_pd_cert',        'label' => 'Certification',     'type' => 'text', 'default_value' => 'Included' ),
            array( 'key' => 'field_pd_schedule',    'name' => 'ebeb_pd_schedule',    'label' => 'Schedule',          'type' => 'text', 'default_value' => 'Weekday & Weekend Batches' ),
            // Instructor
            array( 'key' => 'field_pd_inst_name', 'name' => 'ebeb_pd_instructor_name', 'label' => 'Instructor Name', 'type' => 'text',     'default_value' => 'Senior Butchery Specialist (15+ years)' ),
            array( 'key' => 'field_pd_inst_desc', 'name' => 'ebeb_pd_instructor_desc', 'label' => 'Instructor Bio',  'type' => 'textarea', 'default_value' => 'Expert in practical foundational systems, safety compliance, and retail readiness.' ),
            // Equipment (one per line)
            array( 'key' => 'field_pd_equipment', 'name' => 'ebeb_pd_equipment', 'label' => 'Equipment (one per line)', 'type' => 'textarea', 'default_value' => "Professional boning and breaking knives\nSharpening systems and maintenance tools\nCold room handling stations\nRetail prep counters and display equipment" ),
            // CTA
            array( 'key' => 'field_pd_cta_title',    'name' => 'ebeb_pd_cta_title',    'label' => 'CTA Headline',  'type' => 'text',     'default_value' => 'Ready to Build Job-Ready Butchery Skills?' ),
            array( 'key' => 'field_pd_cta_subtitle', 'name' => 'ebeb_pd_cta_subtitle', 'label' => 'CTA Subtext',   'type' => 'textarea', 'default_value' => 'Reserve your seat now and begin practical training with certification outcomes.' ),
        ),
    ) );
}
add_action( 'acf/init', 'ebeb_register_program_detail_acf_fields' );

/* =========================================================
 * GALLERY ITEMS — seed defaults once
 * ========================================================= */
function ebeb_seed_gallery_defaults() {
    $flag = 'ebeb_gallery_seeded_v1';
    if ( get_option( $flag ) ) return;
    $items = array(
        array( 'title' => 'Workshops',         'order' => 1 ),
        array( 'title' => 'Knife Skills',       'order' => 2 ),
        array( 'title' => 'Practical Training', 'order' => 3 ),
        array( 'title' => 'Cold Room',          'order' => 4 ),
        array( 'title' => 'Facilities',         'order' => 5 ),
        array( 'title' => 'Graduation',         'order' => 6 ),
    );
    foreach ( $items as $item ) {
        $existing = get_posts( array( 'post_type' => 'ebeb_gallery_item', 'title' => $item['title'], 'post_status' => 'any', 'numberposts' => 1 ) );
        if ( ! empty( $existing ) ) continue;
        wp_insert_post( array(
            'post_type'   => 'ebeb_gallery_item',
            'post_title'  => $item['title'],
            'post_status' => 'publish',
            'menu_order'  => $item['order'],
        ) );
    }
    update_option( $flag, '1' );
}
add_action( 'admin_init', 'ebeb_seed_gallery_defaults' );

// ============================================================
// MIXED CONTENT FIX — tunnel / reverse-proxy support
// When served over HTTPS (Cloudflare tunnel, etc.) replace any
// leftover http://localhost:* URLs with the current site URL.
// ============================================================

add_action( 'template_redirect', function () {
    if ( ! is_ssl() && empty( $_SERVER['HTTP_X_FORWARDED_PROTO'] ) ) {
        return; // only activate when behind HTTPS proxy
    }
    ob_start( 'ebeb_fix_mixed_content' );
} );

function ebeb_fix_mixed_content( $buffer ) {
    $site_url = home_url();
    // Replace http://localhost variants stored in DB with current site URL.
    $patterns = array(
        '#http://localhost:\d+#',
        '#http://localhost#',
        '#http://127\.0\.0\.1:\d+#',
        '#http://127\.0\.0\.1#',
    );
    foreach ( $patterns as $pattern ) {
        $buffer = preg_replace( $pattern, $site_url, $buffer );
    }
    // Force site's own http:// URLs to https:// when behind HTTPS proxy.
    $http_home = str_replace( 'https://', 'http://', $site_url );
    if ( $http_home !== $site_url ) {
        $buffer = str_replace( $http_home, $site_url, $buffer );
    }
    return $buffer;
}

// ============================================================
// SECURITY HARDENING
// ============================================================

// 1. HTTP security headers on every page load.
add_action( 'send_headers', function () {
    if ( headers_sent() ) {
        return;
    }
    header( 'X-Content-Type-Options: nosniff' );
    header( 'X-Frame-Options: SAMEORIGIN' );
    header( 'X-XSS-Protection: 1; mode=block' );
    header( 'Referrer-Policy: strict-origin-when-cross-origin' );
    header( 'Permissions-Policy: camera=(), microphone=(), geolocation=()' );
    // Strict-Transport-Security only over HTTPS.
    if ( is_ssl() ) {
        header( 'Strict-Transport-Security: max-age=31536000; includeSubDomains' );
    }
} );

// 2. Remove WordPress version from all output (HTML, RSS, scripts, styles).
remove_action( 'wp_head', 'wp_generator' );
add_filter( 'the_generator', '__return_empty_string' );
add_filter( 'style_loader_src',  'ebeb_strip_ver_query', 10, 2 );
add_filter( 'script_loader_src', 'ebeb_strip_ver_query', 10, 2 );
function ebeb_strip_ver_query( $src ) {
    if ( strpos( $src, 'ver=' . get_bloginfo( 'version' ) ) !== false ) {
        $src = remove_query_arg( 'ver', $src );
    }
    return $src;
}

// 3. Remove unnecessary head tags that expose server info.
remove_action( 'wp_head', 'wlwmanifest_link' );
remove_action( 'wp_head', 'rsd_link' );
remove_action( 'wp_head', 'wp_shortlink_wp_head' );
remove_action( 'wp_head', 'adjacent_posts_rel_link_wp_head', 10 );
remove_action( 'wp_head', 'feed_links_extra', 3 );
remove_action( 'wp_head', 'wp_resource_hints', 2 );

// 4. Disable XML-RPC (not used; common attack vector).
add_filter( 'xmlrpc_enabled', '__return_false' );
add_filter( 'wp_headers', function ( $headers ) {
    unset( $headers['X-Pingback'] );
    return $headers;
} );

// 5. Obscure login error messages (don't reveal valid usernames).
add_filter( 'login_errors', function () {
    return 'Invalid credentials. Please try again.';
} );

// 6. Block user enumeration via /?author=N redirects.
add_action( 'template_redirect', function () {
    if ( ! is_admin() && isset( $_GET['author'] ) ) {
        wp_safe_redirect( home_url( '/' ), 301 );
        exit;
    }
} );

// 7. Restrict REST API user endpoint to authenticated requests only.
add_filter( 'rest_endpoints', function ( $endpoints ) {
    if ( ! is_user_logged_in() ) {
        if ( isset( $endpoints['/wp/v2/users'] ) ) {
            unset( $endpoints['/wp/v2/users'] );
        }
        if ( isset( $endpoints['/wp/v2/users/(?P<id>[\d]+)'] ) ) {
            unset( $endpoints['/wp/v2/users/(?P<id>[\d]+)'] );
        }
    }
    return $endpoints;
} );

// 8. Disable the theme/plugin file editor in wp-admin.
if ( ! defined( 'DISALLOW_FILE_EDIT' ) ) {
    define( 'DISALLOW_FILE_EDIT', true );
}

// 9. Sanitize all ACF/meta output — strip tags on save for text fields.
add_filter( 'acf/update_value/type=text', function ( $value ) {
    return sanitize_text_field( $value );
} );
add_filter( 'acf/update_value/type=textarea', function ( $value ) {
    return sanitize_textarea_field( $value );
} );
add_filter( 'acf/update_value/type=url', function ( $value ) {
    return esc_url_raw( $value );
} );

// 10. Extend nonce lifetime to 4 hours (default is 24h — tighter is safer).
add_filter( 'nonce_life', function () {
    return 4 * HOUR_IN_SECONDS;
} );

// 11. Login brute-force protection — lock IP after 5 failed attempts for 30 minutes.
add_action( 'wp_login_failed', function ( $username ) {
    $ip  = sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ?? '' ) );
    $key = 'ebeb_loginfail_' . md5( $ip );
    $n   = (int) get_transient( $key );
    set_transient( $key, $n + 1, 30 * MINUTE_IN_SECONDS );
} );

add_filter( 'authenticate', function ( $user, $username, $password ) {
    $ip  = sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ?? '' ) );
    $key = 'ebeb_loginfail_' . md5( $ip );
    if ( (int) get_transient( $key ) >= 5 ) {
        return new WP_Error(
            'too_many_attempts',
            'Too many failed login attempts. Try again in 30 minutes.'
        );
    }
    return $user;
}, 1, 3 );

// Clear lockout on successful login.
add_action( 'wp_login', function ( $user_login, $user ) {
    $ip  = sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ?? '' ) );
    delete_transient( 'ebeb_loginfail_' . md5( $ip ) );
}, 10, 2 );

// 12. Admin session expires after 2 hours; remembered sessions after 14 days.
add_filter( 'auth_cookie_expiration', function ( $expiration, $user_id, $remember ) {
    return $remember ? 14 * DAY_IN_SECONDS : 2 * HOUR_IN_SECONDS;
}, 10, 3 );

// 13. Suppress PHP error output on the frontend (never leak stack traces to visitors).
if ( ! defined( 'WP_DEBUG' ) || ! WP_DEBUG ) {
    error_reporting( 0 );
    @ini_set( 'display_errors', '0' );
}

// 14. Disable pingbacks and trackbacks site-wide.
add_filter( 'pre_option_default_ping_status',    '__return_zero' );
add_filter( 'pre_option_default_pingback_flag',  '__return_zero' );
add_filter( 'xmlrpc_methods', function ( $methods ) {
    unset( $methods['pingback.ping'], $methods['pingback.extensions.getPingbacks'] );
    return $methods;
} );

// 15. Block comment submissions with no HTTP Referer (nearly always spam bots).
add_action( 'init', function () {
    if (
        ! empty( $_POST ) &&
        isset( $_POST['comment_post_ID'] ) &&
        empty( $_SERVER['HTTP_REFERER'] )
    ) {
        wp_die( 'Spam comment blocked.', 'Forbidden', array( 'response' => 403 ) );
    }
} );

// ── ADMISSIONS FORM AJAX HANDLER ──────────────────────────────────────────────

add_action( 'wp_ajax_nopriv_ebeb_application', 'ebeb_handle_application' );
add_action( 'wp_ajax_ebeb_application',        'ebeb_handle_application' );

function ebeb_handle_application() {
    // Nonce verification.
    if ( ! check_ajax_referer( 'ebeb_application_nonce', 'nonce', false ) ) {
        wp_send_json_error( 'Security check failed. Please refresh the page and try again.' );
    }

    // Honeypot — bots fill in hidden fields, humans don't.
    if ( ! empty( $_POST['website'] ) ) {
        wp_send_json_success( 'Your application has been received.' ); // silent discard
        return;
    }

    // Per-IP rate limiting — check before processing, lock only after validation passes.
    $ip      = sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ?? '' ) );
    $ratekey = 'ebeb_app_rate_' . md5( $ip );
    if ( get_transient( $ratekey ) ) {
        wp_send_json_error( 'You recently submitted an application. Please wait a few minutes before trying again.' );
    }

    // Sanitize all inputs.
    $name    = sanitize_text_field( wp_unslash( $_POST['full_name']   ?? '' ) );
    $phone   = sanitize_text_field( wp_unslash( $_POST['phone']       ?? '' ) );
    $email   = sanitize_email(      wp_unslash( $_POST['email']       ?? '' ) );
    $program = sanitize_text_field( wp_unslash( $_POST['program']     ?? '' ) );
    $exp     = sanitize_text_field( wp_unslash( $_POST['experience']  ?? '' ) );
    $message = sanitize_textarea_field( wp_unslash( $_POST['message'] ?? '' ) );

    // Required field validation — return errors before locking the IP.
    if ( empty( $name ) ) {
        wp_send_json_error( 'Full name is required.' );
    }
    if ( empty( $email ) || ! is_email( $email ) ) {
        wp_send_json_error( 'A valid email address is required.' );
    }

    // Validation passed — now lock this IP for 10 minutes to prevent duplicate submissions.
    set_transient( $ratekey, 1, 10 * MINUTE_IN_SECONDS );

    // Store submission as a custom post for admin review.
    wp_insert_post( array(
        'post_type'    => 'ebeb_application',
        'post_title'   => sanitize_text_field( $name . ' — ' . current_time( 'Y-m-d H:i' ) ),
        'post_status'  => 'private',
        'post_content' => $message,
        'meta_input'   => array(
            '_app_email'   => $email,
            '_app_phone'   => $phone,
            '_app_program' => $program,
            '_app_exp'     => $exp,
            '_app_ip'      => $ip,
        ),
    ) );

    // Email notification to site admin.
    $admin_email = get_option( 'admin_email' );
    $subject     = '[EBEB] New Application: ' . $name;
    $body        = "New admissions application received.\n\n"
                 . "Name:       $name\n"
                 . "Email:      $email\n"
                 . "Phone:      $phone\n"
                 . "Program:    $program\n"
                 . "Experience: $exp\n\n"
                 . "Message:\n$message\n\n"
                 . "IP: $ip\n"
                 . "Time: " . current_time( 'Y-m-d H:i:s' );
    wp_mail( $admin_email, $subject, $body );

    wp_send_json_success( 'Your application has been submitted. We will contact you shortly.' );
}

// Register the ebeb_application CPT (private, admin-only).
add_action( 'init', function () {
    register_post_type( 'ebeb_application', array(
        'label'               => 'Applications',
        'public'              => false,
        'show_ui'             => true,
        'show_in_menu'        => true,
        'capability_type'     => 'post',
        'supports'            => array( 'title', 'editor', 'custom-fields' ),
        'menu_icon'           => 'dashicons-clipboard',
    ) );
} );
