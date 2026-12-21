<?php
/**
 * A Love 4 Paws Child Theme — functions.php
 *
 * 1. Enqueue styles, fonts, scripts
 * 2. Theme setup — menus, image sizes, editor styles
 * 3. ACF field groups — breed page + editorial page (full)
 * 4. Helper functions — header, footer, breadcrumb, CTA, icons
 * 5. GeneratePress cleanup on custom templates
 * 6. Yoast breadcrumb config
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/* ============================================================
   1. ENQUEUE STYLES, FONTS & SCRIPTS
   ============================================================ */
add_action( 'wp_enqueue_scripts', 'l4p_enqueue_assets' );

function l4p_enqueue_assets() {

    wp_enqueue_style(
        'generatepress-style',
        get_template_directory_uri() . '/style.css',
        array(),
        wp_get_theme( 'generatepress' )->get( 'Version' )
    );

    wp_enqueue_style(
        'l4p-child-style',
        get_stylesheet_uri(),
        array( 'generatepress-style' ),
        wp_get_theme()->get( 'Version' )
    );

    wp_enqueue_style(
        'l4p-fonts',
        'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;1,300;1,400&family=DM+Sans:wght@300;400;500&display=swap',
        array(),
        null
    );

    wp_enqueue_script(
        'l4p-interactions',
        get_stylesheet_directory_uri() . '/js/interactions.js',
        array(),
        '1.0.2',
        array( 'strategy' => 'defer', 'in_footer' => true )
    );
}

add_action( 'wp_head', 'l4p_preconnect_fonts', 1 );

function l4p_preconnect_fonts() {
    echo '<link rel="preconnect" href="https://fonts.googleapis.com">' . "\n";
    echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n";
}

/* ============================================================
   2. THEME SETUP
   ============================================================ */
add_action( 'after_setup_theme', 'l4p_theme_setup' );

function l4p_theme_setup() {

    register_nav_menus( array(
        'l4p-primary' => __( 'Primary Navigation', 'alove4paws-child' ),
    ) );

    add_image_size( 'l4p-hero',      1200, 900,  true );
    add_image_size( 'l4p-portrait',   600, 800,  true );
    add_image_size( 'l4p-landscape',  800, 600,  true );
    add_image_size( 'l4p-square',     600, 600,  true );
    add_image_size( 'l4p-card',       600, 400,  true );
    
    add_theme_support( 'body-open' );
    add_theme_support( 'editor-styles' );
    add_editor_style( get_stylesheet_directory_uri() . '/style.css' );
}


/* ============================================================
   CUSTOMIZER — Social media URLs
   ============================================================ */
add_action( 'customize_register', 'l4p_social_customizer' );

function l4p_social_customizer( $wp_customize ) {

    $wp_customize->add_section( 'l4p_social', array(
        'title'    => __( 'Social Media Links', 'alove4paws-child' ),
        'priority' => 120,
    ) );

    $platforms = array(
        'facebook'  => 'Facebook URL',
        'instagram' => 'Instagram URL',
        'tiktok'    => 'TikTok URL',
        'youtube'   => 'YouTube URL',
        'pinterest'  => 'Pinterest URL',
    );

    foreach ( $platforms as $key => $label ) {
        $wp_customize->add_setting( "l4p_social_{$key}", array(
            'default'           => '',
            'sanitize_callback' => 'esc_url_raw',
        ) );
        $wp_customize->add_control( "l4p_social_{$key}", array(
            'label'   => __( $label, 'alove4paws-child' ),
            'section' => 'l4p_social',
            'type'    => 'url',
        ) );
    }
}


/* ============================================================
   3. ACF FIELD GROUPS
   ============================================================ */
add_action( 'acf/init', 'l4p_register_acf_fields' );

function l4p_register_acf_fields() {

    if ( ! function_exists( 'acf_add_local_field_group' ) ) return;

    /* ----------------------------------------------------------
       BREED PAGE FIELDS
    ---------------------------------------------------------- */
    acf_add_local_field_group( array(
        'key'    => 'group_l4p_breed',
        'title'  => 'Breed Page Settings',
        'fields' => array(

            /* ---- HERO ---- */
            array( 'key' => 'field_l4p_tab_hero', 'label' => 'Hero', 'name' => '', 'type' => 'tab' ),
            array( 'key' => 'field_l4p_breed_eyebrow',     'label' => 'Eyebrow Text',              'name' => 'l4p_breed_eyebrow',     'type' => 'text',     'default_value' => 'A Love 4 Paws' ),
            array( 'key' => 'field_l4p_breed_hero_line1',  'label' => 'Heading — Line 1',          'name' => 'l4p_breed_hero_line1',  'type' => 'text',     'placeholder' => 'Exotic Shorthair', 'instructions' => 'E.g. "Exotic Shorthair" or "Himalayan Kittens"' ),
            array( 'key' => 'field_l4p_breed_hero_line2',  'label' => 'Heading — Line 2 (italic gold)', 'name' => 'l4p_breed_hero_line2', 'type' => 'text', 'default_value' => 'for Sale' ),
            array( 'key' => 'field_l4p_breed_hero_intro',  'label' => 'Intro Text',                'name' => 'l4p_breed_hero_intro',  'type' => 'textarea', 'rows' => 3, 'instructions' => 'Keep under 30 words.' ),
            array( 'key' => 'field_l4p_breed_hero_image',  'label' => 'Hero Image',                'name' => 'l4p_breed_hero_image',  'type' => 'image',    'return_format' => 'array', 'preview_size' => 'l4p-hero', 'instructions' => 'Recommended 1200x900px (4:3). Most important image on the page.' ),
            array( 'key' => 'field_l4p_breed_hero_cta',    'label' => 'CTA Button URL',            'name' => 'l4p_breed_hero_cta_url','type' => 'url',      'default_value' => home_url( '/shop/' ) ),
            array( 'key' => 'field_l4p_breed_hero_trust',  'label' => 'Trust Line',                'name' => 'l4p_breed_hero_trust',  'type' => 'text',     'default_value' => 'PKD tested · Vet-checked · Ships nationwide', 'instructions' => 'Use · as separator.' ),

            /* ---- STATS BAR ---- */
            array( 'key' => 'field_l4p_tab_stats', 'label' => 'Stats Bar', 'name' => '', 'type' => 'tab' ),
            array( 'key' => 'field_l4p_stat1_label', 'label' => 'Stat 1 Label', 'name' => 'l4p_stat1_label', 'type' => 'text', 'default_value' => 'Coat' ),
            array( 'key' => 'field_l4p_stat1_value', 'label' => 'Stat 1 Value', 'name' => 'l4p_stat1_value', 'type' => 'text', 'default_value' => 'Short & Plush' ),
            array( 'key' => 'field_l4p_stat2_label', 'label' => 'Stat 2 Label', 'name' => 'l4p_stat2_label', 'type' => 'text', 'default_value' => 'Grooming' ),
            array( 'key' => 'field_l4p_stat2_value', 'label' => 'Stat 2 Value', 'name' => 'l4p_stat2_value', 'type' => 'text', 'default_value' => 'Once a Week' ),
            array( 'key' => 'field_l4p_stat3_label', 'label' => 'Stat 3 Label', 'name' => 'l4p_stat3_label', 'type' => 'text', 'default_value' => 'Temperament' ),
            array( 'key' => 'field_l4p_stat3_value', 'label' => 'Stat 3 Value', 'name' => 'l4p_stat3_value', 'type' => 'text', 'default_value' => 'Calm · Gentle' ),
            array( 'key' => 'field_l4p_stat4_label', 'label' => 'Stat 4 Label', 'name' => 'l4p_stat4_label', 'type' => 'text', 'default_value' => 'Ships' ),
            array( 'key' => 'field_l4p_stat4_value', 'label' => 'Stat 4 Value', 'name' => 'l4p_stat4_value', 'type' => 'text', 'default_value' => 'US Nationwide' ),

            /* ---- BREED INTRO ---- */
            array( 'key' => 'field_l4p_tab_intro', 'label' => 'Breed Introduction', 'name' => '', 'type' => 'tab' ),
            array( 'key' => 'field_l4p_intro_eyebrow', 'label' => 'Section Eyebrow', 'name' => 'l4p_intro_eyebrow', 'type' => 'text', 'default_value' => 'The Breed' ),
            array( 'key' => 'field_l4p_intro_heading', 'label' => 'Section Heading', 'name' => 'l4p_intro_heading', 'type' => 'text' ),
            array( 'key' => 'field_l4p_intro_content', 'label' => 'Breed Description', 'name' => 'l4p_intro_content', 'type' => 'wysiwyg', 'toolbar' => 'basic', 'media_upload' => 0, 'instructions' => 'Main breed description. Use the toolbar for bold, italics, and links.' ),
            array( 'key' => 'field_l4p_intro_pull_quote', 'label' => 'Pull Quote', 'name' => 'l4p_intro_pull_quote', 'type' => 'text', 'instructions' => 'Optional standout sentence shown in italic gold. Under 25 words. Leave blank to hide.' ),
            array( 'key' => 'field_l4p_intro_image', 'label' => 'Section Image', 'name' => 'l4p_intro_image', 'type' => 'image', 'return_format' => 'array', 'preview_size' => 'l4p-portrait', 'instructions' => 'Shown beside the description. Recommended 600x800px (portrait).' ),

            /* ---- TRAITS ---- */
            array( 'key' => 'field_l4p_tab_traits', 'label' => 'Personality Traits', 'name' => '', 'type' => 'tab' ),
            array( 'key' => 'field_l4p_traits_eyebrow', 'label' => 'Section Eyebrow', 'name' => 'l4p_traits_eyebrow', 'type' => 'text', 'default_value' => 'Temperament' ),
            array( 'key' => 'field_l4p_traits_heading', 'label' => 'Section Heading', 'name' => 'l4p_traits_heading', 'type' => 'text', 'placeholder' => 'What Living With an Exotic Shorthair Feels Like' ),
            array( 'key' => 'field_l4p_trait1_title', 'label' => 'Trait 1 — Title', 'name' => 'l4p_trait1_title', 'type' => 'text', 'instructions' => 'Leave blank to hide this trait card.' ),
            array( 'key' => 'field_l4p_trait1_text',  'label' => 'Trait 1 — Description', 'name' => 'l4p_trait1_text', 'type' => 'textarea', 'rows' => 2 ),
            array( 'key' => 'field_l4p_trait2_title', 'label' => 'Trait 2 — Title', 'name' => 'l4p_trait2_title', 'type' => 'text' ),
            array( 'key' => 'field_l4p_trait2_text',  'label' => 'Trait 2 — Description', 'name' => 'l4p_trait2_text', 'type' => 'textarea', 'rows' => 2 ),
            array( 'key' => 'field_l4p_trait3_title', 'label' => 'Trait 3 — Title', 'name' => 'l4p_trait3_title', 'type' => 'text' ),
            array( 'key' => 'field_l4p_trait3_text',  'label' => 'Trait 3 — Description', 'name' => 'l4p_trait3_text', 'type' => 'textarea', 'rows' => 2 ),
            array( 'key' => 'field_l4p_trait4_title', 'label' => 'Trait 4 — Title', 'name' => 'l4p_trait4_title', 'type' => 'text' ),
            array( 'key' => 'field_l4p_trait4_text',  'label' => 'Trait 4 — Description', 'name' => 'l4p_trait4_text', 'type' => 'textarea', 'rows' => 2 ),
            array( 'key' => 'field_l4p_trait5_title', 'label' => 'Trait 5 — Title', 'name' => 'l4p_trait5_title', 'type' => 'text' ),
            array( 'key' => 'field_l4p_trait5_text',  'label' => 'Trait 5 — Description', 'name' => 'l4p_trait5_text', 'type' => 'textarea', 'rows' => 2 ),
            array( 'key' => 'field_l4p_trait6_title', 'label' => 'Trait 6 — Title', 'name' => 'l4p_trait6_title', 'type' => 'text' ),
            array( 'key' => 'field_l4p_trait6_text',  'label' => 'Trait 6 — Description', 'name' => 'l4p_trait6_text', 'type' => 'textarea', 'rows' => 2 ),

            /* ---- COMPARISON TABLE ---- */
            array( 'key' => 'field_l4p_tab_compare', 'label' => 'Comparison Table', 'name' => '', 'type' => 'tab' ),
            array(
                'key'           => 'field_l4p_compare_active',
                'label'         => 'Which breed is this page about?',
                'name'          => 'l4p_compare_active',
                'type'          => 'select',
                'instructions'  => 'This column will be highlighted in gold in the comparison table.',
                'choices'       => array( 'exotic' => 'Exotic Shorthair', 'himalayan' => 'Himalayan', 'persian' => 'Persian' ),
                'default_value' => 'exotic',
                'allow_null'    => 0,
                'ui'            => 1,
            ),

            /* ---- STANDARDS ---- */
            array( 'key' => 'field_l4p_tab_standards', 'label' => 'Breeding Standards', 'name' => '', 'type' => 'tab' ),
            array( 'key' => 'field_l4p_standards_eyebrow', 'label' => 'Section Eyebrow', 'name' => 'l4p_standards_eyebrow', 'type' => 'text', 'default_value' => 'Our Standards' ),
            array( 'key' => 'field_l4p_standards_heading', 'label' => 'Section Heading', 'name' => 'l4p_standards_heading', 'type' => 'text', 'default_value' => 'What Every Kitten Comes With' ),
            array( 'key' => 'field_l4p_std1_title', 'label' => 'Standard 1 — Title', 'name' => 'l4p_std1_title', 'type' => 'text', 'default_value' => 'PKD & HCM Tested', 'instructions' => 'Leave blank to hide.' ),
            array( 'key' => 'field_l4p_std1_text',  'label' => 'Standard 1 — Description', 'name' => 'l4p_std1_text', 'type' => 'textarea', 'rows' => 2, 'default_value' => 'All breeding cats DNA-screened for Polycystic Kidney Disease and assessed for heart conditions before inclusion in our programme.' ),
            array( 'key' => 'field_l4p_std2_title', 'label' => 'Standard 2 — Title', 'name' => 'l4p_std2_title', 'type' => 'text', 'default_value' => 'Full Vet Examination' ),
            array( 'key' => 'field_l4p_std2_text',  'label' => 'Standard 2 — Description', 'name' => 'l4p_std2_text', 'type' => 'textarea', 'rows' => 2, 'default_value' => 'Every kitten receives a comprehensive veterinary examination before leaving — documentation provided.' ),
            array( 'key' => 'field_l4p_std3_title', 'label' => 'Standard 3 — Title', 'name' => 'l4p_std3_title', 'type' => 'text', 'default_value' => 'Age-Appropriate Vaccinations' ),
            array( 'key' => 'field_l4p_std3_text',  'label' => 'Standard 3 — Description', 'name' => 'l4p_std3_text', 'type' => 'textarea', 'rows' => 2, 'default_value' => 'Vaccinated in line with current veterinary guidelines. Full records accompany every kitten.' ),
            array( 'key' => 'field_l4p_std4_title', 'label' => 'Standard 4 — Title', 'name' => 'l4p_std4_title', 'type' => 'text', 'default_value' => 'Home-Raised from Birth' ),
            array( 'key' => 'field_l4p_std4_text',  'label' => 'Standard 4 — Description', 'name' => 'l4p_std4_text', 'type' => 'textarea', 'rows' => 2, 'default_value' => 'No cages. Kittens are raised in a real home, handled daily, and exposed to normal household life from day one.' ),
            array( 'key' => 'field_l4p_std5_title', 'label' => 'Standard 5 — Title', 'name' => 'l4p_std5_title', 'type' => 'text', 'default_value' => 'Microchipped' ),
            array( 'key' => 'field_l4p_std5_text',  'label' => 'Standard 5 — Description', 'name' => 'l4p_std5_text', 'type' => 'textarea', 'rows' => 2, 'default_value' => 'All kittens are microchipped for permanent identification before rehoming.' ),
            array( 'key' => 'field_l4p_std6_title', 'label' => 'Standard 6 — Title', 'name' => 'l4p_std6_title', 'type' => 'text', 'default_value' => 'Pedigree Documentation' ),
            array( 'key' => 'field_l4p_std6_text',  'label' => 'Standard 6 — Description', 'name' => 'l4p_std6_text', 'type' => 'textarea', 'rows' => 2, 'default_value' => 'Registration papers available for kittens from registered lines.' ),

            /* ---- FAQ ---- */
            array( 'key' => 'field_l4p_tab_faq', 'label' => 'FAQ', 'name' => '', 'type' => 'tab' ),
            array( 'key' => 'field_l4p_faq1_q', 'label' => 'FAQ 1 — Question', 'name' => 'l4p_faq1_q', 'type' => 'text', 'instructions' => 'Leave blank to skip this slot.' ),
            array( 'key' => 'field_l4p_faq1_a', 'label' => 'FAQ 1 — Answer',   'name' => 'l4p_faq1_a', 'type' => 'textarea', 'rows' => 3 ),
            array( 'key' => 'field_l4p_faq2_q', 'label' => 'FAQ 2 — Question', 'name' => 'l4p_faq2_q', 'type' => 'text' ),
            array( 'key' => 'field_l4p_faq2_a', 'label' => 'FAQ 2 — Answer',   'name' => 'l4p_faq2_a', 'type' => 'textarea', 'rows' => 3 ),
            array( 'key' => 'field_l4p_faq3_q', 'label' => 'FAQ 3 — Question', 'name' => 'l4p_faq3_q', 'type' => 'text' ),
            array( 'key' => 'field_l4p_faq3_a', 'label' => 'FAQ 3 — Answer',   'name' => 'l4p_faq3_a', 'type' => 'textarea', 'rows' => 3 ),
            array( 'key' => 'field_l4p_faq4_q', 'label' => 'FAQ 4 — Question', 'name' => 'l4p_faq4_q', 'type' => 'text' ),
            array( 'key' => 'field_l4p_faq4_a', 'label' => 'FAQ 4 — Answer',   'name' => 'l4p_faq4_a', 'type' => 'textarea', 'rows' => 3 ),
            array( 'key' => 'field_l4p_faq5_q', 'label' => 'FAQ 5 — Question', 'name' => 'l4p_faq5_q', 'type' => 'text' ),
            array( 'key' => 'field_l4p_faq5_a', 'label' => 'FAQ 5 — Answer',   'name' => 'l4p_faq5_a', 'type' => 'textarea', 'rows' => 3 ),
            array( 'key' => 'field_l4p_faq6_q', 'label' => 'FAQ 6 — Question', 'name' => 'l4p_faq6_q', 'type' => 'text' ),
            array( 'key' => 'field_l4p_faq6_a', 'label' => 'FAQ 6 — Answer',   'name' => 'l4p_faq6_a', 'type' => 'textarea', 'rows' => 3 ),

            /* ---- CTA ---- */
            array( 'key' => 'field_l4p_tab_cta', 'label' => 'CTA Section', 'name' => '', 'type' => 'tab' ),
            array( 'key' => 'field_l4p_cta_eyebrow',       'label' => 'CTA Eyebrow',       'name' => 'l4p_cta_eyebrow',       'type' => 'text',     'default_value' => 'Find Your Kitten' ),
            array( 'key' => 'field_l4p_cta_heading',       'label' => 'CTA Heading',       'name' => 'l4p_cta_heading',       'type' => 'text' ),
            array( 'key' => 'field_l4p_cta_body',          'label' => 'CTA Body',          'name' => 'l4p_cta_body',          'type' => 'textarea', 'rows' => 2, 'default_value' => "Browse current availability or join our waitlist — and we'll be in touch when the right kitten is ready." ),
            array( 'key' => 'field_l4p_cta_primary_url',   'label' => 'CTA Primary URL',   'name' => 'l4p_cta_primary_url',   'type' => 'url',      'default_value' => home_url( '/shop/' ) ),
            array( 'key' => 'field_l4p_cta_secondary_url', 'label' => 'CTA Secondary URL', 'name' => 'l4p_cta_secondary_url', 'type' => 'url',      'default_value' => '/contact/' ),

        ),
        'location'        => array( array( array( 'param' => 'page_template', 'operator' => '==', 'value' => 'page-breed.php' ) ) ),
        'menu_order'      => 0,
        'position'        => 'normal',
        'style'           => 'default',
        'label_placement' => 'top',
        'active'          => true,
    ) );


    /* ----------------------------------------------------------
       EDITORIAL PAGE FIELDS
    ---------------------------------------------------------- */
    acf_add_local_field_group( array(
        'key'    => 'group_l4p_editorial',
        'title'  => 'Editorial Page Settings',
        'fields' => array(

            /* ---- HERO ---- */
            array( 'key' => 'field_l4p_ed_tab_hero', 'label' => 'Hero', 'name' => '', 'type' => 'tab' ),
            array( 'key' => 'field_l4p_ed_eyebrow',             'label' => 'Eyebrow',                      'name' => 'l4p_ed_eyebrow',             'type' => 'text',     'placeholder' => 'Adoption Guide' ),
            array( 'key' => 'field_l4p_ed_hero_line1',          'label' => 'Heading Line 1',               'name' => 'l4p_ed_hero_line1',          'type' => 'text',     'placeholder' => 'Tips for' ),
            array( 'key' => 'field_l4p_ed_hero_line2',          'label' => 'Heading Line 2 (italic gold)', 'name' => 'l4p_ed_hero_line2',          'type' => 'text',     'placeholder' => 'a Cat' ),
            array( 'key' => 'field_l4p_ed_hero_intro',          'label' => 'Intro Text',                   'name' => 'l4p_ed_hero_intro',          'type' => 'textarea', 'rows' => 3 ),
            array( 'key' => 'field_l4p_ed_chapter_num',         'label' => 'Chapter Number (decorative)',  'name' => 'l4p_ed_chapter_num',         'type' => 'text',     'default_value' => '01', 'instructions' => 'Large decorative number in the hero. E.g. 01, 02.' ),
            array( 'key' => 'field_l4p_ed_summary_label',       'label' => 'Aside Label',                  'name' => 'l4p_ed_summary_label',       'type' => 'text',     'default_value' => 'In This Guide' ),
            array( 'key' => 'field_l4p_ed_summary_text',        'label' => 'Aside Summary Text',           'name' => 'l4p_ed_summary_text',        'type' => 'textarea', 'rows' => 3, 'instructions' => 'Short overview of what the page covers.' ),
            array( 'key' => 'field_l4p_ed_hero_primary_url',    'label' => 'Hero Button URL',              'name' => 'l4p_ed_hero_primary_url',    'type' => 'url',      'default_value' => home_url( '/shop/' ) ),
            array( 'key' => 'field_l4p_ed_hero_primary_label',  'label' => 'Hero Button Label',            'name' => 'l4p_ed_hero_primary_label',  'type' => 'text',     'default_value' => 'See Available Kittens' ),

            /* ---- CONTENT SECTIONS ---- */
            array( 'key' => 'field_l4p_ed_tab_sections', 'label' => 'Content Sections', 'name' => '', 'type' => 'tab' ),

            array( 'key' => 'field_l4p_ed_s1_eyebrow',       'label' => 'Section 1 — Eyebrow',       'name' => 'l4p_ed_s1_eyebrow',       'type' => 'text',    'instructions' => 'Leave all Section 1 fields blank to skip this section entirely.' ),
            array( 'key' => 'field_l4p_ed_s1_heading',       'label' => 'Section 1 — Heading',       'name' => 'l4p_ed_s1_heading',       'type' => 'text' ),
            array( 'key' => 'field_l4p_ed_s1_content',       'label' => 'Section 1 — Content',       'name' => 'l4p_ed_s1_content',       'type' => 'wysiwyg', 'toolbar' => 'basic', 'media_upload' => 0 ),
            array( 'key' => 'field_l4p_ed_s1_image',         'label' => 'Section 1 — Image',         'name' => 'l4p_ed_s1_image',         'type' => 'image',   'return_format' => 'array', 'preview_size' => 'l4p-landscape', 'instructions' => 'Optional. Shown beside content. Recommended 800x600px.' ),
            array( 'key' => 'field_l4p_ed_s1_callout_label', 'label' => 'Section 1 — Callout Label', 'name' => 'l4p_ed_s1_callout_label', 'type' => 'text',    'instructions' => 'Optional callout box label. Leave blank to hide.' ),
            array( 'key' => 'field_l4p_ed_s1_callout_text',  'label' => 'Section 1 — Callout Text',  'name' => 'l4p_ed_s1_callout_text',  'type' => 'textarea','rows' => 2 ),

            array( 'key' => 'field_l4p_ed_s2_eyebrow',       'label' => 'Section 2 — Eyebrow',       'name' => 'l4p_ed_s2_eyebrow',       'type' => 'text' ),
            array( 'key' => 'field_l4p_ed_s2_heading',       'label' => 'Section 2 — Heading',       'name' => 'l4p_ed_s2_heading',       'type' => 'text' ),
            array( 'key' => 'field_l4p_ed_s2_content',       'label' => 'Section 2 — Content',       'name' => 'l4p_ed_s2_content',       'type' => 'wysiwyg', 'toolbar' => 'basic', 'media_upload' => 0 ),
            array( 'key' => 'field_l4p_ed_s2_image',         'label' => 'Section 2 — Image',         'name' => 'l4p_ed_s2_image',         'type' => 'image',   'return_format' => 'array', 'preview_size' => 'l4p-landscape' ),
            array( 'key' => 'field_l4p_ed_s2_callout_label', 'label' => 'Section 2 — Callout Label', 'name' => 'l4p_ed_s2_callout_label', 'type' => 'text' ),
            array( 'key' => 'field_l4p_ed_s2_callout_text',  'label' => 'Section 2 — Callout Text',  'name' => 'l4p_ed_s2_callout_text',  'type' => 'textarea','rows' => 2 ),

            array( 'key' => 'field_l4p_ed_s3_eyebrow',       'label' => 'Section 3 — Eyebrow',       'name' => 'l4p_ed_s3_eyebrow',       'type' => 'text' ),
            array( 'key' => 'field_l4p_ed_s3_heading',       'label' => 'Section 3 — Heading',       'name' => 'l4p_ed_s3_heading',       'type' => 'text' ),
            array( 'key' => 'field_l4p_ed_s3_content',       'label' => 'Section 3 — Content',       'name' => 'l4p_ed_s3_content',       'type' => 'wysiwyg', 'toolbar' => 'basic', 'media_upload' => 0 ),
            array( 'key' => 'field_l4p_ed_s3_image',         'label' => 'Section 3 — Image',         'name' => 'l4p_ed_s3_image',         'type' => 'image',   'return_format' => 'array', 'preview_size' => 'l4p-landscape' ),
            array( 'key' => 'field_l4p_ed_s3_callout_label', 'label' => 'Section 3 — Callout Label', 'name' => 'l4p_ed_s3_callout_label', 'type' => 'text' ),
            array( 'key' => 'field_l4p_ed_s3_callout_text',  'label' => 'Section 3 — Callout Text',  'name' => 'l4p_ed_s3_callout_text',  'type' => 'textarea','rows' => 2 ),

            array( 'key' => 'field_l4p_ed_s4_eyebrow',       'label' => 'Section 4 — Eyebrow',       'name' => 'l4p_ed_s4_eyebrow',       'type' => 'text' ),
            array( 'key' => 'field_l4p_ed_s4_heading',       'label' => 'Section 4 — Heading',       'name' => 'l4p_ed_s4_heading',       'type' => 'text' ),
            array( 'key' => 'field_l4p_ed_s4_content',       'label' => 'Section 4 — Content',       'name' => 'l4p_ed_s4_content',       'type' => 'wysiwyg', 'toolbar' => 'basic', 'media_upload' => 0 ),
            array( 'key' => 'field_l4p_ed_s4_image',         'label' => 'Section 4 — Image',         'name' => 'l4p_ed_s4_image',         'type' => 'image',   'return_format' => 'array', 'preview_size' => 'l4p-landscape' ),
            array( 'key' => 'field_l4p_ed_s4_callout_label', 'label' => 'Section 4 — Callout Label', 'name' => 'l4p_ed_s4_callout_label', 'type' => 'text' ),
            array( 'key' => 'field_l4p_ed_s4_callout_text',  'label' => 'Section 4 — Callout Text',  'name' => 'l4p_ed_s4_callout_text',  'type' => 'textarea','rows' => 2 ),

            /* ---- STEPS ---- */
            array( 'key' => 'field_l4p_ed_tab_steps', 'label' => 'Steps List', 'name' => '', 'type' => 'tab' ),
            array( 'key' => 'field_l4p_ed_steps_eyebrow', 'label' => 'Steps Section Eyebrow', 'name' => 'l4p_ed_steps_eyebrow', 'type' => 'text', 'instructions' => 'Leave blank to hide the entire steps section.' ),
            array( 'key' => 'field_l4p_ed_steps_heading', 'label' => 'Steps Section Heading', 'name' => 'l4p_ed_steps_heading', 'type' => 'text' ),
            array( 'key' => 'field_l4p_ed_step1_title', 'label' => 'Step 1 — Title', 'name' => 'l4p_ed_step1_title', 'type' => 'text', 'instructions' => 'Leave blank to skip this step.' ),
            array( 'key' => 'field_l4p_ed_step1_text',  'label' => 'Step 1 — Text',  'name' => 'l4p_ed_step1_text',  'type' => 'textarea', 'rows' => 2 ),
            array( 'key' => 'field_l4p_ed_step2_title', 'label' => 'Step 2 — Title', 'name' => 'l4p_ed_step2_title', 'type' => 'text' ),
            array( 'key' => 'field_l4p_ed_step2_text',  'label' => 'Step 2 — Text',  'name' => 'l4p_ed_step2_text',  'type' => 'textarea', 'rows' => 2 ),
            array( 'key' => 'field_l4p_ed_step3_title', 'label' => 'Step 3 — Title', 'name' => 'l4p_ed_step3_title', 'type' => 'text' ),
            array( 'key' => 'field_l4p_ed_step3_text',  'label' => 'Step 3 — Text',  'name' => 'l4p_ed_step3_text',  'type' => 'textarea', 'rows' => 2 ),
            array( 'key' => 'field_l4p_ed_step4_title', 'label' => 'Step 4 — Title', 'name' => 'l4p_ed_step4_title', 'type' => 'text' ),
            array( 'key' => 'field_l4p_ed_step4_text',  'label' => 'Step 4 — Text',  'name' => 'l4p_ed_step4_text',  'type' => 'textarea', 'rows' => 2 ),
            array( 'key' => 'field_l4p_ed_step5_title', 'label' => 'Step 5 — Title', 'name' => 'l4p_ed_step5_title', 'type' => 'text' ),
            array( 'key' => 'field_l4p_ed_step5_text',  'label' => 'Step 5 — Text',  'name' => 'l4p_ed_step5_text',  'type' => 'textarea', 'rows' => 2 ),

            /* ---- CHECKLIST ---- */
            array( 'key' => 'field_l4p_ed_tab_checklist', 'label' => 'Checklist', 'name' => '', 'type' => 'tab' ),
            array( 'key' => 'field_l4p_ed_checklist_heading', 'label' => 'Checklist Heading', 'name' => 'l4p_ed_checklist_heading', 'type' => 'text', 'instructions' => 'Leave blank to hide the checklist.' ),
            array( 'key' => 'field_l4p_ed_chk1_title', 'label' => 'Item 1 — Title',    'name' => 'l4p_ed_chk1_title', 'type' => 'text', 'instructions' => 'Leave blank to skip.' ),
            array( 'key' => 'field_l4p_ed_chk1_sub',   'label' => 'Item 1 — Subtitle', 'name' => 'l4p_ed_chk1_sub',   'type' => 'text' ),
            array( 'key' => 'field_l4p_ed_chk2_title', 'label' => 'Item 2 — Title',    'name' => 'l4p_ed_chk2_title', 'type' => 'text' ),
            array( 'key' => 'field_l4p_ed_chk2_sub',   'label' => 'Item 2 — Subtitle', 'name' => 'l4p_ed_chk2_sub',   'type' => 'text' ),
            array( 'key' => 'field_l4p_ed_chk3_title', 'label' => 'Item 3 — Title',    'name' => 'l4p_ed_chk3_title', 'type' => 'text' ),
            array( 'key' => 'field_l4p_ed_chk3_sub',   'label' => 'Item 3 — Subtitle', 'name' => 'l4p_ed_chk3_sub',   'type' => 'text' ),
            array( 'key' => 'field_l4p_ed_chk4_title', 'label' => 'Item 4 — Title',    'name' => 'l4p_ed_chk4_title', 'type' => 'text' ),
            array( 'key' => 'field_l4p_ed_chk4_sub',   'label' => 'Item 4 — Subtitle', 'name' => 'l4p_ed_chk4_sub',   'type' => 'text' ),
            array( 'key' => 'field_l4p_ed_chk5_title', 'label' => 'Item 5 — Title',    'name' => 'l4p_ed_chk5_title', 'type' => 'text' ),
            array( 'key' => 'field_l4p_ed_chk5_sub',   'label' => 'Item 5 — Subtitle', 'name' => 'l4p_ed_chk5_sub',   'type' => 'text' ),
            array( 'key' => 'field_l4p_ed_chk6_title', 'label' => 'Item 6 — Title',    'name' => 'l4p_ed_chk6_title', 'type' => 'text' ),
            array( 'key' => 'field_l4p_ed_chk6_sub',   'label' => 'Item 6 — Subtitle', 'name' => 'l4p_ed_chk6_sub',   'type' => 'text' ),
            array( 'key' => 'field_l4p_ed_chk7_title', 'label' => 'Item 7 — Title',    'name' => 'l4p_ed_chk7_title', 'type' => 'text' ),
            array( 'key' => 'field_l4p_ed_chk7_sub',   'label' => 'Item 7 — Subtitle', 'name' => 'l4p_ed_chk7_sub',   'type' => 'text' ),
            array( 'key' => 'field_l4p_ed_chk8_title', 'label' => 'Item 8 — Title',    'name' => 'l4p_ed_chk8_title', 'type' => 'text' ),
            array( 'key' => 'field_l4p_ed_chk8_sub',   'label' => 'Item 8 — Subtitle', 'name' => 'l4p_ed_chk8_sub',   'type' => 'text' ),

            /* ---- FAQ ---- */
            array( 'key' => 'field_l4p_ed_tab_faq', 'label' => 'FAQ', 'name' => '', 'type' => 'tab' ),
            array( 'key' => 'field_l4p_ed_faq1_q', 'label' => 'FAQ 1 — Question', 'name' => 'l4p_ed_faq1_q', 'type' => 'text', 'instructions' => 'Leave blank to skip.' ),
            array( 'key' => 'field_l4p_ed_faq1_a', 'label' => 'FAQ 1 — Answer',   'name' => 'l4p_ed_faq1_a', 'type' => 'textarea', 'rows' => 3 ),
            array( 'key' => 'field_l4p_ed_faq2_q', 'label' => 'FAQ 2 — Question', 'name' => 'l4p_ed_faq2_q', 'type' => 'text' ),
            array( 'key' => 'field_l4p_ed_faq2_a', 'label' => 'FAQ 2 — Answer',   'name' => 'l4p_ed_faq2_a', 'type' => 'textarea', 'rows' => 3 ),
            array( 'key' => 'field_l4p_ed_faq3_q', 'label' => 'FAQ 3 — Question', 'name' => 'l4p_ed_faq3_q', 'type' => 'text' ),
            array( 'key' => 'field_l4p_ed_faq3_a', 'label' => 'FAQ 3 — Answer',   'name' => 'l4p_ed_faq3_a', 'type' => 'textarea', 'rows' => 3 ),
            array( 'key' => 'field_l4p_ed_faq4_q', 'label' => 'FAQ 4 — Question', 'name' => 'l4p_ed_faq4_q', 'type' => 'text' ),
            array( 'key' => 'field_l4p_ed_faq4_a', 'label' => 'FAQ 4 — Answer',   'name' => 'l4p_ed_faq4_a', 'type' => 'textarea', 'rows' => 3 ),
            array( 'key' => 'field_l4p_ed_faq5_q', 'label' => 'FAQ 5 — Question', 'name' => 'l4p_ed_faq5_q', 'type' => 'text' ),
            array( 'key' => 'field_l4p_ed_faq5_a', 'label' => 'FAQ 5 — Answer',   'name' => 'l4p_ed_faq5_a', 'type' => 'textarea', 'rows' => 3 ),
            array( 'key' => 'field_l4p_ed_faq6_q', 'label' => 'FAQ 6 — Question', 'name' => 'l4p_ed_faq6_q', 'type' => 'text' ),
            array( 'key' => 'field_l4p_ed_faq6_a', 'label' => 'FAQ 6 — Answer',   'name' => 'l4p_ed_faq6_a', 'type' => 'textarea', 'rows' => 3 ),

            /* ---- CTA ---- */
            array( 'key' => 'field_l4p_ed_tab_cta', 'label' => 'CTA Section', 'name' => '', 'type' => 'tab' ),
            array( 'key' => 'field_l4p_ed_cta_eyebrow',       'label' => 'CTA Eyebrow',       'name' => 'l4p_ed_cta_eyebrow',       'type' => 'text',     'default_value' => 'Ready to Adopt' ),
            array( 'key' => 'field_l4p_ed_cta_heading',       'label' => 'CTA Heading',       'name' => 'l4p_ed_cta_heading',       'type' => 'text',     'default_value' => 'Find Your Perfect Kitten' ),
            array( 'key' => 'field_l4p_ed_cta_body',          'label' => 'CTA Body',          'name' => 'l4p_ed_cta_body',          'type' => 'textarea', 'rows' => 2, 'default_value' => "Browse current availability or join our waitlist — and we'll be in touch when the right kitten is ready." ),
            array( 'key' => 'field_l4p_ed_cta_primary_url',   'label' => 'CTA Primary URL',   'name' => 'l4p_ed_cta_primary_url',   'type' => 'url',      'default_value' => home_url( '/shop/' ) ),
            array( 'key' => 'field_l4p_ed_cta_secondary_url', 'label' => 'CTA Secondary URL', 'name' => 'l4p_ed_cta_secondary_url', 'type' => 'url',      'default_value' => '/contact/' ),

        ),
        'location'        => array( array( array( 'param' => 'page_template', 'operator' => '==', 'value' => 'page-editorial.php' ) ) ),
        'menu_order'      => 0,
        'position'        => 'normal',
        'style'           => 'default',
        'label_placement' => 'top',
        'active'          => true,
    ) );
    
    
        /* ----------------------------------------------------------
       HOME PAGE FIELDS
    ---------------------------------------------------------- */
    acf_add_local_field_group( array(
        'key'    => 'group_l4p_home',
        'title'  => 'Home Page Settings',
        'fields' => array(
 
            /* ---- HERO ---- */
            array( 'key' => 'field_l4p_home_tab_hero', 'label' => 'Hero', 'name' => '', 'type' => 'tab' ),
            array( 'key' => 'field_l4p_home_hero_eyebrow', 'label' => 'Eyebrow Text',          'name' => 'l4p_home_hero_eyebrow', 'type' => 'text',     'default_value' => 'A Love 4 Paws' ),
            array( 'key' => 'field_l4p_home_hero_line1',   'label' => 'Heading — Line 1',      'name' => 'l4p_home_hero_line1',   'type' => 'text',     'default_value' => 'Kittens raised', 'instructions' => 'First line of the large hero heading.' ),
            array( 'key' => 'field_l4p_home_hero_line2',   'label' => 'Heading — Line 2 (italic gold)', 'name' => 'l4p_home_hero_line2', 'type' => 'text', 'default_value' => 'with love,' ),
            array( 'key' => 'field_l4p_home_hero_line3',   'label' => 'Heading — Line 3',      'name' => 'l4p_home_hero_line3',   'type' => 'text',     'default_value' => 'placed with care.' ),
            array( 'key' => 'field_l4p_home_hero_intro',   'label' => 'Intro Paragraph',       'name' => 'l4p_home_hero_intro',   'type' => 'textarea', 'rows' => 3, 'instructions' => 'One sentence under the heading. Keep under 35 words.' ),
            array( 'key' => 'field_l4p_home_hero_image',   'label' => 'Hero Image',            'name' => 'l4p_home_hero_image',   'type' => 'image',    'return_format' => 'array', 'preview_size' => 'l4p-hero', 'instructions' => 'Tall/portrait crop works best. Min 900px wide.' ),
            array( 'key' => 'field_l4p_home_hero_cta_url', 'label' => 'CTA Button URL',        'name' => 'l4p_home_hero_cta_url', 'type' => 'url',      'default_value' => home_url( '/shop/' ) ),
            array( 'key' => 'field_l4p_home_hero_trust',   'label' => 'Trust Line',            'name' => 'l4p_home_hero_trust',   'type' => 'text',     'default_value' => 'PKD tested · Vet-checked · Ships nationwide', 'instructions' => 'Use · as separator. Leave blank to hide.' ),
 
            /* ---- STATS BAR ---- */
            array( 'key' => 'field_l4p_home_tab_stats', 'label' => 'Stats Bar', 'name' => '', 'type' => 'tab' ),
            array( 'key' => 'field_l4p_home_stat1_label', 'label' => 'Stat 1 Label', 'name' => 'l4p_home_stat1_label', 'type' => 'text', 'default_value' => 'Breeds' ),
            array( 'key' => 'field_l4p_home_stat1_value', 'label' => 'Stat 1 Value', 'name' => 'l4p_home_stat1_value', 'type' => 'text', 'default_value' => '3' ),
            array( 'key' => 'field_l4p_home_stat2_label', 'label' => 'Stat 2 Label', 'name' => 'l4p_home_stat2_label', 'type' => 'text', 'default_value' => 'PKD Tested' ),
            array( 'key' => 'field_l4p_home_stat2_value', 'label' => 'Stat 2 Value', 'name' => 'l4p_home_stat2_value', 'type' => 'text', 'default_value' => '100%' ),
            array( 'key' => 'field_l4p_home_stat3_label', 'label' => 'Stat 3 Label', 'name' => 'l4p_home_stat3_label', 'type' => 'text', 'default_value' => 'Families Placed' ),
            array( 'key' => 'field_l4p_home_stat3_value', 'label' => 'Stat 3 Value', 'name' => 'l4p_home_stat3_value', 'type' => 'text', 'default_value' => '50+' ),
            array( 'key' => 'field_l4p_home_stat4_label', 'label' => 'Stat 4 Label', 'name' => 'l4p_home_stat4_label', 'type' => 'text', 'default_value' => 'Shipping' ),
            array( 'key' => 'field_l4p_home_stat4_value', 'label' => 'Stat 4 Value', 'name' => 'l4p_home_stat4_value', 'type' => 'text', 'default_value' => 'US-Wide' ),
 
            /* ---- INTRO PANEL ---- */
            array( 'key' => 'field_l4p_home_tab_intro', 'label' => 'Intro Panel', 'name' => '', 'type' => 'tab' ),
            array( 'key' => 'field_l4p_home_intro_heading', 'label' => 'Heading', 'name' => 'l4p_home_intro_heading', 'type' => 'text',     'default_value' => 'Small-scale breeding done the right way' ),
            array( 'key' => 'field_l4p_home_intro_text',    'label' => 'Body Text','name' => 'l4p_home_intro_text',    'type' => 'textarea', 'rows' => 4, 'instructions' => 'Two to three sentences introducing the breeding programme. Leave blank to use the default text.' ),
 
            /* ---- BREED CARDS ---- */
            array( 'key' => 'field_l4p_home_tab_breeds', 'label' => 'Breed Cards', 'name' => '', 'type' => 'tab', 'instructions' => 'Fill in all three cards. Leave Breed 1 Label blank to hide the entire section.' ),
            // Card 1
            array( 'key' => 'field_l4p_home_breed1_label', 'label' => 'Card 1 — Label (eyebrow)', 'name' => 'l4p_home_breed1_label', 'type' => 'text', 'default_value' => 'Exotic Shorthair', 'instructions' => 'Leave blank to hide breed cards section.' ),
            array( 'key' => 'field_l4p_home_breed1_title', 'label' => 'Card 1 — Title',           'name' => 'l4p_home_breed1_title', 'type' => 'text', 'default_value' => 'The teddy bear cat' ),
            array( 'key' => 'field_l4p_home_breed1_desc',  'label' => 'Card 1 — Description',     'name' => 'l4p_home_breed1_desc',  'type' => 'textarea', 'rows' => 2 ),
            array( 'key' => 'field_l4p_home_breed1_url',   'label' => 'Card 1 — Link URL',         'name' => 'l4p_home_breed1_url',   'type' => 'url',  'default_value' => '/breeds/exotic-shorthair/' ),
            array( 'key' => 'field_l4p_home_breed1_image', 'label' => 'Card 1 — Image',            'name' => 'l4p_home_breed1_image', 'type' => 'image','return_format' => 'array', 'preview_size' => 'l4p-portrait', 'instructions' => 'Portrait crop recommended (3:4).' ),
            // Card 2
            array( 'key' => 'field_l4p_home_breed2_label', 'label' => 'Card 2 — Label (eyebrow)', 'name' => 'l4p_home_breed2_label', 'type' => 'text', 'default_value' => 'Persian' ),
            array( 'key' => 'field_l4p_home_breed2_title', 'label' => 'Card 2 — Title',           'name' => 'l4p_home_breed2_title', 'type' => 'text', 'default_value' => 'Quiet elegance' ),
            array( 'key' => 'field_l4p_home_breed2_desc',  'label' => 'Card 2 — Description',     'name' => 'l4p_home_breed2_desc',  'type' => 'textarea', 'rows' => 2 ),
            array( 'key' => 'field_l4p_home_breed2_url',   'label' => 'Card 2 — Link URL',         'name' => 'l4p_home_breed2_url',   'type' => 'url',  'default_value' => '/breeds/persian/' ),
            array( 'key' => 'field_l4p_home_breed2_image', 'label' => 'Card 2 — Image',            'name' => 'l4p_home_breed2_image', 'type' => 'image','return_format' => 'array', 'preview_size' => 'l4p-portrait' ),
            // Card 3
            array( 'key' => 'field_l4p_home_breed3_label', 'label' => 'Card 3 — Label (eyebrow)', 'name' => 'l4p_home_breed3_label', 'type' => 'text', 'default_value' => 'Himalayan' ),
            array( 'key' => 'field_l4p_home_breed3_title', 'label' => 'Card 3 — Title',           'name' => 'l4p_home_breed3_title', 'type' => 'text', 'default_value' => 'Devoted & striking' ),
            array( 'key' => 'field_l4p_home_breed3_desc',  'label' => 'Card 3 — Description',     'name' => 'l4p_home_breed3_desc',  'type' => 'textarea', 'rows' => 2 ),
            array( 'key' => 'field_l4p_home_breed3_url',   'label' => 'Card 3 — Link URL',         'name' => 'l4p_home_breed3_url',   'type' => 'url',  'default_value' => '/breeds/himalayan/' ),
            array( 'key' => 'field_l4p_home_breed3_image', 'label' => 'Card 3 — Image',            'name' => 'l4p_home_breed3_image', 'type' => 'image','return_format' => 'array', 'preview_size' => 'l4p-portrait' ),
 
            /* ---- WHY US ---- */
            array( 'key' => 'field_l4p_home_tab_why', 'label' => 'Why Us', 'name' => '', 'type' => 'tab' ),
            array( 'key' => 'field_l4p_home_why_heading',   'label' => 'Section Heading', 'name' => 'l4p_home_why_heading',   'type' => 'text',     'default_value' => 'Health, honesty, and a home-raised start' ),
            array( 'key' => 'field_l4p_home_why_body',      'label' => 'Body Text',       'name' => 'l4p_home_why_body',      'type' => 'textarea', 'rows' => 3 ),
            array( 'key' => 'field_l4p_home_why_quote',     'label' => 'Pull Quote',      'name' => 'l4p_home_why_quote',     'type' => 'text',     'default_value' => 'We want every kitten we place to be the best cat that family ever had.', 'instructions' => 'Shown italic gold. Under 20 words. Leave blank to hide.' ),
            array( 'key' => 'field_l4p_home_why_image',     'label' => 'Image',           'name' => 'l4p_home_why_image',     'type' => 'image',    'return_format' => 'array', 'preview_size' => 'l4p-landscape', 'instructions' => 'Landscape crop (4:3). Shown beside the text.' ),
            array( 'key' => 'field_l4p_home_why_cta_label', 'label' => 'Button Label',    'name' => 'l4p_home_why_cta_label', 'type' => 'text',     'default_value' => 'Our Story' ),
            array( 'key' => 'field_l4p_home_why_cta_url',   'label' => 'Button URL',      'name' => 'l4p_home_why_cta_url',   'type' => 'url',      'default_value' => '/about/' ),
            // Trait cards (optional — fallback text used if blank)
            array( 'key' => 'field_l4p_home_trait1_title', 'label' => 'Commitment 1 — Title', 'name' => 'l4p_home_trait1_title', 'type' => 'text',     'instructions' => 'Leave ALL six blank to use default commitment cards.' ),
            array( 'key' => 'field_l4p_home_trait1_text',  'label' => 'Commitment 1 — Text',  'name' => 'l4p_home_trait1_text',  'type' => 'textarea', 'rows' => 2 ),
            array( 'key' => 'field_l4p_home_trait2_title', 'label' => 'Commitment 2 — Title', 'name' => 'l4p_home_trait2_title', 'type' => 'text' ),
            array( 'key' => 'field_l4p_home_trait2_text',  'label' => 'Commitment 2 — Text',  'name' => 'l4p_home_trait2_text',  'type' => 'textarea', 'rows' => 2 ),
            array( 'key' => 'field_l4p_home_trait3_title', 'label' => 'Commitment 3 — Title', 'name' => 'l4p_home_trait3_title', 'type' => 'text' ),
            array( 'key' => 'field_l4p_home_trait3_text',  'label' => 'Commitment 3 — Text',  'name' => 'l4p_home_trait3_text',  'type' => 'textarea', 'rows' => 2 ),
            array( 'key' => 'field_l4p_home_trait4_title', 'label' => 'Commitment 4 — Title', 'name' => 'l4p_home_trait4_title', 'type' => 'text' ),
            array( 'key' => 'field_l4p_home_trait4_text',  'label' => 'Commitment 4 — Text',  'name' => 'l4p_home_trait4_text',  'type' => 'textarea', 'rows' => 2 ),
            array( 'key' => 'field_l4p_home_trait5_title', 'label' => 'Commitment 5 — Title', 'name' => 'l4p_home_trait5_title', 'type' => 'text' ),
            array( 'key' => 'field_l4p_home_trait5_text',  'label' => 'Commitment 5 — Text',  'name' => 'l4p_home_trait5_text',  'type' => 'textarea', 'rows' => 2 ),
            array( 'key' => 'field_l4p_home_trait6_title', 'label' => 'Commitment 6 — Title', 'name' => 'l4p_home_trait6_title', 'type' => 'text' ),
            array( 'key' => 'field_l4p_home_trait6_text',  'label' => 'Commitment 6 — Text',  'name' => 'l4p_home_trait6_text',  'type' => 'textarea', 'rows' => 2 ),
 
            /* ---- PROCESS STEPS ---- */
            array( 'key' => 'field_l4p_home_tab_process', 'label' => 'Process Steps', 'name' => '', 'type' => 'tab' ),
            array( 'key' => 'field_l4p_home_process_image', 'label' => 'Section Image', 'name' => 'l4p_home_process_image', 'type' => 'image', 'return_format' => 'array', 'preview_size' => 'l4p-portrait', 'instructions' => 'Portrait crop (3:4). Shown beside the steps.' ),
            array( 'key' => 'field_l4p_home_step1_title', 'label' => 'Step 1 — Title', 'name' => 'l4p_home_step1_title', 'type' => 'text',     'instructions' => 'Leave ALL four blank to use default step text.' ),
            array( 'key' => 'field_l4p_home_step1_text',  'label' => 'Step 1 — Text',  'name' => 'l4p_home_step1_text',  'type' => 'textarea', 'rows' => 2 ),
            array( 'key' => 'field_l4p_home_step2_title', 'label' => 'Step 2 — Title', 'name' => 'l4p_home_step2_title', 'type' => 'text' ),
            array( 'key' => 'field_l4p_home_step2_text',  'label' => 'Step 2 — Text',  'name' => 'l4p_home_step2_text',  'type' => 'textarea', 'rows' => 2 ),
            array( 'key' => 'field_l4p_home_step3_title', 'label' => 'Step 3 — Title', 'name' => 'l4p_home_step3_title', 'type' => 'text' ),
            array( 'key' => 'field_l4p_home_step3_text',  'label' => 'Step 3 — Text',  'name' => 'l4p_home_step3_text',  'type' => 'textarea', 'rows' => 2 ),
            array( 'key' => 'field_l4p_home_step4_title', 'label' => 'Step 4 — Title', 'name' => 'l4p_home_step4_title', 'type' => 'text' ),
            array( 'key' => 'field_l4p_home_step4_text',  'label' => 'Step 4 — Text',  'name' => 'l4p_home_step4_text',  'type' => 'textarea', 'rows' => 2 ),
 
            /* ---- TESTIMONIALS ---- */
            array( 'key' => 'field_l4p_home_tab_testi', 'label' => 'Testimonials', 'name' => '', 'type' => 'tab' ),
            array( 'key' => 'field_l4p_home_testi1_quote',  'label' => 'Testimonial 1 — Quote',  'name' => 'l4p_home_testi1_quote',  'type' => 'textarea', 'rows' => 3, 'instructions' => 'Leave ALL three blank to use default testimonials.' ),
            array( 'key' => 'field_l4p_home_testi1_author', 'label' => 'Testimonial 1 — Author', 'name' => 'l4p_home_testi1_author', 'type' => 'text',     'instructions' => 'E.g. "Sarah M. — Austin, TX"' ),
            array( 'key' => 'field_l4p_home_testi2_quote',  'label' => 'Testimonial 2 — Quote',  'name' => 'l4p_home_testi2_quote',  'type' => 'textarea', 'rows' => 3 ),
            array( 'key' => 'field_l4p_home_testi2_author', 'label' => 'Testimonial 2 — Author', 'name' => 'l4p_home_testi2_author', 'type' => 'text' ),
            array( 'key' => 'field_l4p_home_testi3_quote',  'label' => 'Testimonial 3 — Quote',  'name' => 'l4p_home_testi3_quote',  'type' => 'textarea', 'rows' => 3 ),
            array( 'key' => 'field_l4p_home_testi3_author', 'label' => 'Testimonial 3 — Author', 'name' => 'l4p_home_testi3_author', 'type' => 'text' ),
 
            /* ---- CTA BAND ---- */
            array( 'key' => 'field_l4p_home_tab_cta', 'label' => 'CTA Section', 'name' => '', 'type' => 'tab' ),
            array( 'key' => 'field_l4p_home_cta_eyebrow',       'label' => 'Eyebrow',       'name' => 'l4p_home_cta_eyebrow',       'type' => 'text',     'default_value' => 'Find Your Kitten' ),
            array( 'key' => 'field_l4p_home_cta_heading',       'label' => 'Heading',       'name' => 'l4p_home_cta_heading',       'type' => 'text',     'default_value' => 'Ready to Find Your Kitten?' ),
            array( 'key' => 'field_l4p_home_cta_body',          'label' => 'Body Text',     'name' => 'l4p_home_cta_body',          'type' => 'textarea', 'rows' => 2, 'default_value' => 'Browse current availability or join our waitlist — and we\'ll be in touch when the right kitten is ready.' ),
            array( 'key' => 'field_l4p_home_cta_primary_url',   'label' => 'Primary URL',   'name' => 'l4p_home_cta_primary_url',   'type' => 'url',      'default_value' => home_url( '/shop/' ) ),
            array( 'key' => 'field_l4p_home_cta_secondary_url', 'label' => 'Secondary URL', 'name' => 'l4p_home_cta_secondary_url', 'type' => 'url',      'default_value' => '/contact/' ),
 
        ),
        // Only show this field group on pages using the Home Page template
        'location'   => array( array( array( 'param' => 'page_template', 'operator' => '==', 'value' => 'page-home.php' ) ) ),
        'menu_order' => 0,
        'position'   => 'normal',
        'style'      => 'default',
        'label_placement'       => 'top',
        'instruction_placement' => 'label',
    ) );


    /* ----------------------------------------------------------
       COLOUR VARIANT PAGE FIELDS
       Used by page-colour.php — sub-pages of breed pages
       e.g. /persian-kittens-for-sale/white-persian-kittens/
    ---------------------------------------------------------- */
    acf_add_local_field_group( array(
        'key'    => 'group_l4p_colour',
        'title'  => 'Colour Variant Page Settings',
        'fields' => array(

            /* ---- LISTING CONFIG ---- */
            array( 'key' => 'field_l4p_cv_tab_config', 'label' => 'Listing Config', 'name' => '', 'type' => 'tab' ),
            array(
                'key'          => 'field_l4p_cv_breed',
                'label'        => 'Parent Breed',
                'name'         => 'l4p_cv_breed',
                'type'         => 'select',
                'instructions' => 'Which breed do kittens on this page belong to? Used to filter the listings grid.',
                'choices'      => array(
                    'exotic-shorthair'   => 'Exotic Shorthair',
                    'himalayan'          => 'Himalayan',
                    'persian'            => 'Persian',
                    'himalayan-munchkin' => 'Himalayan Munchkin',
                ),
                'allow_null' => 1,
                'ui'         => 1,
            ),
            array(
                'key'          => 'field_l4p_cv_colour_keyword',
                'label'        => 'Coat Colour Keyword',
                'name'         => 'l4p_cv_colour_keyword',
                'type'         => 'text',
                'instructions' => 'Matched against the kitten\'s Coat Colour field using LIKE. Must match how colours are entered on listings — e.g. "White", "Golden", "Silver", "Blue", "Black", "Tabby", "Calico".',
                'placeholder'  => 'e.g. White',
            ),

            /* ---- HERO ---- */
            array( 'key' => 'field_l4p_cv_tab_hero', 'label' => 'Hero', 'name' => '', 'type' => 'tab' ),
            array( 'key' => 'field_l4p_cv_eyebrow',    'label' => 'Eyebrow Text',                  'name' => 'l4p_cv_eyebrow',     'type' => 'text',     'default_value' => 'A Love 4 Paws' ),
            array( 'key' => 'field_l4p_cv_hero_line1', 'label' => 'Heading — Line 1',               'name' => 'l4p_cv_hero_line1',  'type' => 'text',     'placeholder' => 'e.g. White Persian', 'instructions' => 'The colour + breed name. E.g. "White Persian" or "Golden Shaded Persian".' ),
            array( 'key' => 'field_l4p_cv_hero_line2', 'label' => 'Heading — Line 2 (italic gold)', 'name' => 'l4p_cv_hero_line2',  'type' => 'text',     'default_value' => 'Kittens for Sale' ),
            array( 'key' => 'field_l4p_cv_hero_intro', 'label' => 'Intro Text',                     'name' => 'l4p_cv_hero_intro',  'type' => 'textarea', 'rows' => 3, 'instructions' => 'One or two sentences under the heading. Keep under 35 words.' ),
            array( 'key' => 'field_l4p_cv_hero_image', 'label' => 'Hero Image',                     'name' => 'l4p_cv_hero_image',  'type' => 'image',    'return_format' => 'array', 'preview_size' => 'l4p-hero', 'instructions' => 'Recommended 1200x900px (4:3). Should show a kitten of this colour.' ),
            array( 'key' => 'field_l4p_cv_hero_cta',  'label' => 'CTA Button URL',                  'name' => 'l4p_cv_hero_cta_url','type' => 'url',      'default_value' => '/kittens-for-sale/' ),
            array( 'key' => 'field_l4p_cv_hero_trust','label' => 'Trust Line',                       'name' => 'l4p_cv_hero_trust',  'type' => 'text',     'default_value' => 'PKD tested · Vet-checked · Ships nationwide', 'instructions' => 'Use · as separator.' ),

            /* ---- STATS BAR ---- */
            array( 'key' => 'field_l4p_cv_tab_stats', 'label' => 'Stats Bar', 'name' => '', 'type' => 'tab' ),
            array( 'key' => 'field_l4p_cv_stat1_label', 'label' => 'Stat 1 Label', 'name' => 'l4p_cv_stat1_label', 'type' => 'text', 'default_value' => 'Coat' ),
            array( 'key' => 'field_l4p_cv_stat1_value', 'label' => 'Stat 1 Value', 'name' => 'l4p_cv_stat1_value', 'type' => 'text', 'placeholder' => 'e.g. Long & Silky' ),
            array( 'key' => 'field_l4p_cv_stat2_label', 'label' => 'Stat 2 Label', 'name' => 'l4p_cv_stat2_label', 'type' => 'text', 'default_value' => 'Grooming' ),
            array( 'key' => 'field_l4p_cv_stat2_value', 'label' => 'Stat 2 Value', 'name' => 'l4p_cv_stat2_value', 'type' => 'text', 'placeholder' => 'e.g. Daily Brushing' ),
            array( 'key' => 'field_l4p_cv_stat3_label', 'label' => 'Stat 3 Label', 'name' => 'l4p_cv_stat3_label', 'type' => 'text', 'default_value' => 'Temperament' ),
            array( 'key' => 'field_l4p_cv_stat3_value', 'label' => 'Stat 3 Value', 'name' => 'l4p_cv_stat3_value', 'type' => 'text', 'placeholder' => 'e.g. Calm · Gentle' ),
            array( 'key' => 'field_l4p_cv_stat4_label', 'label' => 'Stat 4 Label', 'name' => 'l4p_cv_stat4_label', 'type' => 'text', 'default_value' => 'Ships' ),
            array( 'key' => 'field_l4p_cv_stat4_value', 'label' => 'Stat 4 Value', 'name' => 'l4p_cv_stat4_value', 'type' => 'text', 'default_value' => 'US Nationwide' ),

            /* ---- COLOUR INTRO ---- */
            array( 'key' => 'field_l4p_cv_tab_intro', 'label' => 'Colour Introduction', 'name' => '', 'type' => 'tab' ),
            array( 'key' => 'field_l4p_cv_intro_eyebrow',    'label' => 'Section Eyebrow', 'name' => 'l4p_cv_intro_eyebrow',    'type' => 'text',    'default_value' => 'About This Colour' ),
            array( 'key' => 'field_l4p_cv_intro_heading',    'label' => 'Section Heading', 'name' => 'l4p_cv_intro_heading',    'type' => 'text',    'placeholder' => 'e.g. The White Persian — Pure and Striking' ),
            array( 'key' => 'field_l4p_cv_intro_content',    'label' => 'Description',     'name' => 'l4p_cv_intro_content',    'type' => 'wysiwyg', 'toolbar' => 'basic', 'media_upload' => 0, 'instructions' => 'Describe the colour — what makes it distinctive, genetics if relevant, how it looks on this breed.' ),
            array( 'key' => 'field_l4p_cv_intro_pull_quote', 'label' => 'Pull Quote',      'name' => 'l4p_cv_intro_pull_quote', 'type' => 'text',    'instructions' => 'Optional italic standout sentence. Under 25 words. Leave blank to hide.' ),
            array( 'key' => 'field_l4p_cv_intro_image',      'label' => 'Section Image',   'name' => 'l4p_cv_intro_image',      'type' => 'image',   'return_format' => 'array', 'preview_size' => 'medium', 'instructions' => 'Portrait of a kitten showing this colour. Recommended 600x800px.' ),

            /* ---- TRAITS ---- */
            array( 'key' => 'field_l4p_cv_tab_traits', 'label' => 'Characteristics', 'name' => '', 'type' => 'tab', 'instructions' => 'Highlight appearance, care, and personality aspects specific to this colour variant. Leave a title blank to hide that card.' ),
            array( 'key' => 'field_l4p_cv_traits_eyebrow', 'label' => 'Section Eyebrow', 'name' => 'l4p_cv_traits_eyebrow', 'type' => 'text', 'default_value' => 'Characteristics' ),
            array( 'key' => 'field_l4p_cv_traits_heading', 'label' => 'Section Heading', 'name' => 'l4p_cv_traits_heading', 'type' => 'text' ),
            array( 'key' => 'field_l4p_cv_trait1_title', 'label' => 'Trait 1 — Title', 'name' => 'l4p_cv_trait1_title', 'type' => 'text' ),
            array( 'key' => 'field_l4p_cv_trait1_text',  'label' => 'Trait 1 — Text',  'name' => 'l4p_cv_trait1_text',  'type' => 'textarea', 'rows' => 2 ),
            array( 'key' => 'field_l4p_cv_trait2_title', 'label' => 'Trait 2 — Title', 'name' => 'l4p_cv_trait2_title', 'type' => 'text' ),
            array( 'key' => 'field_l4p_cv_trait2_text',  'label' => 'Trait 2 — Text',  'name' => 'l4p_cv_trait2_text',  'type' => 'textarea', 'rows' => 2 ),
            array( 'key' => 'field_l4p_cv_trait3_title', 'label' => 'Trait 3 — Title', 'name' => 'l4p_cv_trait3_title', 'type' => 'text' ),
            array( 'key' => 'field_l4p_cv_trait3_text',  'label' => 'Trait 3 — Text',  'name' => 'l4p_cv_trait3_text',  'type' => 'textarea', 'rows' => 2 ),
            array( 'key' => 'field_l4p_cv_trait4_title', 'label' => 'Trait 4 — Title', 'name' => 'l4p_cv_trait4_title', 'type' => 'text' ),
            array( 'key' => 'field_l4p_cv_trait4_text',  'label' => 'Trait 4 — Text',  'name' => 'l4p_cv_trait4_text',  'type' => 'textarea', 'rows' => 2 ),
            array( 'key' => 'field_l4p_cv_trait5_title', 'label' => 'Trait 5 — Title', 'name' => 'l4p_cv_trait5_title', 'type' => 'text' ),
            array( 'key' => 'field_l4p_cv_trait5_text',  'label' => 'Trait 5 — Text',  'name' => 'l4p_cv_trait5_text',  'type' => 'textarea', 'rows' => 2 ),
            array( 'key' => 'field_l4p_cv_trait6_title', 'label' => 'Trait 6 — Title', 'name' => 'l4p_cv_trait6_title', 'type' => 'text' ),
            array( 'key' => 'field_l4p_cv_trait6_text',  'label' => 'Trait 6 — Text',  'name' => 'l4p_cv_trait6_text',  'type' => 'textarea', 'rows' => 2 ),

            /* ---- COLOUR VARIANTS PANEL ---- */
            array( 'key' => 'field_l4p_cv_tab_variants', 'label' => 'Colour Variants Panel', 'name' => '', 'type' => 'tab', 'instructions' => 'Links to sibling colour pages for this breed. Up to 8. Leave a label blank to skip that slot.' ),
            array( 'key' => 'field_l4p_cv_variants_heading', 'label' => 'Panel Heading', 'name' => 'l4p_cv_variants_heading', 'type' => 'text', 'placeholder' => 'e.g. Other Persian Colours We Breed', 'instructions' => 'Leave blank for auto-generated heading.' ),
            array( 'key' => 'field_l4p_cv_variant1_label', 'label' => 'Variant 1 — Label', 'name' => 'l4p_cv_variant1_label', 'type' => 'text', 'placeholder' => 'e.g. Golden Shaded Persian' ),
            array( 'key' => 'field_l4p_cv_variant1_url',   'label' => 'Variant 1 — URL',   'name' => 'l4p_cv_variant1_url',   'type' => 'url' ),
            array( 'key' => 'field_l4p_cv_variant2_label', 'label' => 'Variant 2 — Label', 'name' => 'l4p_cv_variant2_label', 'type' => 'text' ),
            array( 'key' => 'field_l4p_cv_variant2_url',   'label' => 'Variant 2 — URL',   'name' => 'l4p_cv_variant2_url',   'type' => 'url' ),
            array( 'key' => 'field_l4p_cv_variant3_label', 'label' => 'Variant 3 — Label', 'name' => 'l4p_cv_variant3_label', 'type' => 'text' ),
            array( 'key' => 'field_l4p_cv_variant3_url',   'label' => 'Variant 3 — URL',   'name' => 'l4p_cv_variant3_url',   'type' => 'url' ),
            array( 'key' => 'field_l4p_cv_variant4_label', 'label' => 'Variant 4 — Label', 'name' => 'l4p_cv_variant4_label', 'type' => 'text' ),
            array( 'key' => 'field_l4p_cv_variant4_url',   'label' => 'Variant 4 — URL',   'name' => 'l4p_cv_variant4_url',   'type' => 'url' ),
            array( 'key' => 'field_l4p_cv_variant5_label', 'label' => 'Variant 5 — Label', 'name' => 'l4p_cv_variant5_label', 'type' => 'text' ),
            array( 'key' => 'field_l4p_cv_variant5_url',   'label' => 'Variant 5 — URL',   'name' => 'l4p_cv_variant5_url',   'type' => 'url' ),
            array( 'key' => 'field_l4p_cv_variant6_label', 'label' => 'Variant 6 — Label', 'name' => 'l4p_cv_variant6_label', 'type' => 'text' ),
            array( 'key' => 'field_l4p_cv_variant6_url',   'label' => 'Variant 6 — URL',   'name' => 'l4p_cv_variant6_url',   'type' => 'url' ),
            array( 'key' => 'field_l4p_cv_variant7_label', 'label' => 'Variant 7 — Label', 'name' => 'l4p_cv_variant7_label', 'type' => 'text' ),
            array( 'key' => 'field_l4p_cv_variant7_url',   'label' => 'Variant 7 — URL',   'name' => 'l4p_cv_variant7_url',   'type' => 'url' ),
            array( 'key' => 'field_l4p_cv_variant8_label', 'label' => 'Variant 8 — Label', 'name' => 'l4p_cv_variant8_label', 'type' => 'text' ),
            array( 'key' => 'field_l4p_cv_variant8_url',   'label' => 'Variant 8 — URL',   'name' => 'l4p_cv_variant8_url',   'type' => 'url' ),

            /* ---- STANDARDS ---- */
            array( 'key' => 'field_l4p_cv_tab_standards', 'label' => 'Breeding Standards', 'name' => '', 'type' => 'tab' ),
            array( 'key' => 'field_l4p_cv_standards_eyebrow', 'label' => 'Section Eyebrow', 'name' => 'l4p_cv_standards_eyebrow', 'type' => 'text', 'default_value' => 'Our Standards' ),
            array( 'key' => 'field_l4p_cv_standards_heading', 'label' => 'Section Heading', 'name' => 'l4p_cv_standards_heading', 'type' => 'text', 'default_value' => 'What Every Kitten Comes With' ),
            array( 'key' => 'field_l4p_cv_std1_title', 'label' => 'Standard 1 — Title', 'name' => 'l4p_cv_std1_title', 'type' => 'text', 'default_value' => 'PKD & HCM Tested', 'instructions' => 'Leave blank to hide.' ),
            array( 'key' => 'field_l4p_cv_std1_text',  'label' => 'Standard 1 — Text',  'name' => 'l4p_cv_std1_text',  'type' => 'textarea', 'rows' => 2, 'default_value' => 'All breeding cats DNA-screened for Polycystic Kidney Disease and assessed for heart conditions before inclusion in our programme.' ),
            array( 'key' => 'field_l4p_cv_std2_title', 'label' => 'Standard 2 — Title', 'name' => 'l4p_cv_std2_title', 'type' => 'text', 'default_value' => 'Full Vet Examination' ),
            array( 'key' => 'field_l4p_cv_std2_text',  'label' => 'Standard 2 — Text',  'name' => 'l4p_cv_std2_text',  'type' => 'textarea', 'rows' => 2, 'default_value' => 'Every kitten receives a comprehensive veterinary examination before leaving — documentation provided.' ),
            array( 'key' => 'field_l4p_cv_std3_title', 'label' => 'Standard 3 — Title', 'name' => 'l4p_cv_std3_title', 'type' => 'text', 'default_value' => 'Age-Appropriate Vaccinations' ),
            array( 'key' => 'field_l4p_cv_std3_text',  'label' => 'Standard 3 — Text',  'name' => 'l4p_cv_std3_text',  'type' => 'textarea', 'rows' => 2, 'default_value' => 'Vaccinated in line with current veterinary guidelines. Full records accompany every kitten.' ),
            array( 'key' => 'field_l4p_cv_std4_title', 'label' => 'Standard 4 — Title', 'name' => 'l4p_cv_std4_title', 'type' => 'text', 'default_value' => 'Home-Raised from Birth' ),
            array( 'key' => 'field_l4p_cv_std4_text',  'label' => 'Standard 4 — Text',  'name' => 'l4p_cv_std4_text',  'type' => 'textarea', 'rows' => 2, 'default_value' => 'No cages. Kittens are raised in a real home, handled daily, and exposed to normal household sounds and activity from day one.' ),
            array( 'key' => 'field_l4p_cv_std5_title', 'label' => 'Standard 5 — Title', 'name' => 'l4p_cv_std5_title', 'type' => 'text', 'default_value' => 'Microchipped' ),
            array( 'key' => 'field_l4p_cv_std5_text',  'label' => 'Standard 5 — Text',  'name' => 'l4p_cv_std5_text',  'type' => 'textarea', 'rows' => 2, 'default_value' => 'All kittens are microchipped for permanent identification before rehoming.' ),
            array( 'key' => 'field_l4p_cv_std6_title', 'label' => 'Standard 6 — Title', 'name' => 'l4p_cv_std6_title', 'type' => 'text', 'default_value' => 'Pedigree Documentation' ),
            array( 'key' => 'field_l4p_cv_std6_text',  'label' => 'Standard 6 — Text',  'name' => 'l4p_cv_std6_text',  'type' => 'textarea', 'rows' => 2, 'default_value' => 'Registration papers available for kittens from registered lines.' ),

            /* ---- FAQ ---- */
            array( 'key' => 'field_l4p_cv_tab_faq', 'label' => 'FAQ', 'name' => '', 'type' => 'tab', 'instructions' => 'Leave a question blank to skip that slot.' ),
            array( 'key' => 'field_l4p_cv_faq1_q', 'label' => 'FAQ 1 — Question', 'name' => 'l4p_cv_faq1_q', 'type' => 'text' ),
            array( 'key' => 'field_l4p_cv_faq1_a', 'label' => 'FAQ 1 — Answer',   'name' => 'l4p_cv_faq1_a', 'type' => 'textarea', 'rows' => 3 ),
            array( 'key' => 'field_l4p_cv_faq2_q', 'label' => 'FAQ 2 — Question', 'name' => 'l4p_cv_faq2_q', 'type' => 'text' ),
            array( 'key' => 'field_l4p_cv_faq2_a', 'label' => 'FAQ 2 — Answer',   'name' => 'l4p_cv_faq2_a', 'type' => 'textarea', 'rows' => 3 ),
            array( 'key' => 'field_l4p_cv_faq3_q', 'label' => 'FAQ 3 — Question', 'name' => 'l4p_cv_faq3_q', 'type' => 'text' ),
            array( 'key' => 'field_l4p_cv_faq3_a', 'label' => 'FAQ 3 — Answer',   'name' => 'l4p_cv_faq3_a', 'type' => 'textarea', 'rows' => 3 ),
            array( 'key' => 'field_l4p_cv_faq4_q', 'label' => 'FAQ 4 — Question', 'name' => 'l4p_cv_faq4_q', 'type' => 'text' ),
            array( 'key' => 'field_l4p_cv_faq4_a', 'label' => 'FAQ 4 — Answer',   'name' => 'l4p_cv_faq4_a', 'type' => 'textarea', 'rows' => 3 ),
            array( 'key' => 'field_l4p_cv_faq5_q', 'label' => 'FAQ 5 — Question', 'name' => 'l4p_cv_faq5_q', 'type' => 'text' ),
            array( 'key' => 'field_l4p_cv_faq5_a', 'label' => 'FAQ 5 — Answer',   'name' => 'l4p_cv_faq5_a', 'type' => 'textarea', 'rows' => 3 ),
            array( 'key' => 'field_l4p_cv_faq6_q', 'label' => 'FAQ 6 — Question', 'name' => 'l4p_cv_faq6_q', 'type' => 'text' ),
            array( 'key' => 'field_l4p_cv_faq6_a', 'label' => 'FAQ 6 — Answer',   'name' => 'l4p_cv_faq6_a', 'type' => 'textarea', 'rows' => 3 ),

            /* ---- CTA ---- */
            array( 'key' => 'field_l4p_cv_tab_cta', 'label' => 'CTA Section', 'name' => '', 'type' => 'tab' ),
            array( 'key' => 'field_l4p_cv_cta_eyebrow',       'label' => 'CTA Eyebrow',       'name' => 'l4p_cv_cta_eyebrow',       'type' => 'text',     'default_value' => 'Find Your Kitten' ),
            array( 'key' => 'field_l4p_cv_cta_heading',       'label' => 'CTA Heading',       'name' => 'l4p_cv_cta_heading',       'type' => 'text' ),
            array( 'key' => 'field_l4p_cv_cta_body',          'label' => 'CTA Body',          'name' => 'l4p_cv_cta_body',          'type' => 'textarea', 'rows' => 2, 'default_value' => "Browse current availability or join our waitlist — and we'll be in touch when the right kitten is ready." ),
            array( 'key' => 'field_l4p_cv_cta_primary_url',   'label' => 'CTA Primary URL',   'name' => 'l4p_cv_cta_primary_url',   'type' => 'url',      'default_value' => '/kittens-for-sale/' ),
            array( 'key' => 'field_l4p_cv_cta_secondary_url', 'label' => 'CTA Secondary URL', 'name' => 'l4p_cv_cta_secondary_url', 'type' => 'url',      'default_value' => '/contact/' ),

        ),
        'location'        => array( array( array( 'param' => 'page_template', 'operator' => '==', 'value' => 'page-colour.php' ) ) ),
        'menu_order'      => 0,
        'position'        => 'normal',
        'style'           => 'default',
        'label_placement' => 'top',
        'active'          => true,
    ) );

}

/* ============================================================
   4. HELPER FUNCTIONS
   ============================================================ */

function l4p_header() {
    $current_url = trailingslashit( get_permalink() );

    // ── Colour pages data ────────────────────────────────────────
    // Add colour entries as you build each page.
    // Empty 'colours' array = shows "coming soon" in the panel.
    $colour_breeds = array(
        array(
            'label'   => 'Persian',
            'url'     => home_url( '/persian-kittens-for-sale/' ),
            'colours' => array(
                array( 'label' => 'White Persian',     'url' => home_url( '/persian-kittens-for-sale/white-persian-kittens/' ) )
            ),
        ),
        array(
            'label'   => 'Himalayan',
            'url'     => home_url( '/himalayan-kittens-for-sale/' ),
            'colours' => array(), // Add Himalayan colour pages here when ready
        ),
        array(
            'label'   => 'Exotic Shorthair',
            'url'     => home_url( '/exotic-shorthair-kittens-for-sale/' ),
            'colours' => array(), // Add Exotic Shorthair colour pages here when ready
        ),
    );

    // ── Flat nav items ───────────────────────────────────────────
    $flat_items = array(
        'Kittens for Sale' => home_url( '/kittens-for-sale/' ),
        'Himalayan'        => home_url( '/himalayan-kittens-for-sale/' ),
        'Exotic Shorthair' => home_url( '/exotic-shorthair-kittens-for-sale/' ),
        'Persian'          => home_url( '/persian-kittens-for-sale/' ),
        'About'            => home_url( '/about/' ),
        'Blog'             => home_url( '/blog/' ),
    );
    ?>
    <header class="l4p-header" role="banner">
        <div class="l4p-header-inner">
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="l4p-logo" aria-label="<?php bloginfo( 'name' ); ?> Home">
                A <span>Love</span> 4 Paws
            </a>

            <nav class="l4p-nav-desktop" aria-label="Main navigation">
                <ul class="l4p-nav" role="list">
                    <?php foreach ( $flat_items as $label => $url ) : ?>
                        <li><a href="<?php echo esc_url( $url ); ?>" <?php echo trailingslashit( $url ) === $current_url ? 'aria-current="page"' : ''; ?>><?php echo esc_html( $label ); ?></a></li>
                    <?php endforeach; ?>
                    <li class="l4p-has-colours">
                        <button class="l4p-colours-toggle" aria-expanded="false" aria-controls="l4p-mega-panel">
                            Kitten Colours
                            <svg class="l4p-colours-chevron" viewBox="0 0 10 6" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M1 1l4 4 4-4"/></svg>
                        </button>
                    </li>
                </ul>
            </nav>

            <div class="l4p-header-cta">
                <button class="l4p-nav-toggle" aria-expanded="false" aria-controls="l4p-mobile-nav" aria-label="Toggle navigation"><?php l4p_icon_menu(); ?></button>
            </div>
        </div>

        <?php // ── Desktop mega panel — full header width ── ?>
        <div id="l4p-mega-panel" class="l4p-mega-panel" role="region" aria-label="Kitten colours" hidden>
            <div class="l4p-mega-inner">
                <?php foreach ( $colour_breeds as $breed ) : ?>
                    <div class="l4p-mega-col">
                        <p class="l4p-mega-breed-heading<?php echo empty( $breed['colours'] ) ? ' l4p-mega-breed-muted' : ''; ?>">
                            <?php echo esc_html( $breed['label'] ); ?>
                        </p>
                        <?php if ( ! empty( $breed['colours'] ) ) : ?>
                            <ul class="l4p-mega-links" role="list">
                                <?php foreach ( $breed['colours'] as $colour ) : ?>
                                    <li>
                                        <a href="<?php echo esc_url( $colour['url'] ); ?>"
                                           <?php echo trailingslashit( $colour['url'] ) === $current_url ? 'aria-current="page"' : ''; ?>>
                                            <?php echo esc_html( $colour['label'] ); ?>
                                        </a>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php else : ?>
                            <p class="l4p-mega-soon">Colour pages coming soon</p>
                        <?php endif; ?>
                        <a href="<?php echo esc_url( $breed['url'] ); ?>" class="l4p-mega-all">
                            All <?php echo esc_html( $breed['label'] ); ?> kittens
                            <svg viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M2 6h8M6 2l4 4-4 4"/></svg>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </header>

    <?php // ── Mobile push-down nav ── ?>
    <nav id="l4p-mobile-nav" class="l4p-mobile-nav" aria-label="Mobile navigation" aria-hidden="true">
        <ul role="list">
            <?php foreach ( $flat_items as $label => $url ) : ?>
                <li><a href="<?php echo esc_url( $url ); ?>" <?php echo trailingslashit( $url ) === $current_url ? 'aria-current="page"' : ''; ?>><?php echo esc_html( $label ); ?></a></li>
            <?php endforeach; ?>
            <li class="l4p-mob-colours-item">
                <button class="l4p-mob-colours-toggle" aria-expanded="false">
                    Kitten Colours
                    <svg viewBox="0 0 10 6" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M1 1l4 4 4-4"/></svg>
                </button>
                <div class="l4p-mob-colours-panel" hidden>
                    <?php foreach ( $colour_breeds as $breed ) : ?>
                        <div class="l4p-mob-breed-section">
                            <p class="l4p-mob-breed-title<?php echo empty( $breed['colours'] ) ? ' l4p-mob-breed-muted' : ''; ?>">
                                <?php echo esc_html( $breed['label'] ); ?>
                            </p>
                            <ul role="list">
                                <li><a href="<?php echo esc_url( $breed['url'] ); ?>" class="l4p-mob-all">All <?php echo esc_html( $breed['label'] ); ?> kittens</a></li>
                                <?php if ( ! empty( $breed['colours'] ) ) : ?>
                                    <?php foreach ( $breed['colours'] as $colour ) : ?>
                                        <li><a href="<?php echo esc_url( $colour['url'] ); ?>"><?php echo esc_html( $colour['label'] ); ?></a></li>
                                    <?php endforeach; ?>
                                <?php else : ?>
                                    <li><span class="l4p-mob-soon">Colour pages coming soon</span></li>
                                <?php endif; ?>
                            </ul>
                        </div>
                    <?php endforeach; ?>
                </div>
            </li>
        </ul>
    </nav>
        <div class="l4p-mega-backdrop" aria-hidden="true"></div>
    <?php
}

function l4p_breadcrumb() { ?>
    <nav aria-label="Breadcrumb" class="l4p-breadcrumb">
        <div class="l4p-container">
            <?php if ( function_exists( 'yoast_breadcrumb' ) ) {
                yoast_breadcrumb( '<div class="yoast-breadcrumb">', '</div>' );
            } else {
                echo '<a href="' . esc_url( home_url( '/' ) ) . '">Home</a> &rsaquo; ' . esc_html( get_the_title() );
            } ?>
        </div>
    </nav>
    <?php
}

function l4p_footer() { ?>
    <footer class="l4p-footer" role="contentinfo">
        <div class="l4p-container">
            <div class="l4p-footer-grid">
                <div class="l4p-footer-brand">
    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="l4p-logo">A <span>Love</span> 4 Paws</a>
    <p>Specialist breeders of Himalayan, Exotic Shorthair, Persian, and Himalayan Munchkin kittens Based in South Bend, Indiana. Shipping kittens to families across the United States.</p>
    <?php
    $socials = array(
        'facebook'  => array( 'label' => 'Facebook',  'icon' => 'l4p_icon_facebook' ),
        'instagram' => array( 'label' => 'Instagram', 'icon' => 'l4p_icon_instagram' ),
        'tiktok'    => array( 'label' => 'TikTok',    'icon' => 'l4p_icon_tiktok' ),
        'youtube'   => array( 'label' => 'YouTube',   'icon' => 'l4p_icon_youtube' ),
        'pinterest'  => array( 'label' => 'Pinterest',  'icon' => 'l4p_icon_pinterest' ),
    );
    $has_social = false;
    foreach ( $socials as $key => $s ) {
        if ( get_theme_mod( "l4p_social_{$key}" ) ) { $has_social = true; break; }
    }
    if ( $has_social ) : ?>
        <ul class="l4p-footer-social" role="list" aria-label="Follow us on social media">
            <?php foreach ( $socials as $key => $s ) :
                $url = get_theme_mod( "l4p_social_{$key}", '' );
                if ( ! $url ) continue; ?>
                <li>
                    <a href="<?php echo esc_url( $url ); ?>"
                       target="_blank"
                       rel="noopener noreferrer"
                       aria-label="<?php echo esc_attr( 'Follow us on ' . $s['label'] ); ?>">
                        <?php call_user_func( $s['icon'] ); ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</div>
                <div>
                    <p class="l4p-footer-col-title">Breeds</p>
                    <ul class="l4p-footer-links" role="list">
                        <li><a href="<?php echo esc_url( home_url( '/himalayan-kittens-for-sale/' ) ); ?>">Himalayan</a></li>
                        <li><a href="<?php echo esc_url( home_url( '/exotic-shorthair-kittens-for-sale/' ) ); ?>">Exotic Shorthair</a></li>
                        <li><a href="<?php echo esc_url( home_url( '/persian-kittens-for-sale/' ) ); ?>">Persian</a></li>
                        <li><a href="<?php echo esc_url( home_url( '/kittens-for-sale/' ) ); ?>">All Kittens</a></li>
                    </ul>
                </div>
                <div>
                    <p class="l4p-footer-col-title">Information</p>
                    <ul class="l4p-footer-links" role="list">
                        <li><a href="<?php echo esc_url( home_url( '/about/' ) ); ?>">About Us</a></li>
                        <li><a href="<?php echo esc_url( home_url( '/tips-for-adopting-a-cat/' ) ); ?>">Adoption Tips</a></li>
                        <li><a href="<?php echo esc_url( home_url( '/cat-care/' ) ); ?>">Cat Care</a></li>
                        <li><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Contact</a></li>
                    </ul>
                </div>
                <div>
                    <p class="l4p-footer-col-title">Listings</p>
                    <ul class="l4p-footer-links" role="list">
                        <li><a href="<?php echo esc_url( home_url( '/shop/' ) ); ?>">Available Kittens</a></li>
                        <li><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Join Waitlist</a></li>
                    </ul>
                </div>
            </div>
            <div class="l4p-footer-bottom">
                <p class="l4p-footer-legal">&copy; <?php echo date( 'Y' ); ?> <?php bloginfo( 'name' ); ?>. All rights reserved.</p>
                <p class="l4p-footer-legal">
                    <a href="<?php echo esc_url( home_url( '/privacy-policy/' ) ); ?>">Privacy Policy</a> &nbsp;&middot;&nbsp;
                    <a href="<?php echo esc_url( home_url( '/sitemap.xml' ) ); ?>">Sitemap</a>
                </p>
            </div>
        </div>
    </footer>
    <?php
}

function l4p_cta_section( $prefix = 'l4p_cta' ) {
    $eyebrow       = get_field( $prefix . '_eyebrow' )       ?: 'Find Your Kitten';
    $heading       = get_field( $prefix . '_heading' )       ?: 'Ready to Find Your Kitten?';
    $body          = get_field( $prefix . '_body' )          ?: 'Browse current availability or join our waitlist.';
    $primary_url   = get_field( $prefix . '_primary_url' )   ?: home_url( '/shop/' );
    $secondary_url = get_field( $prefix . '_secondary_url' ) ?: home_url( '/contact/' );
    ?>
    <section class="l4p-cta" aria-labelledby="l4p-cta-heading">
        <div class="l4p-container">
            <div class="l4p-cta-inner">
                <div class="l4p-cta-text">
                    <p class="l4p-eyebrow"><?php echo esc_html( $eyebrow ); ?></p>
                    <h2 class="l4p-section-heading" id="l4p-cta-heading"><?php echo esc_html( $heading ); ?></h2>
                    <p class="l4p-body-text"><?php echo esc_html( $body ); ?></p>
                </div>
                <div class="l4p-cta-actions">
                    <a href="<?php echo esc_url( $primary_url ); ?>" class="l4p-btn l4p-btn-ivory" target="_blank" rel="noopener noreferrer">See Available Kittens <?php l4p_icon_arrow(); ?></a>
                    <a href="<?php echo esc_url( $secondary_url ); ?>" class="l4p-btn l4p-btn-ghost">Join the Waitlist</a>
                </div>
            </div>
        </div>
    </section>
    <?php
}


/**
 * Render a small featured kittens grid for the homepage.
 * Shows up to $limit available kittens, newest first.
 */
function l4p_homepage_kittens_grid( $limit = 3 ) {
    if ( ! class_exists( 'WooCommerce' ) ) return;

    $query = new WP_Query( [
        'post_type'      => 'product',
        'post_status'    => 'publish',
        'posts_per_page' => $limit,
        'orderby'        => 'date',
        'order'          => 'DESC',
        'meta_query'     => [ [
            'key'     => 'l4p_status',
            'value'   => 'available',
            'compare' => '=',
        ] ],
    ] );

    if ( ! $query->have_posts() ) return;
    ?>
    <div class="l4p-kitten-grid" role="list">
        <?php while ( $query->have_posts() ) : $query->the_post();
            global $product;
            $product = wc_get_product( get_the_ID() );
            if ( ! $product ) continue;
        ?>
            <div role="listitem">
                <?php get_template_part( 'template-parts/kitten-card' ); ?>
            </div>
        <?php endwhile; wp_reset_postdata(); ?>
    </div>
    <div style="margin-top:1.75rem;text-align:center;">
        <a href="<?php echo esc_url( home_url( '/kittens-for-sale/' ) ); ?>"
           class="l4p-btn l4p-btn-outline">
            View All Available Kittens
            <?php l4p_icon_arrow(); ?>
        </a>
    </div>
    <?php
}



function l4p_faq_item( $index, $question, $answer ) {
    $id = 'l4p-faq-' . absint( $index );
    ?>
    <div class="l4p-faq-item" role="listitem">
        <button class="l4p-faq-trigger" aria-expanded="false" aria-controls="<?php echo esc_attr( $id ); ?>">
            <?php echo esc_html( $question ); ?>
            <span class="l4p-faq-icon" aria-hidden="true"><svg viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M6 2v8M2 6h8"/></svg></span>
        </button>
        <div class="l4p-faq-body" id="<?php echo esc_attr( $id ); ?>" role="region">
            <div class="l4p-faq-body-inner"><p><?php echo wp_kses_post( $answer ); ?></p></div>
        </div>
    </div>
    <?php
}

function l4p_checklist_item( $title, $subtitle = '' ) { ?>
    <div class="l4p-checklist-item" role="listitem">
        <div class="l4p-check-icon" aria-hidden="true"><svg viewBox="0 0 10 10" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M2 5l2.5 2.5L8 2.5"/></svg></div>
        <div class="l4p-checklist-text">
            <strong><?php echo esc_html( $title ); ?></strong>
            <?php if ( $subtitle ) : ?><span><?php echo esc_html( $subtitle ); ?></span><?php endif; ?>
        </div>
    </div>
    <?php
}

function l4p_step_item( $title, $text ) { ?>
    <li class="l4p-step">
        <span class="l4p-step-num"></span>
        <div class="l4p-step-body">
            <h3><?php echo esc_html( $title ); ?></h3>
            <p><?php echo esc_html( $text ); ?></p>
        </div>
    </li>
    <?php
}

/* ============================================================
   5. SVG ICONS
   ============================================================ */
function l4p_icon_arrow() { echo '<svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true" focusable="false"><path d="M3 8h10M9 4l4 4-4 4"/></svg>'; }
function l4p_icon_check() { echo '<svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true" focusable="false"><path d="M3 8l3.5 3.5L13 4"/></svg>'; }
function l4p_icon_menu()  { echo '<svg width="22" height="22" viewBox="0 0 22 22" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true" focusable="false"><path d="M3 6h16M3 11h16M3 16h16"/></svg>'; }
function l4p_icon_star()  { echo '<svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true" focusable="false"><path d="M8 1l1.9 3.8L14 5.8l-3 2.9.7 4.1L8 10.8l-3.7 1.9.7-4.1-3-2.9 4.1-.6L8 1z"/></svg>'; }
function l4p_icon_facebook() {
    echo '<svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false"><path d="M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z"/></svg>';
}
function l4p_icon_instagram() {
    echo '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="0.75" fill="currentColor" stroke="none"/></svg>';
}
function l4p_icon_tiktok() {
    echo '<svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false"><path d="M19.59 6.69a4.83 4.83 0 01-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 01-2.88 2.5 2.89 2.89 0 01-2.89-2.89 2.89 2.89 0 012.89-2.89c.28 0 .54.04.79.1V9.01a6.33 6.33 0 00-.79-.05 6.34 6.34 0 00-6.34 6.34 6.34 6.34 0 006.34 6.34 6.34 6.34 0 006.33-6.34V8.69a8.18 8.18 0 004.78 1.52V6.76a4.85 4.85 0 01-1.01-.07z"/></svg>';
}
function l4p_icon_youtube() {
    echo '<svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false"><path d="M22.54 6.42a2.78 2.78 0 00-1.95-1.96C18.88 4 12 4 12 4s-6.88 0-8.59.46a2.78 2.78 0 00-1.95 1.96A29 29 0 001 12a29 29 0 00.46 5.58A2.78 2.78 0 003.41 19.6C5.12 20 12 20 12 20s6.88 0 8.59-.46a2.78 2.78 0 001.95-1.95A29 29 0 0023 12a29 29 0 00-.46-5.58zM9.75 15.02V8.98L15.5 12l-5.75 3.02z"/></svg>';
}
function l4p_icon_pinterest() {
    echo '<svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false"><path d="M12 2C6.48 2 2 6.48 2 12c0 4.24 2.65 7.86 6.39 9.29-.09-.78-.17-1.98.04-2.83.18-.77 1.22-5.17 1.22-5.17s-.31-.62-.31-1.55c0-1.45.84-2.54 1.89-2.54.89 0 1.32.67 1.32 1.47 0 .9-.57 2.24-.87 3.49-.25 1.04.52 1.89 1.54 1.89 1.85 0 3.28-1.95 3.28-4.76 0-2.49-1.79-4.23-4.34-4.23-2.96 0-4.69 2.22-4.69 4.51 0 .89.34 1.85.77 2.37.08.1.09.19.07.29-.08.32-.25 1.04-.28 1.19-.04.19-.14.23-.32.14-1.25-.58-2.03-2.42-2.03-3.89 0-3.15 2.29-6.05 6.61-6.05 3.47 0 6.16 2.47 6.16 5.77 0 3.45-2.17 6.22-5.19 6.22-1.01 0-1.97-.53-2.3-1.15l-.62 2.33c-.23.87-.84 1.96-1.25 2.62.94.29 1.94.45 2.97.45 5.52 0 10-4.48 10-10S17.52 2 12 2z"/></svg>';
}

/* ============================================================
   6. GLOBAL HEADER & FOOTER
   Replace GeneratePress defaults on every page sitewide.
   ============================================================ */
add_action( 'wp', 'l4p_replace_gp_header_footer' );

function l4p_replace_gp_header_footer() {

    // Remove GP's header and footer everywhere
    remove_action( 'generate_header',        'generate_construct_header' );
    remove_action( 'generate_footer',        'generate_construct_footer' );
    remove_action( 'generate_before_header', 'generate_do_skip_link', 2 );
    remove_action( 'generate_before_header', 'generate_do_mobile_menu_search_icon', 10 );

    // Inject our header into GP's header slot
    add_action( 'generate_header', 'l4p_header' );

    // Inject our footer into GP's footer slot
    add_action( 'generate_footer', 'l4p_footer' );
}

/* ============================================================
   7. YOAST CONFIG
   ============================================================ */
add_filter( 'wpseo_breadcrumb_output_wrapper', function() { return 'nav'; } );
add_filter( 'wpseo_breadcrumb_separator',      function() { return '›'; } );




/* ============================================================
   SCHEMA MARKUP — JSON-LD
   FAQPage on breed + editorial pages
   Organization on homepage
   ============================================================ */
add_action( 'wp_head', 'l4p_output_schema', 5 );

function l4p_output_schema() {

    if ( ! is_singular( 'page' ) ) return;

    $template = get_page_template_slug();
    $schemas  = [];

    /* ── FAQPage schema — breed pages ── */
    if ( $template === 'page-breed.php' ) {

        $faqs = [];
        for ( $i = 1; $i <= 6; $i++ ) {
            $q = get_field( "l4p_faq{$i}_q" );
            $a = get_field( "l4p_faq{$i}_a" );
            if ( $q && $a ) {
                $faqs[] = [
                    '@type'          => 'Question',
                    'name'           => wp_strip_all_tags( $q ),
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text'  => wp_strip_all_tags( $a ),
                    ],
                ];
            }
        }

        if ( $faqs ) {
            $schemas[] = [
                '@context'   => 'https://schema.org',
                '@type'      => 'FAQPage',
                'mainEntity' => $faqs,
            ];
        }
    }
    
    
    /* ── FAQPage schema — colour variant pages ── */
    if ( $template === 'page-colour.php' ) {

        $faqs = [];
        for ( $i = 1; $i <= 6; $i++ ) {
            $q = get_field( "l4p_cv_faq{$i}_q" );
            $a = get_field( "l4p_cv_faq{$i}_a" );
            if ( $q && $a ) {
                $faqs[] = [
                    '@type'          => 'Question',
                    'name'           => wp_strip_all_tags( $q ),
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text'  => wp_strip_all_tags( $a ),
                    ],
                ];
            }
        }

        if ( $faqs ) {
            $schemas[] = [
                '@context'   => 'https://schema.org',
                '@type'      => 'FAQPage',
                'mainEntity' => $faqs,
            ];
        }
    }
    

    /* ── FAQPage schema — editorial pages ── */
    if ( $template === 'page-editorial.php' ) {

        $faqs = [];
        for ( $i = 1; $i <= 6; $i++ ) {
            $q = get_field( "l4p_ed_faq{$i}_q" );
            $a = get_field( "l4p_ed_faq{$i}_a" );
            if ( $q && $a ) {
                $faqs[] = [
                    '@type'          => 'Question',
                    'name'           => wp_strip_all_tags( $q ),
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text'  => wp_strip_all_tags( $a ),
                    ],
                ];
            }
        }

        if ( $faqs ) {
            $schemas[] = [
                '@context'   => 'https://schema.org',
                '@type'      => 'FAQPage',
                'mainEntity' => $faqs,
            ];
        }
    }

    /* ── Organization schema — homepage only ── */
    if ( is_front_page() ) {
        $schemas[] = [
            '@context' => 'https://schema.org',
            '@type'    => 'Organization',
            'name'     => get_bloginfo( 'name' ),
            'url'      => home_url( '/' ),
            'logo'     => [
                '@type' => 'ImageObject',
                'url'   => get_site_icon_url( 512 ),
            ],
            'description' => 'Specialist breeders of Himalayan, Exotic Shorthair, Persian, and Himalayan Munchkin kittens Based in South Bend, Indiana. Shipping kittens to families across the United States.',
            'areaServed'  => 'US',
        ];
    }

    /* ── Output ── */
    foreach ( $schemas as $schema ) {
        echo '<script type="application/ld+json">' . "\n";
        echo wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT );
        echo "\n" . '</script>' . "\n";
    }
}




/* ============================================================
   WOOCOMMERCE — LISTING ENGINE
   ============================================================ */

/* ── 1. Declare WooCommerce support ── */
add_action( 'after_setup_theme', 'l4p_wc_setup' );

function l4p_wc_setup() {
    add_theme_support( 'woocommerce', [
        'thumbnail_image_width' => 600,
        'single_image_width'    => 900,
        'product_grid'          => [
            'default_rows'    => 4,
            'min_rows'        => 1,
            'default_columns' => 3,
            'min_columns'     => 1,
            'max_columns'     => 4,
        ],
    ] );
    add_theme_support( 'wc-product-gallery-zoom' );
    add_theme_support( 'wc-product-gallery-lightbox' );
    add_theme_support( 'wc-product-gallery-slider' );

    // Kitten image sizes
    add_image_size( 'l4p-kitten-card',   600, 450, true );  // 4:3 card thumbnail
    add_image_size( 'l4p-kitten-single', 900, 675, true );  // 4:3 single product LCP
}

/* ── 2. Conditional asset loading — performance critical ── */
add_action( 'wp_enqueue_scripts', 'l4p_wc_assets', 20 );

function l4p_wc_assets() {

    if ( ! function_exists( 'is_woocommerce' ) ) return;

    $is_wc_page = is_woocommerce() || is_cart() || is_checkout() || is_account_page();

    // Dequeue all WC styles on non-WC pages
    if ( ! $is_wc_page ) {
        wp_dequeue_style( 'woocommerce-general' );
        wp_dequeue_style( 'woocommerce-layout' );
        wp_dequeue_style( 'woocommerce-smallscreen' );
        wp_dequeue_style( 'wc-blocks-style' );
        wp_dequeue_style( 'wc-blocks-vendors-style' );
    }

    // Load our listing CSS on WC pages AND breed pages (which embed a listings grid)
    $is_breed_page = is_page_template( 'page-breed.php' ) || is_page_template( 'page-home.php' ) || is_page_template( 'page-colour.php' );

if ( $is_wc_page || $is_breed_page ) {
    $css = get_stylesheet_directory() . '/css/listings.css';
    wp_enqueue_style(
        'l4p-listings',
        get_stylesheet_directory_uri() . '/css/listings.css',
        [ 'l4p-child-style' ],
        file_exists( $css ) ? filemtime( $css ) : '1.0'
    );
}

    // Load gallery JS only on single product pages — deferred
    if ( is_product() ) {
        $js = get_stylesheet_directory() . '/js/listings.js';
        wp_enqueue_script(
            'l4p-listings-js',
            get_stylesheet_directory_uri() . '/js/listings.js',
            [],
            file_exists( $js ) ? filemtime( $js ) : '1.0',
            [ 'strategy' => 'defer', 'in_footer' => true ]
        );
    }
}

/* ── 3. Remove WC default breadcrumb (we use Yoast) ── */
add_action( 'init', function () {
    if ( function_exists( 'woocommerce_breadcrumb' ) ) {
        remove_action( 'woocommerce_before_main_content', 'woocommerce_breadcrumb', 20 );
    }
} );

/* ── 4. Custom product fields — kitten-specific data ── */
add_action( 'woocommerce_product_options_general_product_data', 'l4p_kitten_fields' );

function l4p_kitten_fields() {

    echo '<div class="options_group l4p-kitten-fields">';
    echo '<p class="form-field"><strong>' . esc_html__( 'Kitten Details', 'alove4paws-child' ) . '</strong></p>';

    woocommerce_wp_select( [
        'id'      => 'l4p_breed',
        'label'   => __( 'Breed', 'alove4paws-child' ),
        'options' => [
            ''                   => __( '— Select breed —', 'alove4paws-child' ),
            'exotic-shorthair'   => 'Exotic Shorthair',
            'himalayan'          => 'Himalayan',
            'persian'            => 'Persian',
            'himalayan-munchkin' => 'Himalayan Munchkin',
        ],
    ] );

    woocommerce_wp_select( [
        'id'      => 'l4p_gender',
        'label'   => __( 'Gender', 'alove4paws-child' ),
        'options' => [
            ''       => __( '— Select —', 'alove4paws-child' ),
            'male'   => 'Male',
            'female' => 'Female',
        ],
    ] );

    woocommerce_wp_text_input( [
        'id'          => 'l4p_coat_colour',
        'label'       => __( 'Coat Colour', 'alove4paws-child' ),
        'placeholder' => 'e.g. Seal Point, Blue Tabby',
    ] );

    woocommerce_wp_text_input( [
        'id'          => 'l4p_age_weeks',
        'label'       => __( 'Age (weeks)', 'alove4paws-child' ),
        'type'        => 'number',
        'placeholder' => '14',
        'description' => __( 'Enter age in weeks at time of listing.', 'alove4paws-child' ),
        'desc_tip'    => true,
    ] );

    woocommerce_wp_select( [
        'id'          => 'l4p_status',
        'label'       => __( 'Availability', 'alove4paws-child' ),
        'options'     => [
            'available' => 'Available',
            'reserved'  => 'Reserved',
            'adopted'   => 'Adopted',
        ],
        'description' => __( 'Controls the badge shown on the listing card.', 'alove4paws-child' ),
        'desc_tip'    => true,
    ] );

    woocommerce_wp_text_input( [
        'id'          => 'l4p_deposit_pct',
        'label'       => __( 'Deposit %', 'alove4paws-child' ),
        'type'        => 'number',
        'placeholder' => '35',
        'description' => __( 'Percentage of full price taken as reservation deposit. Default: 35.', 'alove4paws-child' ),
        'desc_tip'    => true,
        'value'       => get_post_meta( get_the_ID(), 'l4p_deposit_pct', true ) ?: '35',
    ] );

    echo '</div>';
}

/* ── 5. Save custom kitten fields ── */
add_action( 'woocommerce_process_product_meta', 'l4p_save_kitten_fields' );

function l4p_save_kitten_fields( $post_id ) {
    $fields = [ 'l4p_breed', 'l4p_gender', 'l4p_coat_colour', 'l4p_age_weeks', 'l4p_status', 'l4p_deposit_pct' ];
    foreach ( $fields as $field ) {
        if ( isset( $_POST[ $field ] ) ) {
            update_post_meta( $post_id, $field, sanitize_text_field( wp_unslash( $_POST[ $field ] ) ) );
        }
    }
}

/* ── 6. Admin columns — show breed + status at a glance ── */
add_filter( 'manage_edit-product_columns', 'l4p_kitten_admin_columns' );

function l4p_kitten_admin_columns( $columns ) {
    $new = [];
    foreach ( $columns as $key => $label ) {
        $new[ $key ] = $label;
        if ( $key === 'name' ) {
            $new['l4p_breed']  = __( 'Breed', 'alove4paws-child' );
            $new['l4p_status'] = __( 'Status', 'alove4paws-child' );
        }
    }
    return $new;
}

add_action( 'manage_product_posts_custom_column', 'l4p_kitten_admin_column_values', 10, 2 );

function l4p_kitten_admin_column_values( $column, $post_id ) {
    if ( $column === 'l4p_breed' ) {
        $breed = get_post_meta( $post_id, 'l4p_breed', true );
        echo esc_html( ucwords( str_replace( '-', ' ', $breed ) ) ?: '—' );
    }
    if ( $column === 'l4p_status' ) {
        $status = get_post_meta( $post_id, 'l4p_status', true ) ?: 'available';
        $colours = [ 'available' => '#166534', 'reserved' => '#92400e', 'adopted' => '#1e40af' ];
        $bg      = [ 'available' => '#dcfce7', 'reserved' => '#fef3c7', 'adopted' => '#dbeafe' ];
        printf(
            '<span style="background:%s;color:%s;padding:2px 8px;border-radius:99px;font-size:11px;font-weight:600;">%s</span>',
            esc_attr( $bg[ $status ] ?? '#f3f4f6' ),
            esc_attr( $colours[ $status ] ?? '#374151' ),
            esc_html( ucfirst( $status ) )
        );
    }
}

/* ── 7. Deposit / full payment logic ── */

// Capture payment type selection from single product page
add_filter( 'woocommerce_add_cart_item_data', 'l4p_capture_payment_type', 10, 3 );

function l4p_capture_payment_type( $cart_item_data, $product_id, $variation_id ) {
    $type = isset( $_POST['l4p_payment_type'] ) ? sanitize_key( $_POST['l4p_payment_type'] ) : '';
    if ( in_array( $type, [ 'deposit', 'full' ], true ) ) {
        $cart_item_data['l4p_payment_type'] = $type;
    }
    return $cart_item_data;
}

// Adjust price in cart based on deposit selection
add_action( 'woocommerce_before_calculate_totals', 'l4p_adjust_deposit_price', 10, 1 );

function l4p_adjust_deposit_price( $cart ) {
    if ( is_admin() && ! defined( 'DOING_AJAX' ) ) return;
    foreach ( $cart->get_cart() as $item ) {
        if ( ! isset( $item['l4p_payment_type'] ) || $item['l4p_payment_type'] !== 'deposit' ) continue;
        $product_id  = $item['product_id'];
        $full_price  = floatval( $item['data']->get_regular_price() );
        $deposit_pct = floatval( get_post_meta( $product_id, 'l4p_deposit_pct', true ) ?: 35 );
        $item['data']->set_price( round( $full_price * ( $deposit_pct / 100 ), 2 ) );
    }
}

// Show payment type label in cart and order
add_filter( 'woocommerce_get_item_data', 'l4p_show_payment_type_label', 10, 2 );

function l4p_show_payment_type_label( $item_data, $cart_item ) {
    if ( isset( $cart_item['l4p_payment_type'] ) ) {
        $item_data[] = [
            'name'  => __( 'Payment Type', 'alove4paws-child' ),
            'value' => $cart_item['l4p_payment_type'] === 'deposit'
                ? __( 'Reservation Deposit', 'alove4paws-child' )
                : __( 'Full Adoption Fee', 'alove4paws-child' ),
        ];
    }
    return $item_data;
}

// Save payment type to order line item
add_action( 'woocommerce_checkout_create_order_line_item', 'l4p_save_payment_type_to_order', 10, 4 );

function l4p_save_payment_type_to_order( $item, $cart_item_key, $values, $order ) {
    if ( isset( $values['l4p_payment_type'] ) ) {
        $type   = $values['l4p_payment_type'];
        $label  = $type === 'deposit' ? 'Reservation Deposit' : 'Full Adoption Fee';
        $item->add_meta_data( 'Payment Type', $label, true );

        if ( $type === 'deposit' ) {
            $product_id  = $values['product_id'];
            $full_price  = floatval( wc_get_product( $product_id )->get_regular_price() );
            $deposit_pct = floatval( get_post_meta( $product_id, 'l4p_deposit_pct', true ) ?: 35 );
            $deposit     = round( $full_price * ( $deposit_pct / 100 ), 2 );
            $balance     = round( $full_price - $deposit, 2 );
            $item->add_meta_data( 'Balance Due', '$' . number_format( $balance, 2 ), true );
        }
    }
}

/* ── 8. Auto-update availability status after purchase ── */
add_action( 'woocommerce_payment_complete', 'l4p_mark_kitten_reserved' );
add_action( 'woocommerce_order_status_processing', 'l4p_mark_kitten_reserved' );
add_action( 'woocommerce_order_status_on-hold',     'l4p_mark_kitten_reserved' ); // BACS goes on-hold


function l4p_mark_kitten_reserved( $order_id ) {
    $order = wc_get_order( $order_id );
    if ( ! $order ) return;
    foreach ( $order->get_items() as $item ) {
        $product_id  = $item->get_product_id();
        $payment_type = $item->get_meta( 'Payment Type' );
        // Deposit = Reserved, Full payment = Adopted
        $new_status = ( strpos( $payment_type, 'Deposit' ) !== false ) ? 'reserved' : 'adopted';
        update_post_meta( $product_id, 'l4p_status', $new_status );
        // Also set WC stock to 0 to prevent double booking
        $product = wc_get_product( $product_id );
        if ( $product ) {
            $product->set_stock_quantity( 0 );
            $product->set_stock_status( 'outofstock' );
            $product->save();
        }
    }
}

/* ── 9. Yoast breadcrumb for single product ── */
add_filter( 'wpseo_breadcrumb_links', 'l4p_kitten_breadcrumb' );

function l4p_kitten_breadcrumb( $links ) {
    if ( ! is_singular( 'product' ) ) return $links;
    $product_id = get_the_ID();
    $breed_slug = get_post_meta( $product_id, 'l4p_breed', true );
    if ( ! $breed_slug ) return $links;

    $breed_label = ucwords( str_replace( '-', ' ', $breed_slug ) );
    $breed_url   = home_url( '/' . $breed_slug . '-kittens-for-sale/' );

    // Insert breed page between Home and product name
    $new_links = [];
    foreach ( $links as $link ) {
        $new_links[] = $link;
        if ( isset( $link['url'] ) && rtrim( $link['url'], '/' ) === rtrim( home_url(), '/' ) ) {
            $new_links[] = [
                'url'  => $breed_url,
                'text' => $breed_label . ' Kittens for Sale',
            ];
        }
    }
    return $new_links;
}

/* ── 10. Products per page on archive ── */
add_filter( 'loop_shop_per_page', fn() => 12 );

/* ── 11. Disable WC's default CSS entirely — we style everything ── */
add_filter( 'woocommerce_enqueue_styles', '__return_empty_array' );
// Note: we then manually re-enqueue only what we need via l4p_wc_assets() above
