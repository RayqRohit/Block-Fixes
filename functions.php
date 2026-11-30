<?php
 
/**
 * parul functions and definitions 
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package parul
 */
if (!defined('_S_VERSION')) {
    // Replace the version number of the theme on each release.
    define('_S_VERSION', '1.0.0');
}
  
/**
 * Sets up theme defaults and registers support for various WotherordPress features.
 *
 * Note that this function is hooked into the after_setup_theme hook, which
 * runs before the init hook. The init hook is too late for some features, such
 * as indicating support for post thumbnails.
 */
function parul_setup()
{
    /*
	 * Make theme available for translation.
	 * Translations can be filed in the /languages/ directory.
	 * If you're building a theme based on parul, use a find and replace
	 * to change 'parul' to the name of your theme in all the template files.
	 */
    load_theme_textdomain('parul', get_template_directory() . '/languages');

    // Add default posts and comments RSS feed links to head.
    add_theme_support('automatic-feed-links');

    /*
	 * Let WordPress manage the document title.
	 * By adding theme support, we declare that this theme does not use a
	 * hard-coded <title> tag in the document head, and expect WordPress to
	 * provide it for us.
	 */
    add_theme_support('title-tag');

    /*
	 * Enable support for Post Thumbnails on posts and pages.
	 *
	 * @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
	 */
    add_theme_support('post-thumbnails');

    // This theme uses wp_nav_menu() in one location.
    register_nav_menus(
        array(
            'top-menu' => __('Top Menu', 'parul'),
            'main-menu' => __('Main Menu', 'parul'),
            'footer-explore' => __('Footer Explore Menu', 'cg_carbon'),
            'footer-connect' => __('Footer Connect Menu', 'cg_carbon'),
            'footer-enroll' => __('Footer Enroll Menu', 'cg_carbon'),
            'footer-legal' => __('Footer Legal Menu', 'cg_carbon'),
            'footer-regulatory' => __('Footer Regulatory Menu', 'cg_carbon'),
			'pid_header_main'       => __('PID Header — Main Menu', 'parul'),
			'pid_footer_academics' => __('PID Footer — Academics', 'parul'),
			'pid_footer_explore' => __('PID Footer — Explore', 'parul'),
			'pid_footer_admissions' => __('PID Footer — Admissions', 'parul'),
        )
    );

	
	
    /*
	 * Switch default core markup for search form, comment form, and comments
	 * to output valid HTML5.
	 */
    add_theme_support(
        'html5',
        array(
            'search-form',
            'comment-form',
            'comment-list',
            'gallery',
            'caption',
            'style',
            'script',
        )
    );

    // Set up the WordPress core custom background feature.
    add_theme_support(
        'custom-background',
        apply_filters(
            'parul_custom_background_args',
            array(
                'default-color' => 'ffffff',
                'default-image' => '',
            )
        )
    );

    // Add theme support for selective refresh for widgets.
    add_theme_support('customize-selective-refresh-widgets');

    /**
     * Add support for core custom logo.
     *
     * @link https://codex.wordpress.org/Theme_Logo
     */
    add_theme_support(
        'custom-logo',
        array(
            'height' => 250,
            'width' => 250,
            'flex-width' => true,
            'flex-height' => true,
        )
    );
}

add_action('after_setup_theme', 'parul_setup');

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function parul_content_width()
{
    $GLOBALS['content_width'] = apply_filters('parul_content_width', 640);
}

add_action('after_setup_theme', 'parul_content_width', 0);

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function parul_widgets_init()
{
    register_sidebar(
        array(
            'name' => esc_html__('Sidebar', 'parul'),
            'id' => 'sidebar-1',
            'description' => esc_html__('Add widgets here.', 'parul'),
            'before_widget' => '<section id="%1$s" class="widget %2$s">',
            'after_widget' => '</section>',
            'before_title' => '<h2 class="widget-title">',
            'after_title' => '</h2>',
        )
    );
}

add_action('widgets_init', 'parul_widgets_init');

/**
 * Enqueue scripts and styles.
 */



add_action('admin_enqueue_scripts', function($hook){

    wp_enqueue_style('flatpickr-css',
    'https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css');

    wp_enqueue_script('flatpickr-js',
    'https://cdn.jsdelivr.net/npm/flatpickr',
    [],null,true);

    if($hook!='toplevel_page_grievances-list') return;

    wp_enqueue_script('jquery');
    wp_enqueue_script('grievance-admin', get_stylesheet_directory_uri().'/assets/js/grievance-admin.js', ['jquery'], null, true);
    wp_localize_script('grievance-admin','grievanceAjax',['ajaxurl'=>admin_url('admin-ajax.php')]);
    wp_enqueue_style('grievance-css', get_stylesheet_directory_uri().'/assets/css/grievance-admin.min.css');

});

function parul_scripts()
{
    wp_deregister_script('jquery');
    wp_enqueue_script('jquery', get_template_directory_uri() . '/assets/js/jquery/jquery.min.js', array(), null, true);
	wp_enqueue_style('bootstrap', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css', array(), '5.3.3');
	wp_enqueue_style('bootstrap-icons','https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css',array(),'1.11.3');
	
	
	wp_enqueue_script( 'header-js', get_template_directory_uri() . '/assets/js/new_design_blocks/header.js', array('jquery'), '1.0.5', true );
	wp_enqueue_style( 'header-css', get_template_directory_uri() . '/assets/css/new_design_blocks/header.min.css', array(), '1.0.5' );
	wp_enqueue_style('parul-main', get_template_directory_uri() . '/assets/css/main.min.css', array(), null);
	
    // Enqueue Styles
    wp_enqueue_style('parul-style', get_stylesheet_uri(), array(), _S_VERSION);
    wp_style_add_data('parul-style', 'rtl', 'replace');
	 wp_enqueue_style('fontshare', 'https://api.fontshare.com/v2/css?f[]=general-sans@300,500,600&display=swap', array(), null);
   
	$css_files = get_field('section_css_files');

    if (!empty($css_files)) {

        foreach ($css_files as $css) {

            wp_enqueue_style(
                'blog-' . $css,
                get_template_directory_uri() . '/assets/css/' . $css . '.css',
                [],
                '1.0'
            );

        }

    }
	if (is_page(7897) ) {
		wp_enqueue_script('google-recaptcha','https://www.google.com/recaptcha/api.js',[],null,true);
	}
	
    if (is_page_template('training-placement.php') || is_page_template('placement-our-recruiters.php')) {
		
        // CSS file
		wp_enqueue_style( 'ap-training', get_template_directory_uri() . '/assets/css/ap-training-and-placement-cell.min.css', array(), '1.0.3' );
        // JS file
        wp_enqueue_script( 'training-placement-script', get_template_directory_uri() . '/assets/js/custom/training-placement.js', array('jquery'), '1.1.0', true );
		
    }
	
    
	
// 	if(get_the_ID() ==  55055 ){
// 		wp_enqueue_script( 'faculty-2026', get_template_directory_uri() . '/assets/js/faculty-2026.js', array('jquery'), '1.0.0', true );
// 	}
	
	if (is_page_template('art-and-culture.php')) {
		wp_enqueue_style('art-culture-css', get_template_directory_uri() . '/assets/css/art-and-culture.css', array(), '1.0.0', null);
	}
	
	// Course finder page assets (add inside the theme's wp_enqueue_scripts callback)
if (is_page_template('page-course-finder.php')) {
    wp_enqueue_style('parul-course-finder', get_template_directory_uri() . '/assets/css/course-finder.css', array(), filemtime(get_template_directory() . '/assets/css/course-finder.css'));
    wp_enqueue_script('parul-course-finder', get_template_directory_uri() . '/assets/js/course-finder.js', array(), filemtime(get_template_directory() . '/assets/js/course-finder.js'), true);
}

	if (is_page_template('apple-training-center.php')) {
		wp_enqueue_style('apple-training-center', get_template_directory_uri() . '/assets/css/apple-training-center.css', array(), '1.0.0', null);
	}
	
	if (is_page_template('success-story.php')) {
		wp_enqueue_style('success-story', get_template_directory_uri() . '/assets/css/success-story.css', array(), '1.0.0', null);
	}
	
	
	if ( is_page_template( 'aicte-vaani_workshop.php' ) ) {
	wp_enqueue_style( 'aicte-vaani-workshop', get_template_directory_uri() . '/assets/css/aicte-vaani-workshop.css', array(), '1.0.0', null );
	wp_enqueue_style( 'aicte-vaani-page-common', get_template_directory_uri() . '/assets/css/new_design_blocks/page-common.min.css', array(), '1.0.0', null );
	}
	
	if (is_page_template('pu-picet-2027.php')) {
		wp_enqueue_style('pu-picet-2027', get_template_directory_uri() . '/assets/css/pu-picet-2027.css', array(), '1.0.0', null);
	}
		
	if (is_page_template('pu-learning-tours.php')) {

    // 1. PU Learning Tours CSS
    wp_enqueue_style(
        'pu-learning-tours',
        get_template_directory_uri() . '/assets/css/pu-learning-tours.min.css',
        array(),
        '1.0.0'
    );

    // 2. Slick CSS
    wp_enqueue_style(
        'slick-css',
        'https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css',
        array(),
        '1.8.1'
    );

    // 3. Slick Theme CSS
    wp_enqueue_style(
        'slick-theme-css',
        'https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css',
        array('slick-css'),
        '1.8.1'
    );

    // 4. Slick JS
    wp_enqueue_script(
        'slick-js',
        'https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js',
        array('jquery'),
        '1.8.1',
        true
    );

    // 5. PU Learning Tours JS
    wp_enqueue_script(
        'pu-learning-tours-js',
        get_template_directory_uri() . '/assets/js/custom/pu-learning-tours.js',
        array('jquery', 'slick-js'),
        '1.0.0',
        true
    );
}
	if (is_page_template('pu-learning-tours.php') || is_page_template('hostel-residence.php') || is_page_template('life-at-pu.php')) {
		// Slick JS
		wp_enqueue_script(
			'pu-lead-capture',
			get_template_directory_uri() . '/assets/js/new_design_blocks/pu-lead-capture.js',
			array('jquery'),
			'1.8.1',
			true
		);
	}
	
	
	
	if (is_page_template('hostel-residence.php')) {

    // Hostel CSS
    wp_enqueue_style(
        'hostel-residence',
        get_template_directory_uri() . '/assets/css/hostel-residence.min.css',
        array(),
        '1.0.0'
    );

    // Slick CSS
    wp_enqueue_style(
        'slick-css',
        'https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css',
        array(),
        '1.8.1'
    );

    // Slick JS
    wp_enqueue_script(
        'slick-js',
        'https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js',
        array('jquery'),
        '1.8.1',
        true
    );
		
		
    
}
	
		if (is_page_template('pu-folklore-festival-2026.php')) {

			// Folklore CSS
			wp_enqueue_style(
				'pu-foklore-2026-css',
				get_template_directory_uri() . '/assets/css/pu-folklore-festival-2026.min.css',
				array(),
				'1.0.0'
			);
			
			// Folklore JS
			wp_enqueue_script(
				'pu-foklore-2026-js',
				get_template_directory_uri() . '/assets/js/pu-folklore-festival-2026.js',
				array(),
				'1.0.0'
			);

		}
	
	if (is_page_template('pu-international-lp.php') || is_page_template('pu-international-lp-thank-you.php')) {
		
				wp_enqueue_style(
			'slick-css',
			'https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css',
			[],
			'1.8.1'
		);

		wp_enqueue_style(
			'slick-theme-css',
			'https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css',
			['slick-css'],
			'1.8.1'
		);

		wp_enqueue_script(
			'slick-js',
			'https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js',
			['jquery'],
			'1.8.1',
			true
		);
		
        // CSS file
		wp_enqueue_style( 'pu-international-lp', get_template_directory_uri() . '/assets/css/pu-international-lp.min.css', array(), '1.0.0' );
        
		// JS file
        wp_enqueue_script( 'pu-international-lp-script', get_template_directory_uri() . '/assets/js/pu-international-lp.min.js', array('jquery'), '1.0.0', true );
		
    }
	
	if (is_page_template('template-dynamic-page-two.php')) {
		// CSS
		$css_files = get_field('select_css_files');

		if (!empty($css_files)) {

			foreach ($css_files as $css) {

				$css_path = get_template_directory() . '/assets/css/blockv2/' . $css . '.min.css';

				wp_enqueue_style(
					$css,
					get_template_directory_uri() . '/assets/css/blockv2/' . $css . '.min.css',
					array(),
					file_exists($css_path) ? filemtime($css_path) : time()
				);
			}
		}
		// JS
		$js_files = get_field('select_js_files');

		if (!empty($js_files)) {

			foreach ($js_files as $js) {

				$js_path = get_template_directory() . '/assets/js/blockv2/' . $js . '.min.js';

				wp_enqueue_script(
					$js,
					get_template_directory_uri() . '/assets/js/blockv2/' . $js . '.min.js',
					array('jquery'),
					file_exists($js_path) ? filemtime($js_path) : time(),
					true
				);
			}
		}
	}
	
	$faculty_ids = [ 50373, 51088, 51337, 51086, 51499, 5368, 2463, 2445, 2451, 2450, 5396, 2469, 2449, 2466, 2467, 2447 ,5394, 9533, 2456, 2457, 2454, 2446, 2443, 9533,9530 ,2455, 61851];
   // 	Faculty Page CSS & JS
	if ( is_singular('faculty') && in_array( get_the_ID(), $faculty_ids, true ) || is_page_template('new_design_template.php')) {
	
		wp_enqueue_style(
			'slick-css',
			'https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css',
			[],
			'1.8.1'
		);

		wp_enqueue_style(
			'slick-theme-css',
			'https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css',
			['slick-css'],
			'1.8.1'
		);

		wp_enqueue_script(
			'slick-js',
			'https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js',
			['jquery'],
			'1.8.1',
			true
		);
	}
	if(is_singular('faculty') || get_the_ID() == 51086){
		// CSS
		$css_faculty_files = get_field('select_faculty_page_css');

		if (!empty($css_faculty_files)) {

			foreach ($css_faculty_files as $css_faculty) {

				$css_fpath = get_template_directory() . '/assets/css/' . $css_faculty . '.min.css';

				wp_enqueue_style( $css_faculty, get_template_directory_uri() . '/assets/css/' . $css_faculty . '.min.css', array(), file_exists($css_fpath) ? filemtime($css_fpath) : time() );
			}
		}
		// JS
		$select_faculty_page_js = get_field('select_faculty_page_js');
		if ( ! empty( $select_faculty_page_js ) ) {
			
			$localized = false;
			foreach ( $select_faculty_page_js as $js_faculty ) {

				$js_faculty = sanitize_file_name( $js_faculty );
				$rel        = '/assets/js/' . $js_faculty . '.js';

				$js_faculty_path = get_template_directory() . $rel;       
				$js_faculty_url  = get_template_directory_uri() . $rel;  

				if ( ! file_exists( $js_faculty_path ) ) { continue; }

				$handle = 'pu-' . $js_faculty;

				wp_enqueue_script( $handle, $js_faculty_url, array( 'jquery', 'slick-js' ), filemtime( $js_faculty_path ), true );

				if ( ! $localized ) {
					wp_localize_script( $handle, 'faculty_ajax', array( 'ajax_url' => admin_url( 'admin-ajax.php' ), ) );
					$localized = true;
				}
			}
		}
	}
    // 	End Faculty JS & Css

	
	if(is_page_template('new_design_template.php')){
				
		$css_pages_files = get_field('select_page_css');

		if (!empty($css_pages_files)) {

			foreach ($css_pages_files as $css_pages) {

				$css_pages_path = get_template_directory() . '/assets/css/new_design_blocks/' . $css_pages . '.min.css';

				wp_enqueue_style( $css_pages, get_template_directory_uri() . '/assets/css/new_design_blocks/' . $css_pages . '.min.css', array(), file_exists($css_pages_path) ? filemtime($css_pages_path) : time() );
			}
		}
		
		$select_page_js = get_field('select_page_js');
		if ( ! empty( $select_page_js ) ) {
			
			$localized = false;
			foreach ( $select_page_js as $js_pages ) {

				$js_pages = sanitize_file_name( $js_pages );
				$rel        = '/assets/js/new_design_blocks/' . $js_pages . '.js';

				$js_page_path = get_template_directory() . $rel;       
				$js_page_url  = get_template_directory_uri() . $rel;  

				if ( ! file_exists( $js_page_path ) ) { continue; }

				$handle = 'pu-' . $js_pages;

				wp_enqueue_script( $handle, $js_page_url, array( 'jquery', 'slick-js' ), filemtime( $js_page_path ), true );

				if ( ! $localized ) {
					wp_localize_script( $handle, 'pages_ajax', array( 'ajax_url' => admin_url( 'admin-ajax.php' ), ) );
					$localized = true;
				}
			}
		}
	}
	
    // Handle CSS for Dynamic Page template
    $templates = array(
        'template-dynamic-page.php',
        'template-pid-dynamic-page.php',
    );
    static $file_cache = array();

    // Loop through templates to enqueue CSS and JS for dynamic page templates.
    foreach ($templates as $template) {
        if (is_page_template($template)) {
            // CSS Enqueuing
            $css_file = get_field('css_file');
            $css_file_map = parul_get_css_file_map($template);
            $default_css = isset($css_file_map['default']) ? $css_file_map['default']['name'] : 'main';
            $css_file_name = $default_css;
            $use_page_suffix = isset($css_file_map['default']) ? $css_file_map['default']['use_page_suffix'] : false;
            foreach ($css_file_map as $slug => $file_data) {
                if ($file_data['name'] === $css_file && $css_file !== 'default') {
                    $css_file_name = $css_file;
                    $use_page_suffix = $file_data['use_page_suffix'];
                    break;
                }
            }
            $css_file_path = $use_page_suffix ? "{$css_file_name}-page.min.css" : "{$css_file_name}.min.css";
            if (file_exists(get_template_directory() . "/assets/css/{$css_file_path}")) {
                wp_enqueue_style(
                    "parul-{$css_file_name}",
                    get_template_directory_uri() . "/assets/css/{$css_file_path}",
                    array(),
                    null
                );
            } else {
                wp_enqueue_style(
                    'parul-default',
                    get_template_directory_uri() . '/assets/css/main.min.css',
                    array(),
                    null
                );
            }

            // js Enqueuing
            $js_file = get_field('js_file'); // ACF returns an array like ['category', 'readmore']
            $js_file_map = parul_get_js_file_map($template);

            $matched_files = array(); // to collect matching js handles
            $use_page_suffix = false;

            foreach ($js_file_map as $slug => $file_data) {
                $file_entries = (array) ($file_data['name'] ?? []);

                // Normalize all to format: ['file' => ..., 'path' => ...]
                foreach ($file_entries as $entry) {
                    if (!is_array($entry)) {
                        $entry = ['file' => $entry]; // Convert string to array format
                    }

                    if (in_array($entry['file'], $js_file)) {
                        $matched_files[] = $entry;
                        $use_page_suffix = $file_data['use_page_suffix'];
                    }
                }
            }

            if (empty($matched_files)) {
                $default = $js_file_map['default'] ?? ['name' => array(['file' => 'main']), 'use_page_suffix' => false];
                $matched_files = $default['name'];
                $use_page_suffix = $default['use_page_suffix'];
            }

            // Enqueue all matched files
            foreach ($matched_files as $entry) {
                $file = $entry['file'];

                if (isset($entry['cdn'])) {
                    // CDN Script
                    wp_enqueue_script(
                        "parul-{$file}",
                        $entry['cdn'],
                        array(),
                        null,
                        true
                    );
                } else {
                    // Local Script
                    $path = isset($entry['path']) ? $entry['path'] : 'assets/js/custom/';
                    $js_file_path = $use_page_suffix ? "{$file}-page.js" : "{$file}.js";
                    $full_path = get_template_directory() . "/{$path}{$js_file_path}";

                    if (file_exists($full_path)) {
                        wp_enqueue_script(
                            "parul-{$file}",
                            get_template_directory_uri() . "/{$path}{$js_file_path}",
                            array(),
                            null,
                            true
                        );
                    }
                }
            }
        }
    }
	
	if ( is_post_type_archive('blog') || is_tax('blog_category') || is_post_type_archive('events') || is_post_type_archive('news_and_awards') ){
		wp_enqueue_script( 'blog-ajax', get_template_directory_uri() . '/assets/js/custom/blog.js', [], null, true );
		wp_localize_script('blog-ajax', 'blogAjax', [ 'ajaxurl' => admin_url('admin-ajax.php'), ]);
	}
	if ( is_page(9334) ) {
		wp_enqueue_script( 'fees-ajax', get_template_directory_uri() . '/assets/js/custom/feesinfo.js', [], null, true );
		wp_localize_script('fees-ajax', 'feesAjax', [ 'ajaxurl' => admin_url('admin-ajax.php'), ]);
    }
	if ( is_page(35291) ) {
		wp_enqueue_style('puicamm', get_template_directory_uri() . '/assets/css/puicamm.min.css', array(), null);
	}
	if(is_page_template('pu-institutes.php') || is_single(31765)){
		wp_enqueue_style('pu-institutes', get_template_directory_uri() . '/assets/css/pu-institutes.min.css', array(), '1.2.2');
		wp_enqueue_script( 'pu-institute-script', get_template_directory_uri() . '/assets/js/custom/pu-institute.js', array('jquery'), '1.1.0', true );
	}
	
	if(is_page_template('placement-events.php')){
		wp_enqueue_style('placement-events', get_template_directory_uri() . '/assets/css/placement-events.min.css', array(), '1.1.0');
		
	}
	if(is_page_template('placement-policy.php')){
		wp_enqueue_style('placement-policy', get_template_directory_uri() . '/assets/css/placement-policy.min.css', array(), '1.1.0');
		
	}
	if(is_page_template('placement-team.php')){
		wp_enqueue_style('placement-team', get_template_directory_uri() . '/assets/css/placement-team.min.css', array(), '1.1.0');
		
	}
	if(is_page_template('placement-events.php') || is_page_template('placement-our-recruiters.php')){
		wp_enqueue_script( 'placements-template-script', get_template_directory_uri() . '/assets/js/custom/placements-template.js', array(), '1.1.0', true );
	}
	
	
	
	if ( is_post_type_archive('careers') || is_singular('careers') || get_query_var('thankyou')){
		wp_enqueue_style('carees', get_template_directory_uri() . '/assets/css/careers.min.css', array(), null);
		wp_enqueue_script('career-ajax',get_template_directory_uri().'/assets/js/custom/career.js',['jquery'],null,true);
		wp_localize_script('career-ajax','ajaxurlcareers',admin_url('admin-ajax.php'));
	}
	if (is_singular('careers')){
		wp_enqueue_style('single-careers', get_template_directory_uri() . '/assets/css/single-careers.min.css', array(), '1.1.0');
	}
	if ( get_query_var('thankyou') ) {
		wp_enqueue_style('thank-you-careers', get_template_directory_uri() . '/assets/css/thank-you-careers.min.css', array(), null);
	}
	
// 	if (is_page(37211) ) {
// 		wp_enqueue_style( 'tec-css', get_template_directory_uri() . '/assets/css/tec.min.css', array(), '1.0.1' );
// 		wp_enqueue_script( 'tec-js', get_template_directory_uri() . '/assets/js/custom/tec.js', [], '1.0.0', true );
// 	}
	
	
	
	if (is_singular('blog') || is_singular('news_and_awards') || is_singular('events')) {
         wp_enqueue_style('single-blog', get_template_directory_uri() . '/assets/css/single-blog.min.css', array(), '1.0.1');

    }
// 	if ( is_tax() && is_tax('blog_category') ) { wp_enqueue_style( 'category-page', get_template_directory_uri() . '/assets/css/category-page.min.css', array(), null ); }
	if ( is_post_type_archive('blog') || is_post_type_archive('events') || is_tax('blog_category') || is_tax('news_category') || is_tax('event_type') || is_singular('news_and_awards') || is_singular('events') || is_post_type_archive('news_and_awards')) {
       wp_enqueue_style( 'blog', get_template_directory_uri() . '/assets/css/blog.min.css', array(), null );
    }
//     if (is_front_page()) {
//         wp_enqueue_style('parul-home', get_template_directory_uri() . '/assets/css/home-page.min.css', array(), '1.1.2');
//     }

    // Single program
    if (is_singular('programs')) {
        wp_enqueue_style('parul-program-detail', get_template_directory_uri() . '/assets/css/program-detail-page.min.css', array(),'1.0.0');

    }
    if (is_singular('faculty')) {
        wp_enqueue_style('parul-faculty', get_template_directory_uri() . '/assets/css/faculty-page.min.css', array(), '1.1.4');
        wp_enqueue_style('parul-student-tour', get_template_directory_uri() . '/assets/css/student-tour.min.css', array(), '1.1.0');
        wp_enqueue_style('parul-plyr', get_template_directory_uri() . '/assets/css/plyr.min.css', array(), 'null');
        wp_enqueue_style('parul-swiper-bundle', get_template_directory_uri() . '/assets/css/swiper-bundle.min.css', array(), null);
		wp_enqueue_script( 'plyr-js', get_template_directory_uri() . '/assets/js/custom/plyr.js', [], null, true );
		wp_enqueue_script( 'swiper-bundle-js', get_template_directory_uri() . '/assets/js/custom/swiper-bundle.js', [], null, true );
		wp_enqueue_script( 'student-tour-js', get_template_directory_uri() . '/assets/js/custom/student-tour.js', [], null, true );
		
    }
	
	wp_enqueue_script( 'experts-ajax', get_stylesheet_directory_uri() . '/experts.js', array('jquery'), '1.1.0', true );
    wp_localize_script('experts-ajax', 'ajax_object', [ 'ajax_url'   => admin_url('admin-ajax.php'), 'faculty_id' => is_singular('faculty') ? get_the_ID() : 0 ]);
	
    // Program Type
    if (is_tax('program_type')) {
        $current_term = get_queried_object();
        if ($current_term && isset($current_term->slug)) {
            if ($current_term->slug === 'bachelors-programs') {
                wp_enqueue_style('parul-bachelor-type', get_template_directory_uri() . '/assets/css/bachelors-programs-page.min.css', array(), null);
            } elseif ($current_term->slug === 'diploma') {
                wp_enqueue_style(
                    'parul-diploma-type',
                    get_template_directory_uri() . '/assets/css/diploma-programs-page.min.css',
                    array(),
                    null
                );
            } elseif ($current_term->slug === 'masters-programs') {
                wp_enqueue_style(
                    'parul-masters-program-type',
                    get_template_directory_uri() . '/assets/css/masters-page.min.css',
                    array(),
                    null
                );
            } elseif ($current_term->slug === 'dual-degree') {
                wp_enqueue_style(
                    'parul-dual-degree-program-type',
                    get_template_directory_uri() . '/assets/css/dualdegree-page.min.css',
                    array(),
                    null
                );
            } elseif ($current_term->slug === 'industry-embedded') {
                wp_enqueue_style(
                    'parul-industry-embeded-program-type',
                    get_template_directory_uri() . '/assets/css/industry-embeded-page.min.css',
                    array(),
                    null
                );
            } elseif ($current_term->slug === 'pathway-program') {
                wp_enqueue_style(
                    'parul-pathway-program-program-type',
                    get_template_directory_uri() . '/assets/css/pathway-program-page.min.css',
                    array(),
                    null
                );
            } elseif ($current_term->slug === 'global-programs') {
                wp_enqueue_style(
                    'parul-global-program-type',
                    get_template_directory_uri() . '/assets/css/global-program-page.min.css',
                    array(),
                    null
                );
            }else {
				wp_enqueue_style(
					'parul-default-program-type',
					get_template_directory_uri() . '/assets/css/diploma-programs-page.min.css',
					array(),
					null
				);
			}
        }
    }
    if (is_tax('program_faculty')) {
        wp_enqueue_style('parul-faculty-detail', get_template_directory_uri() . '/assets/css/faculty-page.min.css', array(), '1.0.0');
    }

    // Enqueue Scripts (Load in Footer for Optimization)

    wp_enqueue_script('bootstrap', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js', array(), '5.3.3', true);
    
    // Load slider.js only on the front page
//     if (is_front_page()) {
//         wp_enqueue_script('parul-slider', get_template_directory_uri() . '/assets/js/custom/slider.js', array('jquery'), null, true);
//     }
    if (is_singular('news_and_awards')) {
        wp_enqueue_style('parul-blog-detail', get_template_directory_uri() . '/assets/css/blog-detail-page.min.css', array(), null);
        wp_enqueue_script('parul-blog-share', get_template_directory_uri() . '/js/blog-share.js', array('jquery'), null, true);
    }
	
	
    // Only load sticky.js if not on the front page
    if (!is_front_page()) {
		wp_enqueue_script('parul-related-links', get_template_directory_uri() . '/js/related-links-slider.js', array('jquery'), null, true);
   
		// wp_enqueue_style('life-at-pu',get_template_directory_uri() . '/assets/css/life-at-pu.min.css',array(),null);
        wp_enqueue_script('life-at-pu', get_template_directory_uri() . '/assets/js/life-at-pu.js',array(),null,true);
		 wp_enqueue_style('owl-carousel', get_template_directory_uri() . '/assets/css/owl.carousel/owl.carousel.min.css', array(), null);
		wp_enqueue_script( 'custom-script', get_template_directory_uri() . '/assets/js/custom/custom.js', array('jquery'), '1.2.0', true );
        wp_enqueue_script('parul-sticky', get_template_directory_uri() . '/assets/js/custom/sticky.js', array('jquery'), null, true);
		wp_enqueue_script('owl-carousel', get_template_directory_uri() . '/assets/js/owl-carousel/owl.carousel.min.js', array('jquery'), null, true);
		wp_enqueue_script('parul-owl-carousel-new', get_template_directory_uri() . '/assets/js/custom/owl-carousel.js', array('jquery', 'owl-carousel'), '1.1.2', true);
			wp_enqueue_script('owl-carousel-init', get_template_directory_uri() . '/assets/js/owl-init.js', array('jquery', 'owl-carousel'), null, true);
		wp_enqueue_script('parul-video', get_template_directory_uri() . '/assets/js/custom/video.js', array('jquery'), '1.1.0', true);
// 		wp_enqueue_script('parul-header', get_template_directory_uri() . '/assets/js/custom/header.js', array('jquery'), null, true);
		
    }
	wp_enqueue_script('parul-data-layer', get_template_directory_uri() . '/assets/js/custom/data-layer.js', array('jquery'), null, true);
   wp_localize_script('parul-data-layer', 'wpEnv', ['type' => wp_get_environment_type()]);


    if (is_singular() && comments_open() && get_option('thread_comments')) {
        wp_enqueue_script('comment-reply');
    }

    if (is_tax('program_type')) {
        wp_enqueue_script('parul-all-programs', get_template_directory_uri() . '/assets/js/custom/all-program.js', array('jquery'), null, true);
        wp_enqueue_script('parul-cycletab', get_template_directory_uri() . '/assets/js/custom/cycletab.js', array('jquery'), null, true);

        $current_term = get_queried_object();
        if ($current_term && isset($current_term->slug)) {
            if ($current_term->slug === 'industry-embeded') {
                wp_enqueue_script('parul-certification', get_template_directory_uri() . '/assets/js/custom/certification.js', array('jquery'), null, true);
            } else if (isset($current_term->slug) && $current_term->slug === 'pathway-program') {
                wp_enqueue_script('parul-country-list', get_template_directory_uri() . '/assets/js/custom/country-list.js', array('jquery'), null, true);
                wp_enqueue_script('parul-accordion-possibilities', get_template_directory_uri() . '/assets/js/custom/accordion-possibilities.js', array('jquery'), null, true);
            } else if (isset($current_term->slug) && $current_term->slug === 'global-programs') {
                wp_enqueue_script('parul-accordion-global', get_template_directory_uri() . '/assets/js/custom/accordion-global.js', array('jquery'), null, true);
                wp_enqueue_script('parul-scrollspy', get_template_directory_uri() . '/assets/js/custom/scrollspy.js', array('jquery'), null, true);
            }
        }
    }
	if (!is_front_page()) {
	wp_enqueue_style( 'custom-css', get_template_directory_uri() . '/assets/css/custom.min.css', array(), '1.2.7' );
	wp_enqueue_style( 'responsive-custom', get_template_directory_uri() . '/assets/css/responsive-custom.min.css', array(), '1.0.7' );
	}
	
}

add_action('wp_enqueue_scripts', 'parul_scripts');

function pu_enqueue_animated_favicon() {
    $js_rel  = '/assets/js/animated-favicon.js';
    $js_path = get_template_directory() . $js_rel;

    if ( ! file_exists( $js_path ) ) {
        return;
    }

	wp_enqueue_script(
		'pu-animated-favicon',
		get_template_directory_uri() . $js_rel,
		array(),
		filemtime( $js_path ),
		array( 'in_footer' => true, 'strategy' => 'defer' )
	);

    $uploads = trailingslashit( wp_get_upload_dir()['baseurl'] ) . '2026/10/';

    wp_localize_script( 'pu-animated-favicon', 'puFavicon', array(
		'frames' => array(
			$uploads . 'frame1.webp',
			$uploads . 'frame2.webp',
			$uploads . 'frame3.webp',
		),
    ) );
}
add_action( 'wp_enqueue_scripts', 'pu_enqueue_animated_favicon', 20 );


function enqueue_life_at_pu_styles() {
	
	// New Sports Page
	if ( is_page( 66036 ) ) 
	 {
		 wp_enqueue_style(
            'sports-css', 
            get_template_directory_uri() . '/assets/css/sports-page.min.css',
            array(), 
            null
        );

// 		// Slick Slider Js and Css Code
// 		wp_enqueue_style( 'slick-css', 'https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.css', array(), '1.8.1' );
// 		wp_enqueue_style( 'slick-theme-css', 'https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick-theme.min.css', array(), '1.8.1' );
// 		wp_enqueue_script( 'slick-js', 'https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.js', array('jquery'), '1.8.1', true );
	 } 
	
	
	// New Blog List Page
	if ( is_post_type_archive('blog')) 
// 	if ( is_page('64699')) 
	 {
		 wp_enqueue_style(
            'page-blog-listing', 
            get_template_directory_uri() . '/assets/css/page-blog-listing.min.css',
            array(), 
            null
        );
		 
		 
		 // Slick CSS
		wp_enqueue_style( 'slick-css', 'https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.css', array(), '1.8.1' );
		wp_enqueue_style( 'slick-theme-css', 'https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick-theme.min.css', array(), '1.8.1' );

		// Slick JS (Dependency mein 'jquery' dena zaroori hai)
		wp_enqueue_script( 'slick-js', 'https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.js', array('jquery'), '1.8.1', true );
		 
		wp_enqueue_script( 'pu-lead-capture', get_template_directory_uri() . '/assets/js/new_design_blocks/pu-lead-capture.js', array('jquery'), null , true );
		 
	 } 
	
	
    // Check karein ki current page ki ID 64033 hai ya nahi
    if ( is_page( 64033 ) ) {
        wp_enqueue_style(
            'life-at-pu', 
            get_template_directory_uri() . '/assets/css/life-at-pu.min.css',
            array(), 
            '1.0.3'
        );

      
    // 2. Slick CSS
    wp_enqueue_style(
        'slick-css',
        'https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css',
        array(),
        '1.8.1'
    );

    // 3. Slick Theme CSS
    wp_enqueue_style(
        'slick-theme-css',
        'https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css',
        array('slick-css'),
        '1.8.1'
    );

    // 4. Slick JS
    wp_enqueue_script(
        'slick-js',
        'https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js',
        array('jquery'),
        '1.8.1',
        true
    );
    

    }
}
add_action( 'wp_enqueue_scripts', 'enqueue_life_at_pu_styles' );

/** Implement the Custom Header feature. */
require get_template_directory() . '/inc/custom-header.php';

/** Functions which enhance the theme by hooking into WordPress. */
require get_template_directory() . '/inc/template-functions.php';

/** Customizer additions. */
require get_template_directory() . '/inc/customizer.php';
require get_template_directory() . '/inc/newsletter.php';

/** CPTs */
require get_template_directory() . '/inc/custom-post-types.php';

/** taxonomies */
require get_template_directory() . '/inc/taxonomies.php';

/** walkers */
require get_template_directory() . '/inc/walker.php';

/** utilities */
require get_template_directory() . '/inc/utilities.php';

/** course search */
require get_template_directory() . '/inc/course-search.php';

/** search functionality in domestic fee */
require get_template_directory() . '/components/domestic-search.php';
require get_template_directory() . '/components/international-search.php';
require get_template_directory() . '/components/relation-search.php';

/** Display Pages Taxonomy */
require get_template_directory() . '/inc/display-pages-taxonomy.php';


/*add_action('wp_enqueue_scripts', function () {
    if (is_page('international-students-fees-structure')) { // your actual page slug
        wp_enqueue_script(
            'search-international',
            get_template_directory_uri() . '/js/search-international.js',
            ['jquery'],
            null,
            true
        );

        wp_localize_script('search-international', 'search_fee', [
            'ajaxurl' => admin_url('admin-ajax.php'),
            'nonce'   => wp_create_nonce('search_fee_nonce'),
        ]);
    }
});


add_action('wp_ajax_filter_international_programs', 'filter_international_programs');
add_action('wp_ajax_nopriv_filter_international_programs', 'filter_international_programs');

function filter_international_programs()
{
    check_ajax_referer('search_fee_nonce', 'nonce');

    $args = [
        'post_type'      => 'program',
        'posts_per_page' => -1,
        'meta_query'     => [
            [
                'key'     => 'is_it_international_course',
                'value'   => 'Yes',
                'compare' => '=',
            ],
        ],
    ];

    // Tax queries
    $tax_query = [];

    if (!empty($_POST['faculties'])) {
        $tax_query[] = [
            'taxonomy' => 'international_faculty',
            'field'    => 'term_id',
            'terms'    => array_map('intval', $_POST['faculties']),
        ];
    }

    if (!empty($_POST['levels'])) {
        $tax_query[] = [
            'taxonomy' => 'program_type',
            'field'    => 'term_id',
            'terms'    => array_map('intval', $_POST['levels']),
        ];
    }

    if (!empty($tax_query)) {
        $args['tax_query'] = $tax_query;
    }

    if (!empty($_POST['search'])) {
        $args['s'] = sanitize_text_field($_POST['search']);
    }

    $query = new WP_Query($args);

    ob_start();

    if ($query->have_posts()) :
        while ($query->have_posts()) : $query->the_post();
            // Use your custom HTML output here
            echo '<div class="program-item">' . get_the_title() . '</div>';
        endwhile;
    else :
        echo '<p>No programs found.</p>';
    endif;

    wp_reset_postdata();

    $html = ob_get_clean();

    wp_send_json_success(['html' => $html]);
}

*/


function add_acf_custom_inline_styles()
{
    if (function_exists('acf')) {  // Ensure ACF is active
        echo '<style>
            .width-overide table th:nth-child(2) { width: 20% !important; }
            .width-overide table th:nth-child(3) { width: 80% !important; }
        </style>';
    }
}

add_action('acf/input/admin_head', 'add_acf_custom_inline_styles');

if (function_exists('acf_add_local_field_group')) {
    acf_add_local_field_group(array(
        'key' => 'group_international_program',
        'title' => 'International Program Details',
        'fields' => array(
            array(
                'key' => 'field_program_type',
                'label' => 'Program Type',
                'name' => 'program_type',
                'type' => 'select',
                'choices' => array(
                    'Pathway' => 'Pathway',
                    'Semester Exchange' => 'Semester Exchange',
                    'Faculty Exchange' => 'Faculty Exchange',
                    'Short Term Programs' => 'Short Term Programs',
                ),
                'default_value' => 'Pathway',
            ),
            array(
                'key' => 'field_countries',
                'label' => 'Countries',
                'name' => 'countries',
                'type' => 'repeater',
                'layout' => 'table',
                'sub_fields' => array(
                    array(
                        'key' => 'field_country_name',
                        'label' => 'Country',
                        'name' => 'country_name',
                        'type' => 'text',
                    ),
                ),
            ),
            array(
                'key' => 'field_eligible_courses',
                'label' => 'Eligible Courses',
                'name' => 'eligible_courses',
                'type' => 'repeater',
                'layout' => 'table',
                'sub_fields' => array(
                    array(
                        'key' => 'field_course_name',
                        'label' => 'Course',
                        'name' => 'course_name',
                        'type' => 'text',
                    ),
                ),
            ),
            array(
                'key' => 'field_faculty_name',
                'label' => 'Faculty Name',
                'name' => 'faculty_name',
                'type' => 'text',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'default_value' => '',
                'placeholder' => '',
                'prepend' => '',
                'append' => '',
                'maxlength' => '',
            ),
            array(
                'key' => 'field_duration_type',
                'label' => 'Duration Type(for outbound programs)',
                'name' => 'duration_type',
                'type' => 'text',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'default_value' => '',
                'placeholder' => '',
                'prepend' => '',
                'append' => '',
                'maxlength' => '',
            ),
            array(
                'key' => 'field_number_of_openings',
                'label' => 'Number of Openings',
                'name' => 'number_of_openings',
                'type' => 'text',
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'default_value' => '',
                'placeholder' => '',
                'prepend' => '',
                'append' => '',
                'min' => '',
                'max' => '',
                'step' => '',
            ),
            array(
                'key' => 'field_type_of_position',
                'label' => 'Type of Position',
                'name' => 'type_of_position',
                'type' => 'text', // Or 'select' if you have predefined choices
                'instructions' => '',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'default_value' => '',
                'placeholder' => '',
                'prepend' => '',
                'append' => '',
                'maxlength' => '',
            ),
            array(
                'key' => 'field_brochure',
                'label' => 'Brochure File',
                'name' => 'brochure_file',
                'type' => 'file',
                'return_format' => 'array',
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'post_type',
                    'operator' => '==',
                    'value' => 'international-pgm',
                ),
            ),
        ),
    ));
}

function enqueue_custom_validation_script()
{
    wp_enqueue_script('custom-cf7-validation', get_template_directory_uri() . '/js/custom-validation.js', array('jquery'), '1.0', true);
}

add_action('wp_enqueue_scripts', 'enqueue_custom_validation_script');

// Map page slugs to CSS file handles for Dynamic Page template
function parul_get_css_file_map($template = '')
{
    $maps = array(
        'template-dynamic-page.php' => array(
            'faculty-page' => array('name' => 'faculty', 'use_page_suffix' => true),
            'how-to-apply' => array('name' => 'admission', 'use_page_suffix' => true),
            'about-us' => array('name' => 'about-us', 'use_page_suffix' => true),
            'vision-and-mission' => array('name' => 'vision-mission', 'use_page_suffix' => true),
            'campus' => array('name' => 'campus', 'use_page_suffix' => true),
            'leadership' => array('name' => 'leadership', 'use_page_suffix' => true),
			'research-and-development-centre' => array('name' => 'leadership', 'use_page_suffix' => true),
            'awards-rankings-ratings' => array('name' => 'awards', 'use_page_suffix' => true),
            'all-programs' => array('name' => 'all-program', 'use_page_suffix' => true),
            'pu-infrastructure' => array('name' => 'infrastructure', 'use_page_suffix' => true),
            'admission' => array('name' => 'admission-offices', 'use_page_suffix' => true),
            'faculties-institutes' => array('name' => 'faculties-institutes', 'use_page_suffix' => false),
            'professors-of-practice' => array('name' => 'professors-of-practice', 'use_page_suffix' => false),
            'iqac-page' => array('name' => 'iqac', 'use_page_suffix' => false),
            'upcoming-programs' => array('name' => 'upcoming', 'use_page_suffix' => true),
            'social-responsive-cell' => array('name' => 'social-responsibility', 'use_page_suffix' => true),
            'pu-libraries' => array('name' => 'pu-libraries', 'use_page_suffix' => false),
            'examination-schedules-notifications' => array('name' => 'exam-schedules', 'use_page_suffix' => false),
            'recognitions-accreditations-approvals-notifications' => array('name' => 'recognitions', 'use_page_suffix' => false),
			'international-collaborations-and-mous' => array('name' => 'recognitions', 'use_page_suffix' => false),
            'placement-records' => array('name' => 'industry-collaborations', 'use_page_suffix' => true),
            'scholarships-at-pu' => array('name' => 'scholarships', 'use_page_suffix' => true),
            'sports-at-pu' => array('name' => 'sports-at-pu', 'use_page_suffix' => true),
            'pierc' => array('name' => 'pierc', 'use_page_suffix' => true),
            'living-at-pu' => array('name' => 'living-at-pu', 'use_page_suffix' => true),
            'blogs' => array('name' => 'blog', 'use_page_suffix' => true),
            'concerts-edm-at-pu' => array('name' => 'concerts-at-pu', 'use_page_suffix' => true),
            'dhoom' => array('name' => 'doom', 'use_page_suffix' => true),
            'nir' => array('name' => 'nirf', 'use_page_suffix' => false),
            'student-services' => array('name' => 'student-services', 'use_page_suffix' => true),
            'domestic-students-fees-structure' => array('name' => 'fees-structure', 'use_page_suffix' => true),
            'international-students-fees-structure' => array('name' => 'fees-structure', 'use_page_suffix' => true),
            'student-welfare' => array('name' => 'student-welfare', 'use_page_suffix' => true),
            'teaching-practices' => array('name' => 'teaching', 'use_page_suffix' => true),
            'academic-overview' => array('name' => 'academic-overview', 'use_page_suffix' => true),
            'pu-talks' => array('name' => 'putalks', 'use_page_suffix' => true),
            'life-at-pu' => array('name' => 'life-at-pu', 'use_page_suffix' => true),
            'inbound-programs' => array('name' => 'inbound-programs', 'use_page_suffix' => true),
            'outbound-programs' => array('name' => 'outbound', 'use_page_suffix' => true),
            'pu-advantage' => array('name' => 'pu-advantage', 'use_page_suffix' => true),
            'about-us' => array('name' => 'aboutus', 'use_page_suffix' => true),
			'other-links' => array('name' => 'international-admissions', 'use_page_suffix' => true),
			'international-admissions' => array('name' => 'international-admissions', 'use_page_suffix' => true),
			'international-relations' => array('name' => 'international-relations', 'use_page_suffix' => true),
			'research-and-development-centre' => array('name' => 'research-development', 'use_page_suffix' => true),
			'faculty-programs' => array('name' => 'faculty-mobility-programs', 'use_page_suffix' => true),
			'student-programs' => array('name' => 'faculty-mobility-programs', 'use_page_suffix' => true),
			'women-development-cell' => array('name' => 'women-development-page', 'use_page_suffix' => false),
			'staff-members' => array('name' => 'staff-members', 'use_page_suffix' => true),
			'competitive-exam' => array('name' => 'competitive-examination-page', 'use_page_suffix' => false),
			'educational-events-at-pu' => array('name' => 'educational-events', 'use_page_suffix' => true),
            'cultural-events-at-pu' => array('name' => 'cultural-events', 'use_page_suffix' => true),
			'our-placement-events' => array('name' => 'our-placement-events', 'use_page_suffix' => true),
            'privacy-policy' => array('name' => 'privacy-policy', 'use_page_suffix' => false),
			'terms-of-use' => array('name' => 'privacy-policy', 'use_page_suffix' => false),
			'our-team' => array('name' => 'our-team', 'use_page_suffix' => true),
			'Redressal of Grievances of Students' => array('name' => 'redressal-of-grievances', 'use_page_suffix' => false),
			'Redressal of AP' => array('name' => 'redressal-of-grievances-final', 'use_page_suffix' => false),
			'staff-mobility' => array('name' => 'staff-mobility', 'use_page_suffix' => true),
			'international-visiting-professor-programme' => array('name' => 'international-visiting-professor-programme', 'use_page_suffix' => false),
            'outreach-activities-and-events' => array('name' => 'outreach-activities-events', 'use_page_suffix' => false),
            'campus-life-at-pu' => array('name' => 'campus-life-at-pu', 'use_page_suffix' => false),
            'our-leading-recruiters' => array('name' => 'our-leading-recruiters', 'use_page_suffix' => true),
            'student-mobility-programs' => array('name' => 'student-mobility', 'use_page_suffix' => false),
            'connect-with-us' => array('name' => 'connect-with-us', 'use_page_suffix' => true),
			'collaborative-research'  => array('name' => 'collaborative-research', 'use_page_suffix' => false),
			'center-for-international-relations-research'  => array('name' => 'center-for-international-relations', 'use_page_suffix' => false),
            'research-and-development-cell'  => array('name' => 'research-development-cell', 'use_page_suffix' => false),
			'training-placement-cell'  => array('name' => 'training-placement-cell', 'use_page_suffix' => false),

        ),
        'template-pid-dynamic-page.php' => array(
            'default' => array('name' => 'pid', 'use_page_suffix' => true), // Default CSS file for this template
        ),
    );

    return isset($maps[$template]) ? $maps[$template] : array('default' => array('name' => 'main', 'use_page_suffix' => false));
}

function parul_get_js_file_map($template = '')
{
    $maps = array(
        'template-dynamic-page.php' => array(
            'blogs' => array(
                'name' => array(
                    array('file' => 'category', 'path' => 'assets/js/custom/'),
                    array('file' => 'stories-insights-load-more', 'path' => 'js/')
                ),
                'use_page_suffix' => false
            ),
            'placement-records' => array(
                'name' => array(
                    array('file' => 'sticky', 'path' => 'assets/js/custom/'),
                    array('file' => 'slider', 'path' => 'assets/js/custom/'),
                    array('file' => 'explore', 'path' => 'assets/js/custom/'),
                    array('file' => 'custom-chart', 'path' => 'js/'),
                    array('file' => 'chartjs', 'cdn' => 'https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js'),
                ),
                'use_page_suffix' => false
            ),
            'leadership' => array(
                'name' => array(
                    array('file' => 'about-modal', 'path' => 'assets/js/custom/'),
                    array('file' => 'read_more', 'path' => 'assets/js/custom/'),
                ),
                'use_page_suffix' => false
            ),
            'dhoom' => array(
                'name' => array(
                    array('file' => 'accordion-global', 'path' => 'assets/js/custom/'),
                ),
                'use_page_suffix' => false
            ),
            'pu-advantage' => array(
                'name' => array(
                    array('file' => 'cycletab', 'path' => 'assets/js/custom/'),
                    array('file' => 'accordion-global', 'path' => 'assets/js/custom/'),
                    array('file' => 'card-animation', 'path' => 'assets/js/custom/'),
                    array('file' => 'zoom-card', 'path' => 'assets/js/custom/'),
                ),
                'use_page_suffix' => false
            ),
            'iqac-page' => array(
                'name' => array(
                    array('file' => 'iqac-tab-content-display', 'path' => 'assets/js/custom/'),
                ),
                'use_page_suffix' => false
            ),
            'upcoming-programs' => array(
                'name' => array(
                    array('file' => 'cycletab', 'path' => 'assets/js/custom/'),
                    array('file' => 'accordion-global', 'path' => 'assets/js/custom/'),
                    array('file' => 'card-animation', 'path' => 'assets/js/custom/'),
                    array('file' => 'zoom-card', 'path' => 'assets/js/custom/'),
                ),
                'use_page_suffix' => false
            ),
            'outbound-programs' => array(
                'name' => array(
                    array('file' => 'cycletab', 'path' => 'assets/js/custom/'),
                    array('file' => 'accordion-global', 'path' => 'assets/js/custom/'),
                    array('file' => 'card-animation', 'path' => 'assets/js/custom/'),
                    array('file' => 'zoom-card', 'path' => 'assets/js/custom/'),
                ),
                'use_page_suffix' => false
            ),
            'inbound-programs' => array(
                'name' => array(
                    array('file' => 'cycletab', 'path' => 'assets/js/custom/'),
                    array('file' => 'accordion-global', 'path' => 'assets/js/custom/'),
                    array('file' => 'card-animation', 'path' => 'assets/js/custom/'),
                    array('file' => 'zoom-card', 'path' => 'assets/js/custom/'),
                ),
                'use_page_suffix' => false
            ),
            'teaching-practices' => array(
                'name' => array(
                    array('file' => 'swiper', 'cdn' => 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js'),
                    array('file' => 'cycletab', 'path' => 'assets/js/custom/'),
                ),
                'use_page_suffix' => false
            ),
            'student-services' => array(
                'name' => array(
                    array('file' => 'image-scale', 'path' => 'assets/js/custom/'),
                ),
                'use_page_suffix' => false
            ),
            'domestic-students-fees-structure' => array(
                'name' => array(
                    array('file' => 'all-program', 'path' => 'assets/js/custom/'),
                ),
                'use_page_suffix' => false
            ),
            'international-students-fees-structure' => array(
                'name' => array(
                    array('file' => 'all-program', 'path' => 'assets/js/custom/'),
                ),
                'use_page_suffix' => false
            ),
            'inbound-programs' => array(
                'name' => array(
                    array('file' => 'cycletab', 'path' => 'assets/js/custom/'),
                    array('file' => 'accordion-global', 'path' => 'assets/js/custom/'),
                    array('file' => 'card-animation', 'path' => 'assets/js/custom/'),
                    array('file' => 'zoom-card', 'path' => 'assets/js/custom/'),
                ),
                'use_page_suffix' => false
            ),
            'life-at-pu' => array(
                'name' => array(
                    array('file' => 'cycletab', 'path' => 'assets/js/custom/'),
                ),
                'use_page_suffix' => false
            ),
            'how-to-apply' => array(
                'name' => array(
                    array('file' => 'cycletab', 'path' => 'assets/js/custom/'),
                    array('file' => 'explore', 'path' => 'assets/js/custom/'),
                ),
                'use_page_suffix' => false
            ),
            'all-programs' => array(
                'name' => array(
                    array('file' => 'cycletab', 'path' => 'assets/js/custom/'),
                    array('file' => 'all-program', 'path' => 'assets/js/custom/'),
                ),
                'use_page_suffix' => false
            ),
            'faculties-institutes' => array(
                'name' => array(
                    array('file' => 'related-boxes', 'path' => 'assets/js/custom/'),
                ),
                'use_page_suffix' => false
            ),
            'scholarships-at-pu' => array(
                'name' => array(
                    array('file' => 'cycletab', 'path' => 'assets/js/custom/'),
                ),
                'use_page_suffix' => false
            ),
            'living-at-pu' => array(
                'name' => array(
                    array('file' => 'cycletab', 'path' => 'assets/js/custom/'),
                    array('file' => 'scrollspy-facilities', 'path' => 'assets/js/custom/'),
                    array('file' => 'find-home', 'path' => 'js/'),
                ),
                'use_page_suffix' => false
            ),
			'international-admissions' => array(
                'name' => array(
                    array('file' => 'cycletab', 'path' => 'assets/js/custom/'),
                    
                ),
                'use_page_suffix' => false
            ),
			'international-relations' => array(
                'name' => array(
                    array('file' => 'owl-carousel', 'path' => 'assets/js/custom/'),
                    array('file' => 'accordion-global', 'path' => 'assets/js/custom/'),

                ),
                'use_page_suffix' => false
            ),
			 'competitive-exam' => array(
                'name' => array(
                    array('file' => 'cycletab', 'path' => 'assets/js/custom/'),
					array('file' => 'accordion-global', 'path' => 'assets/js/custom/'),
                ),
                'use_page_suffix' => false
            ),
			 'women-development-cell' => array(
                'name' => array(
                    array('file' => 'about-modal', 'path' => 'assets/js/custom/'),
                    array('file' => 'read_more', 'path' => 'assets/js/custom/'),
                ),
                'use_page_suffix' => false
            ),
			'educational-events-at-pu' => array(
                'name' => array(
                    array('file' => 'scrollspy-facilities', 'path' => 'assets/js/custom/'),
                    array('file' => 'video', 'path' => 'assets/js/custom/'),
                ),
                'use_page_suffix' => false
            ),
			'cultural-events-at-pu' => array(
                'name' => array(
                    array('file' => 'sticky', 'path' => 'assets/js/custom/'),
                    array('file' => 'video', 'path' => 'assets/js/custom/'),
                ),
                'use_page_suffix' => false
            ),
			
        ),
        'template-pid-dynamic-page.php' => array(
            'default' => array(
                'name' => array(
                    array('file' => 'banner-animation', 'path' => 'assets/js/custom/'),
                    array('file' => 'video', 'path' => 'assets/js/custom/'),
                    array('file' => 'scale-image', 'path' => 'assets/js/custom/'),
                    array('file' => 'explore-card-animation', 'path' => 'assets/js/custom/'),
                    array('file' => 'pid-video', 'path' => 'assets/js/custom/')
                ),
                'use_page_suffix' => false
            )
        ),
    );

    return isset($maps[$template]) ? $maps[$template] : array(
        'default' => array(
            'name' => array(array('file' => 'main')),
            'use_page_suffix' => false
        )
    );
}

add_filter('acf/load_field/name=css_file', function ($field) {
    $template = get_page_template_slug();
    $css_file_map = parul_get_css_file_map($template);
    $field['choices'] = array();
    foreach ($css_file_map as $slug => $file_data) {
        $file_name = $file_data['name'];
        $label = str_replace('-', ' ', $file_name);
        $label = ucwords($label);
        $field['choices'][$file_name] = $label;
    }
    $field['choices']['default'] = 'Default';
    return $field;
});

// Dynamically populate ACF js_file field choices based on template
add_filter('acf/load_field/name=js_file', function ($field) {
    $template = get_page_template_slug();
    $js_file_map = parul_get_js_file_map($template);
    $field['choices'] = array();

    foreach ($js_file_map as $slug => $file_data) {
        $entries = (array) $file_data['name'];
        foreach ($entries as $entry) {
            // If it's a string, convert it to array format
            if (!is_array($entry)) {
                $entry = ['file' => $entry];
            }

            $file_name = $entry['file'];
            $label = ucwords(str_replace('-', ' ', $file_name));
            $field['choices'][$file_name] = $label;
        }
    }

    $field['choices']['default'] = 'Default';
    return $field;
});

add_action('dp_duplicate_page', function ($new_post_id, $old_post) {
    $css_file = get_field('css_file', $old_post->ID);
    if ($css_file) {
        update_field('css_file', $css_file, $new_post_id);
    }

    $js_file = get_field('js_file', $old_post->ID);
    if ($js_file) {
        update_field('js_file', $js_file, $new_post_id);
    }
    $original_slug = $old_post->post_name;
    if ($original_slug) {
        update_post_meta($new_post_id, 'original_slug', $original_slug);
    }
}, 10, 2);



// RVS Functions
require get_template_directory() . '/inc/rvs-functions.php';

// Remove here pu-placement-events
require get_template_directory() . '/inc/shortcode-functions.php';

//Custom Functions
require get_template_directory() . '/inc/custom-functions.php';

require_once get_template_directory() . '/inc/international-form-leads.php';

// Include International Leads REST API
require_once get_template_directory() . '/inc/international-leads-api.php';

//Admission Officess API
require get_template_directory() . '/inc/admission-offices-api.php';

//Newsletter Email API
require get_template_directory() . '/inc/subscribe-pumirror-functions.php';

//PID Functions
require get_template_directory() . '/inc/pid-functions.php';

require get_template_directory() . '/inc/pid-asset-control.php';


//Faculty Directories Campus Faculty API, Visitor , International Faculty Code here
require get_template_directory() . '/inc/faculty-directory-ajax.php';


// Blog Page Ajax Code Here
require get_template_directory() . '/inc/blog-page-ajax.php';

// Sports New Page Ajax Code Here
require get_template_directory() . '/inc/sports-page-ajax.php';

/**
 * Clear faculties directory transients when an expert is added, updated, or deleted.
 */
function parul_clear_faculties_directory_transients($post_id) {
    // If this is just a revision, don't clear cache
    if (wp_is_post_revision($post_id)) {
        return;
    }

    // Clear the transients
    delete_transient('faculties_directory_profile_counts_v4');
    delete_transient('faculties_directory_profile_counts');
    delete_transient('faculties_directory_exec_members');
    delete_transient('faculties_directory_non_campus');
}
add_action('save_post_experts', 'parul_clear_faculties_directory_transients');
add_action('delete_post_experts', 'parul_clear_faculties_directory_transients');
add_action('wp_trash_post_experts', 'parul_clear_faculties_directory_transients');


/**
 * 1) REGISTER "AUTHOR" CUSTOM POST TYPE
 * This becomes your admin-side module: Dashboard > Authors
 */
// add_action('init', function () {
//     register_post_type('author', [
//         'label'         => 'Authors',
//         'labels'        => [
//             'name'          => 'Authors',
//             'singular_name' => 'Author',
//             'add_new_item'  => 'Add New Author',
//             'edit_item'     => 'Edit Author',
//             'all_items'     => 'All Authors',
//         ],
//         'public'        => false,   // not a front-end post type
//         'show_ui'       => true,    // but visible in wp-admin
//         'show_in_menu'  => true,
//         'menu_icon'     => 'dashicons-admin-users',
//         'menu_position' => 20,
//         'supports'      => ['title', 'thumbnail'], // Title = Author Name
//     ]);
// });

/**
 * 2) ADD "DESCRIPTION" AND "LINK" FIELDS
 * (Simple meta box — no ACF Pro dependency needed for this part)
 */
add_action('add_meta_boxes', function () {
    add_meta_box(
        'author_details_box',
        'Author Details',
        'render_author_details_box',
        'author',
        'normal',
        'high'
    );
});

function render_author_details_box($post) {
    wp_nonce_field('save_author_details', 'author_details_nonce');

    $description = get_post_meta($post->ID, 'author_description', true);
    $link        = get_post_meta($post->ID, 'author_link', true);
    ?>
    <p>
        <label for="author_description"><strong>Description</strong></label><br>
        <textarea id="author_description" name="author_description" rows="4" style="width:100%;"><?php echo esc_textarea($description); ?></textarea>
    </p>
    <p>
        <label for="author_link"><strong>Link</strong></label><br>
        <input type="url" id="author_link" name="author_link" value="<?php echo esc_url($link); ?>" style="width:100%;" placeholder="https://example.com">
    </p>
    <?php
}

/**
 * 3) SAVE THE CUSTOM FIELDS
 */
add_action('save_post_author', function ($post_id) {
    if (!isset($_POST['author_details_nonce']) ||
        !wp_verify_nonce($_POST['author_details_nonce'], 'save_author_details')) {
        return;
    }
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    if (isset($_POST['author_description'])) {
        update_post_meta($post_id, 'author_description', sanitize_textarea_field($_POST['author_description']));
    }
    if (isset($_POST['author_link'])) {
        update_post_meta($post_id, 'author_link', esc_url_raw($_POST['author_link']));
    }
});

/**
 * 4) SHOW DESCRIPTION & LINK AS COLUMNS IN THE AUTHORS LIST TABLE
 * (Just for convenience when viewing Dashboard > Authors)
 */
add_filter('manage_author_posts_columns', function ($columns) {
    $columns['author_description'] = 'Description';
    $columns['author_link']        = 'Link';
    return $columns;
});

add_action('manage_author_posts_custom_column', function ($column, $post_id) {
    if ($column === 'author_description') {
        echo esc_html(wp_trim_words(get_post_meta($post_id, 'author_description', true), 12));
    }
    if ($column === 'author_link') {
        $link = get_post_meta($post_id, 'author_link', true);
        if ($link) {
            echo '<a href="' . esc_url($link) . '" target="_blank">' . esc_html($link) . '</a>';
        }
    }
}, 10, 2);

/**
 * 5) POPULATE THE ACF SELECT FIELD DYNAMICALLY
 * -------------------------------------------------------------
 * IMPORTANT: In ACF, change the "author_name" field's
 * Field Type from Text -> Select, and leave "Choices" empty.
 * This hook fills the choices automatically from PUBLISHED
 * authors only.
 * -------------------------------------------------------------
 */
add_filter('acf/load_field/name=author_select', function ($field) {
    $field['choices'] = [];

    $authors = get_posts([
        'post_type'      => 'author',
        'post_status'    => 'publish',   // only saved/published authors appear
        'posts_per_page' => -1,
        'orderby'        => 'title',
        'order'          => 'ASC',
    ]);

    foreach ($authors as $author) {
        // Key = Author post ID, Value = Author Name (shown in dropdown)
        $field['choices'][$author->ID] = $author->post_title;
    }

    // Optional: placeholder if no author selected yet
    if (empty($field['choices'])) {
        $field['choices'][''] = 'No authors found — add one first';
    }

    return $field;
});

/**
 * 6) HELPER FUNCTION — use this on the front end (single.php, etc.)
 * to pull an author's Description/Link once you have the selected
 * ACF value (which will be the Author's post ID).
 *
 * Example usage in your theme template:
 *
 *   $author_id = get_field('author_name'); // returns the post ID
 *   $author    = get_author_details($author_id);
 *   echo $author['name'];
 *   echo $author['description'];
 *   echo $author['link'];
 */
function get_author_details($author_id) {
    if (!$author_id) {
        return null;
    }
    return [
        'name'        => get_the_title($author_id),
        'description' => get_post_meta($author_id, 'author_description', true),
        'link'        => get_post_meta($author_id, 'author_link', true),
    ];
}




/* Conference Page Dropdown and Search functionality */

add_action('wp_ajax_filter_conferences', 'ce_filter_conferences_handler');
add_action('wp_ajax_nopriv_filter_conferences', 'ce_filter_conferences_handler');

function ce_filter_conferences_handler() {
    global $wpdb;

    $search            = isset($_POST['search']) ? sanitize_text_field($_POST['search']) : '';
    $edition_type      = isset($_POST['edition_type']) ? sanitize_text_field($_POST['edition_type']) : '';
    $conference_year   = isset($_POST['conference_year']) ? sanitize_text_field($_POST['conference_year']) : '';
    $category_slug     = isset($_POST['conference_category']) ? sanitize_text_field($_POST['conference_category']) : '';
    $attendance_mode   = isset($_POST['attendance_mode']) ? sanitize_text_field($_POST['attendance_mode']) : '';

    $meta_query = array('relation' => 'AND');

    if (!empty($edition_type)) {
        $meta_query[] = array(
            'key'     => 'edition_type',
			'value'   =>  $edition_type,
            'compare' => 'LIKE'
        );
    }

    if (!empty($attendance_mode)) {
        $meta_query[] = array(
            'key'     => 'attendance_mode',
            'value'   => $attendance_mode,
            'compare' => 'LIKE'
        );
    }

    if (!empty($conference_year)) {
        $meta_query[] = array(
            'key'     => 'conference_end_date',
            'value'   => $conference_year,
            'compare' => 'LIKE'
        );
    }

    $tax_query = array();
    if (!empty($category_slug)) {
        $tax_query[] = array(
            'taxonomy' => 'conference-category',
            'field'    => 'slug',
            'terms'    => $category_slug,
        );
    }

    $args = array(
        'post_type'      => 'conference',
        'posts_per_page' => -1,
        'post_status'    => 'publish',
        'meta_query'     => $meta_query,
        'tax_query'      => $tax_query,
    );

    // Search Logic (Title, ACF short_title, Taxonomy)
    if (!empty($search)) {
        $matching_post_ids = array();

        // 1. Post Title Match
        $title_ids = $wpdb->get_col($wpdb->prepare(
            "SELECT ID FROM {$wpdb->posts} WHERE post_type = 'conference' AND post_status = 'publish' AND post_title LIKE %s",
            '%' . $wpdb->esc_like($search) . '%'
        ));
        if (!empty($title_ids)) {
            $matching_post_ids = array_merge($matching_post_ids, $title_ids);
        }

        // 2. ACF short_title Match
        $short_title_ids = $wpdb->get_col($wpdb->prepare(
            "SELECT post_id FROM {$wpdb->postmeta} WHERE meta_key = 'short_title' AND meta_value LIKE %s",
            '%' . $wpdb->esc_like($search) . '%'
        ));
        if (!empty($short_title_ids)) {
            $matching_post_ids = array_merge($matching_post_ids, $short_title_ids);
        }

        // 3. Taxonomy Term Match
        $term_ids = $wpdb->get_col($wpdb->prepare(
            "SELECT tr.object_id FROM {$wpdb->term_relationships} tr 
             INNER JOIN {$wpdb->term_taxonomy} tt ON tr.term_taxonomy_id = tt.term_taxonomy_id 
             INNER JOIN {$wpdb->terms} t ON tt.term_id = t.term_id 
             WHERE tt.taxonomy = 'conference-category' AND t.name LIKE %s",
            '%' . $wpdb->esc_like($search) . '%'
        ));
        if (!empty($term_ids)) {
            $matching_post_ids = array_merge($matching_post_ids, $term_ids);
        }

        $matching_post_ids = array_unique($matching_post_ids);

        if (!empty($matching_post_ids)) {
            $args['post__in'] = $matching_post_ids;
        } else {
            $args['post__in'] = array(0);
        }
    }

    $conference_query = new WP_Query($args);

    if ($conference_query->have_posts()) {
        $posts = $conference_query->posts;

        usort($posts, function($a, $b) {
            $edition_a_meta = get_post_meta($a->ID, 'edition_type', true);
            $edition_b_meta = get_post_meta($b->ID, 'edition_type', true);

            $data_a = maybe_unserialize($edition_a_meta);
            $data_b = maybe_unserialize($edition_b_meta);

            $edition_a = is_array($data_a) ? ($data_a['value'] ?? '') : $data_a;
            $edition_b = is_array($data_b) ? ($data_b['value'] ?? '') : $data_b;

            if ($edition_a === 'Upcoming editions' && $edition_b !== 'Upcoming editions') {
                return -1;
            }
            if ($edition_a !== 'Upcoming editions' && $edition_b === 'Upcoming editions') {
                return 1;
            }

            $date_a = strtotime(get_post_meta($a->ID, 'conference_start_date', true) ?: '0');
            $date_b = strtotime(get_post_meta($b->ID, 'conference_start_date', true) ?: '0');

            return $date_a <=> $date_b;
        });

        ob_start();
        foreach ($posts as $post_obj) :
            $post_id = $post_obj->ID;
            $post_title = get_the_title($post_id);

            // Explicit metadata extractions to avoid undefined errors
            $short_title          = get_post_meta($post_id, 'short_title', true);
            $edition_type_meta    = get_post_meta($post_id, 'edition_type', true);
            $edition_data         = maybe_unserialize($edition_type_meta);
            $edition_type         = is_array($edition_data) ? ($edition_data['label'] ?? $edition_data['value'] ?? '') : $edition_type_meta;

            $attendance_mode_meta = get_post_meta($post_id, 'attendance_mode', true);
            $attendance_data      = maybe_unserialize($attendance_mode_meta);
            $attendance_mode      = is_array($attendance_data) ? ($attendance_data['label'] ?? $attendance_data['value'] ?? '') : $attendance_mode_meta;

            $start_date           = get_post_meta($post_id, 'conference_start_date', true);
            $end_date             = get_post_meta($post_id, 'conference_end_date', true);
            $short_description    = get_post_meta($post_id, 'post_short_description', true);
            $official_website_url = get_post_meta($post_id, 'official_conference_website_link', true);

            $date_display = '';
            $end_year     = date('Y');

            if (!empty($start_date) && !empty($end_date)) {
                $s_time = strtotime($start_date);
                $e_time = strtotime($end_date);

                if ($s_time && $e_time) {
                    $start_day   = date('j', $s_time);
                    $start_month = date('M', $s_time);
                    $start_year  = date('Y', $s_time);

                    $end_day   = date('j', $e_time);
                    $end_month = date('M', $e_time);
                    $end_year  = date('Y', $e_time);

                    if ($start_month === $end_month && $start_year === $end_year) {
                        $date_display = $start_day . '–' . $end_day . ' ' . $end_month . ' ' . $end_year;
                    } elseif ($start_year === $end_year) {
                        $date_display = $start_day . ' ' . $start_month . ' – ' . $end_day . ' ' . $end_month . ' ' . $end_year;
                    } else {
                        $date_display = $start_day . ' ' . $start_month . ' ' . $start_year . ' – ' . $end_day . ' ' . $end_month . ' ' . $end_year;
                    }
                } else {
                    $date_display = esc_html($start_date) . ' – ' . esc_html($end_date);
                }
            } elseif (!empty($start_date)) {
                $s_time = strtotime($start_date);
                $date_display = $s_time ? date('j M Y', $s_time) : esc_html($start_date);
                if ($s_time) $end_year = date('Y', $s_time);
            } elseif (!empty($end_date)) {
                $e_time = strtotime($end_date);
                $date_display = $e_time ? date('j M Y', $e_time) : esc_html($end_date);
                if ($e_time) $end_year = date('Y', $e_time);
            }

            $terms = get_the_terms($post_id, 'conference-category');
            $term_names = array();
            if (!empty($terms) && !is_wp_error($terms)) {
                foreach ($terms as $term) {
                    $term_names[] = $term->name;
                }
            }
            $category_list = !empty($term_names) ? implode(', ', $term_names) : 'Conference';

            $collapse_id = 'ceCollapseCard' . $post_id;

            $dtstart_ics = !empty($start_date) ? date('Ymd', strtotime($start_date)) : '';
            $dtend_ics   = !empty($end_date) ? date('Ymd', strtotime($end_date)) : $dtstart_ics;
            $dtstamp_ics = gmdate('Ymd\THis\Z');

            $short_title_clean = !empty($short_title) ? strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $short_title)) : 'conference';
            $location_clean    = 'Parul University, Vadodara, Gujarat, India (hybrid participation)';
            $official_url_ics  = !empty($official_website_url) ? esc_url($official_website_url) : 'https://www.puconferences.com/';

            $ics_data  = "BEGIN:VCALENDAR\r\n";
            $ics_data .= "VERSION:2.0\r\n";
            $ics_data .= "PRODID:-//Parul University//Conference Directory//EN\r\n";
            $ics_data .= "CALSCALE:GREGORIAN\r\n";
            $ics_data .= "METHOD:PUBLISH\r\n";
            $ics_data .= "BEGIN:VEVENT\r\n";
            $ics_data .= "UID:" . $short_title_clean . "-" . $end_year . "@paruluniversity.ac.in\r\n";
            $ics_data .= "DTSTAMP:" . $dtstamp_ics . "\r\n";
            $ics_data .= "DTSTART;VALUE=DATE:" . $dtstart_ics . "\r\n";
            $ics_data .= "DTEND;VALUE=DATE:" . $dtend_ics . "\r\n";
            $ics_data .= "SUMMARY:" . strtoupper($short_title_clean) . " " . $end_year . " | " . get_the_title($post_id) . "\r\n";
            $ics_data .= "DESCRIPTION:" . str_replace(array("\r", "\n"), "\\n", (string)$short_description) . "\\nDates as published. Please confirm the programme with the organiser. Downloading dates is not registration.\\n" . $official_url_ics . "\r\n";
            $ics_data .= "LOCATION:" . $location_clean . "\r\n";
            $ics_data .= "URL:" . $official_url_ics . "\r\n";
            $ics_data .= "END:VEVENT\r\n";
            $ics_data .= "END:VCALENDAR";

            $ics_filename = $short_title_clean . '-' . $end_year . '.ics';
            ?>
            <div class="ce-slide-item">
                            <div class="ce-card-gradient-border">
                                <div class="ce-card-inner-wrapper d-flex flex-column">
                                    
                                    <?php if (has_post_thumbnail()) : ?>
                                        <div class="ce-card-banner overflow-hidden position-relative" >
                                            <?php the_post_thumbnail('medium_large', array('class' => 'img-fluid w-100 object-fit-cover', 'style' => 'height: 222px;', 'alt' => get_the_title($post_id))); ?>
                                        </div>
                                    <?php else : ?>
                                        <div class="ce-bg-navy-dark text-white p-4">
                                            <span class="badge ce-bg-yellow-bright text-dark rounded-pill fw-bold mb-3 px-3 py-1.5" style="font-size: 0.68rem;">
                                                Parul University / Conferences
                                            </span>
                                            <h2 class="h3 fw-extrabold mb-3 text-white" style="letter-spacing: -0.02em;">
                                                <?php echo !empty($short_title) ? esc_html($short_title) : esc_html(get_the_title($post_id)); ?>
                                            </h2>
                                            <div class="d-flex justify-content-between align-items-center small text-light opacity-75" style="font-size: 0.72rem;">
                                                <span><?php echo esc_html($category_list); ?></span>
                                                <span class="fw-bold"><?php echo esc_html($end_year); ?></span>
                                            </div>
                                        </div>
                                    <?php endif; ?>

                                    <div class="p-4 d-flex flex-column flex-grow-1">
                                        
                                        <?php if (!empty($edition_type)) : ?>
                                            <span class="badge ce-bg-navy-dark text-white rounded-pill fw-semibold mb-3 px-3 py-1.5 align-self-start" style="font-size: 0.68rem;">
                                                <?php echo esc_html($edition_type); ?>
                                            </span>
                                        <?php endif; ?>

                                        <h3 class="h6 fw-bold mb-3 ce-text-title-purple leading-snug" style="font-size: 0.92rem;">
                                            <?php echo get_the_title($post_id); ?>
                                        </h3>

                                        <?php if ($date_display) { ?>
                                            <div class="d-flex align-items-center text-dark fw-bold small mb-3" style="font-size: 0.78rem;">
                                                <i class="fa-regular fa-calendar me-2"></i>
                                                <span><?php echo esc_html($date_display); ?></span>
                                            </div>
                                        <?php } else { ?> 
										<div class="d-flex align-items-center text-dark fw-bold small mb-3" style="font-size: 0.78rem;">
                                                <i class="fa-regular fa-calendar me-2"></i>
                                                <span>Event date not recorded</span>
                                            </div>
										<?php } ?>

                                        <?php if (!empty($short_description)) : ?>
                                            <p class="text-secondary small mb-3" style="font-size: 0.75rem; line-height: 1.5;">
                                                <?php echo esc_html($short_description); ?>
                                            </p>
                                        <?php endif; ?>

                                        <div class="mb-3 small" style="min-height:94px; font-size: 0.72rem;">
                                            <?php if (have_rows('organiser', $post_id)) : 
                                                $org_names = array();
                                                while (have_rows('organiser', $post_id)) : the_row(); 
                                                    $organiser_name = get_sub_field("organiser_list");
                                                    if (!empty($organiser_name)) {
                                                        $org_names[] = esc_html($organiser_name);
                                                    }
                                                endwhile; 

                                                if (!empty($org_names)) :
                                            ?>
                                                    <div class="row g-1 mb-1">
                                                        <div class="col-3 text-secondary">Organiser</div>
                                                        <div class="col-9 fw-bold text-dark">
                                                            <?php echo implode(', ', $org_names); ?>
                                                        </div>
                                                    </div>
                                                <?php endif; ?>
                                            <?php endif; ?>

                                            <?php if (!empty($attendance_mode)) : ?>
                                                <div class="row g-1">
                                                    <div class="col-3 text-secondary">Format</div>
                                                    <div class="col-9 fw-bold text-dark"><?php echo esc_html($attendance_mode); ?></div>
                                                </div>
                                            <?php endif; ?>
                                        </div>

                                        <?php if (have_rows('conference_tag', $post_id)) : ?>
                                            <div class="d-flex flex-wrap align-items-start gap-1 mb-4" style="min-height: 88px; border-bottom: 1px solid; border-image: linear-gradient(90deg, #000000 0%, rgba(102, 102, 102, 0) 100%) 1;">
                                                <?php while (have_rows('conference_tag', $post_id)) : the_row(); 
                                                    $tag_name = get_sub_field('tag_list');
                                                    if (!empty($tag_name)) :
                                                ?>
                                                    <span class="border rounded-pill px-2.5 py-0.5 text-secondary bg-white" style="font-size: 0.65rem;">
                                                        <?php echo esc_html($tag_name); ?>
                                                    </span>
                                                <?php 
                                                    endif;
                                                endwhile; 
                                                ?>
                                            </div>
                                        <?php endif; ?>

                                        <div class="mt-auto pt-2">
                                            <div class="d-flex flex-column gap-2">
                                                <?php if (!empty($official_website_url)) : ?>
                                                    <a href="<?php echo esc_url($official_website_url); ?>" target="_blank" class="ce-btn-yellow-pill">
                                                        <span>Official conference website</span>
														<!--                                                         <i class="fa-solid fa-arrow-right style-micro"></i> -->
                                                        <img src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/09/right-arrow-conference.svg" />
                                                    </a>
                                                <?php endif; ?>

                                                <button type="button" class="ce-btn-yellow-pill" data-bs-toggle="collapse" data-bs-target="#<?php echo esc_attr($collapse_id); ?>" aria-expanded="false" aria-controls="<?php echo esc_attr($collapse_id); ?>">
                                                    <span>Conference details & resources</span>
                                                    <span class="ce-toggle-icon fw-bold fs-6">+</span>
                                                </button>
                                            </div>

                                            <div id="<?php echo esc_attr($collapse_id); ?>" class="collapse">
                                                <?php if (!empty(get_field('conference_details_and_resources', $post_id))) : ?>
                                                    <div class="ce-collapse-body">
                                                        <p class="mb-3">
                                                            <?php echo get_field('conference_details_and_resources', $post_id); ?>
                                                        </p>
                                                    </div>
                                                <?php endif; ?>
                                                
                                                <?php if (!empty(get_field('who_the_conference_is_for', $post_id))) : ?>
                                                    <div class="mb-3">
                                                        <div class="fw-bold text-dark mb-1">Who the conference is for</div>
                                                        <p class="mb-0 text-muted">
                                                            <?php echo get_field('who_the_conference_is_for', $post_id); ?>
                                                        </p>
                                                    </div>
                                                <?php endif; ?>
                                                
                                                <?php if (have_rows('published_date', $post_id)) : ?>
                                                    <div class="mb-3">
                                                        <div class="fw-bold text-dark mb-2">Published dates</div>
                                                        <div class="border-top border-bottom py-2">
                                                            <?php 
                                                            $index = 0;
                                                            while (have_rows('published_date', $post_id)) : the_row(); 
                                                                $pub_title = get_sub_field('title');
                                                                $pub_date  = get_sub_field('date');

                                                                if (!empty($pub_date)) {
                                                                    $timestamp = strtotime($pub_date);
                                                                    if ($timestamp) {
                                                                        $pub_date = date('j M Y', $timestamp);
                                                                    }
                                                                }
                                                            ?>
                                                                <div class="d-flex justify-content-between text-muted <?php echo ($index > 0) ? 'mt-1' : ''; ?>">
                                                                    <span><?php echo esc_html($pub_title); ?></span>
                                                                    <span class="fw-bold text-dark"><?php echo esc_html($pub_date); ?></span>
                                                                </div>
                                                            <?php 
                                                                $index++;
                                                            endwhile; 
                                                            ?>
                                                        </div>
                                                    </div>
                                                <?php endif; ?>
                                                
                                                <?php if (!empty(get_field('published_date_short_description', $post_id))) : ?>
                                                    <div class="mb-3">
                                                        <p class="mb-3">
                                                            <?php echo get_field('published_date_short_description', $post_id); ?>
                                                        </p>
                                                    </div>
                                                <?php endif; ?>
                                                
                                                <?php if (!empty(get_field('publication_information', $post_id))) : ?>
                                                    <div class="mb-3">
                                                        <div class="fw-bold text-dark mb-2">Publication information</div>
                                                        <p class="mb-3">
                                                            <?php echo get_field('publication_information', $post_id); ?>
                                                        </p>
                                                    </div>
                                                <?php endif; ?>
                                                
                                                <?php if (have_rows('programme_submissions_&_official_resources', $post_id)) : ?>
                                                    <div class="pt-2 border-top">
                                                        <div class="fw-bold text-dark mb-2">Programme, submissions & official resources</div>
                                                        <ul class="list-unstyled mb-0">
                                                            <?php while (have_rows('programme_submissions_&_official_resources', $post_id)) : the_row(); 
                                                                $prog_title = get_sub_field('program_title');
                                                                $prog_url   = get_sub_field('program_url');

                                                                if (!empty($prog_title)) :
                                                                    $link = !empty($prog_url) ? esc_url($prog_url) : '#';
                                                            ?>
                                                                <li class="mb-1">
                                                                    <a href="<?php echo $link; ?>" class="ce-text-wine-detail fw-bold text-decoration-underline" <?php echo ($link !== '#') ? 'target="_blank"' : ''; ?>>
                                                                        <?php echo esc_html($prog_title); ?>
                                                                    </a>
                                                                </li>
                                                            <?php 
                                                                endif;
                                                            endwhile; 
                                                            ?>
                                                        </ul>
                                                    </div>
                                                <?php endif; ?>
                                                
                                                <?php 
                                                $field_name = 'related_articles_&_session_reports';
                                                if (have_rows($field_name, $post_id)) : 
                                                ?>
                                                    <div class="pt-2 border-top">
                                                        <div class="fw-bold text-dark mb-2">Related articles & session reports</div>
                                                        <ul class="list-unstyled mb-0">
                                                            <?php while (have_rows($field_name, $post_id)) : the_row(); 
                                                                $rel_title  = get_sub_field('related_title');
                                                                $rel_url    = get_sub_field('related_url');
                                                                $rel_author = get_sub_field('related_author');

                                                                if (!empty($rel_title)) :
                                                                    $link = !empty($rel_url) ? esc_url($rel_url) : '#';
                                                            ?>
                                                                <li class="mb-1">
                                                                    <a href="<?php echo $link; ?>" class="ce-text-wine-detail fw-bold text-decoration-underline" <?php echo ($link !== '#') ? 'target="_blank"' : ''; ?>>
                                                                        <?php echo esc_html($rel_title); ?>
                                                                    </a>
                                                                    <?php if (!empty($rel_author)) : ?>
                                                                        <span class="text-muted ms-1"><?php echo esc_html($rel_author); ?></span>
                                                                    <?php endif; ?>
                                                                </li>
                                                            <?php 
                                                                endif;
                                                            endwhile; 
                                                            ?>
                                                        </ul>
                                                    </div>
                                                <?php endif; ?>
                                                
                                                <?php if (!empty(get_field('organiser_enquiry', $post_id))) : ?>
                                                    <div class="pt-2 border-top">
                                                        <div class="fw-bold text-dark mb-2">Organiser enquiry</div>
                                                        <ul class="list-unstyled mb-0">
                                                            <li class="mb-1">
                                                                <a href="mailto:<?php echo esc_attr(get_field('organiser_enquiry', $post_id)); ?>" class="ce-text-wine-detail fw-bold text-decoration-underline"><?php echo esc_html(get_field('organiser_enquiry', $post_id)); ?></a>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                <?php endif; ?>
                                                
												<div class="mb-3 d-flex flex-column gap-1 pt-2">
													<?php if (!empty(get_field('copy_conference_link', $post_id))) : ?>
													<div class="fw-bold text-dark">
														<a href="<?php echo esc_url(get_field('copy_conference_link', $post_id)); ?>" target="_blank" class="ce-text-wine-detail fw-bold text-decoration-underline">
															Copy conference link
														</a>
													</div>
													<?php endif; ?>
													
													<?php 
													$current_date = date('Ymd');
													if (!empty($end_date) && intval($end_date) >= intval($current_date)) : 
													?>
													<div class="fw-bold text-dark">
														<a href="javascript:void(0);" 
														   class="ce-text-wine-detail fw-bold text-decoration-underline download-ics-btn" 
														   data-filename="<?php echo esc_attr($ics_filename); ?>" 
														   data-ics="<?php echo esc_attr($ics_data); ?>">
															Save dates to calendar
														</a>
													</div>
													<?php endif; ?>
													
												</div>
                                                
												
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
            <?php
        endforeach;

        $html = ob_get_clean();
        wp_send_json_success(array('html' => $html));
    } else {
        wp_send_json_success(array('html' => '<div class="p-4 text-center text-muted w-100">No conferences found.</div>'));
    }

    wp_die();
}



add_action( 'init', function () {

   register_post_type('pu_event', array(
    'labels' => array(
        'name'               => 'PU Events',
        'singular_name'      => 'PU Event',
        'add_new'            => 'Add New PU Event',
        'add_new_item'       => 'Add New PU Event',
        'edit_item'          => 'Edit PU Event',
        'new_item'           => 'New PU Event',
        'view_item'          => 'View PU Event',
        'search_items'       => 'Search PU Events',
        'not_found'          => 'No PU Events found',
        'not_found_in_trash' => 'No PU Events found in Trash',
        'all_items'          => 'All PU Events',
        'menu_name'          => 'PU Events',
    ),
        'public'        => true,
        'show_in_rest'  => true,
        'menu_icon'     => 'dashicons-calendar-alt',
        'menu_position' => 20,
        'has_archive'   => false,
        'rewrite'       => array( 'slug' => 'events', 'with_front' => false ),
        'supports'      => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
    ) );

} );


/* =========================================================
   2. TAXONOMY: EVENT CATEGORY
========================================================= */

add_action( 'init', function () {

    register_taxonomy( 'pu_event_category', 'pu_event', array(
        'labels' => array(
            'name'          => 'Event Categories',
            'singular_name' => 'Event Category',
            'search_items'  => 'Search Categories',
            'all_items'     => 'All Categories',
            'edit_item'     => 'Edit Category',
            'add_new_item'  => 'Add New Category',
            'menu_name'     => 'Categories',
        ),
        'hierarchical'      => true,
        'public'            => true,
        'show_in_rest'      => true,
        'show_admin_column' => true,
        'rewrite'           => array( 'slug' => 'event-category', 'with_front' => false ),
    ) );

} );


/* =========================================================
   3. DEFAULT CATEGORIES (created once)
========================================================= */

add_action( 'init', function () {

    if ( get_option( 'pu_event_terms_seeded' ) ) {
        return;
    }

    $terms = array(
        'Academic & Professional',
        'Global Exposure',
        'Culture & Campus Traditions',
        'Faculty & University Life',
        'Technical & Innovation',
        'Entrepreneurship & Innovation',
        'Academic Calendar',
    );

    foreach ( $terms as $term ) {
        if ( ! term_exists( $term, 'pu_event_category' ) ) {
            wp_insert_term( $term, 'pu_event_category' );
        }
    }

    update_option( 'pu_event_terms_seeded', 1 );

}, 20 );


/* =========================================================
   4. META BOX: "EVENT DETAILS"
========================================================= */

add_action( 'add_meta_boxes', function () {

    add_meta_box(
        'pu_event_details',
        'Event Details',
        'pu_event_details_render',
        'pu_event',
        'normal',
        'high'
    );

} );

function pu_event_details_render( $post ) {

    wp_nonce_field( 'pu_event_details_save', 'pu_event_details_nonce' );

    $start     = get_post_meta( $post->ID, 'event_start_date', true );
    $end       = get_post_meta( $post->ID, 'event_end_date', true );
    $label     = get_post_meta( $post->ID, 'event_date_label', true );
    $tentative = get_post_meta( $post->ID, 'event_tentative', true );
    $faculty   = get_post_meta( $post->ID, 'event_faculty', true );
    $link_url  = get_post_meta( $post->ID, 'event_link_url', true );
    $link_text = get_post_meta( $post->ID, 'event_link_text', true );
    ?>
    <table class="form-table" role="presentation">

        <tr>
            <th><label for="event_start_date">Start date *</label></th>
            <td>
                <input type="date" id="event_start_date" name="event_start_date"
                       value="<?php echo esc_attr( $start ); ?>" required>
                <p class="description">Used to sort events and group them by month.</p>
            </td>
        </tr>

        <tr>
            <th><label for="event_end_date">End date</label></th>
            <td>
                <input type="date" id="event_end_date" name="event_end_date"
                       value="<?php echo esc_attr( $end ); ?>">
                <p class="description">Leave empty for a one-day event.</p>
            </td>
        </tr>

        <tr>
            <th><label for="event_date_label">Date text on card</label></th>
            <td>
                <input type="text" id="event_date_label" name="event_date_label" class="regular-text"
                       value="<?php echo esc_attr( $label ); ?>"
                       placeholder="2nd - 3rd July 2026">
                <p class="description">Exactly as it should appear on the card. If empty, it is built from the start and end dates.</p>
            </td>
        </tr>

        <tr>
            <th>Tentative</th>
            <td>
                <label>
                    <input type="checkbox" name="event_tentative" value="1" <?php checked( $tentative, '1' ); ?>>
                    Dates are tentative
                </label>
            </td>
        </tr>

        <tr>
            <th><label for="event_faculty">Faculty / Department</label></th>
            <td>
                <input type="text" id="event_faculty" name="event_faculty" class="regular-text"
                       value="<?php echo esc_attr( $faculty ); ?>"
                       placeholder="Faculty of Law">
            </td>
        </tr>

        <tr>
            <th><label for="event_link_url">Button link (optional)</label></th>
            <td>
                <input type="url" id="event_link_url" name="event_link_url" class="regular-text"
                       value="<?php echo esc_attr( $link_url ); ?>"
                       placeholder="https://">
                <p class="description">Only for events that have a page to explore.</p>
            </td>
        </tr>

        <tr>
            <th><label for="event_link_text">Button text (optional)</label></th>
            <td>
                <input type="text" id="event_link_text" name="event_link_text" class="regular-text"
                       value="<?php echo esc_attr( $link_text ); ?>"
                       placeholder="Explore Samvidhan Pe Charcha">
            </td>
        </tr>

    </table>
    <?php
}

add_action( 'save_post_pu_event', function ( $post_id ) {

    // Security checks
    if ( ! isset( $_POST['pu_event_details_nonce'] ) ||
         ! wp_verify_nonce( $_POST['pu_event_details_nonce'], 'pu_event_details_save' ) ) {
        return;
    }

    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
        return;
    }

    if ( ! current_user_can( 'edit_post', $post_id ) ) {
        return;
    }

    // Dates: accept only a real Y-m-d date
    foreach ( array( 'event_start_date', 'event_end_date' ) as $key ) {

        $value = isset( $_POST[ $key ] ) ? sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) : '';
        $valid = false;

        if ( preg_match( '/^(\d{4})-(\d{2})-(\d{2})$/', $value, $m ) ) {
            $valid = checkdate( (int) $m[2], (int) $m[3], (int) $m[1] );
        }

        if ( $valid ) {
            update_post_meta( $post_id, $key, $value );
        } else {
            delete_post_meta( $post_id, $key );
        }
    }

    // Text fields
    foreach ( array( 'event_date_label', 'event_faculty', 'event_link_text' ) as $key ) {

        $value = isset( $_POST[ $key ] ) ? sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) : '';

        if ( '' !== $value ) {
            update_post_meta( $post_id, $key, $value );
        } else {
            delete_post_meta( $post_id, $key );
        }
    }

    // URL
    $url = isset( $_POST['event_link_url'] ) ? esc_url_raw( wp_unslash( $_POST['event_link_url'] ) ) : '';

    if ( '' !== $url ) {
        update_post_meta( $post_id, 'event_link_url', $url );
    } else {
        delete_post_meta( $post_id, 'event_link_url' );
    }

    // Checkbox
    if ( ! empty( $_POST['event_tentative'] ) ) {
        update_post_meta( $post_id, 'event_tentative', '1' );
    } else {
        delete_post_meta( $post_id, 'event_tentative' );
    }

} );


/* =========================================================
   5. ADMIN LIST: DATE + FACULTY COLUMNS, SORT BY DATE
========================================================= */

add_filter( 'manage_pu_event_posts_columns', function ( $columns ) {

    $new = array();

    foreach ( $columns as $key => $label ) {

        $new[ $key ] = $label;

        if ( 'title' === $key ) {
            $new['pu_event_date']    = 'Event Date';
            $new['pu_event_faculty'] = 'Faculty / Department';
        }
    }

    return $new;
} );

add_action( 'manage_pu_event_posts_custom_column', function ( $column, $post_id ) {

    if ( 'pu_event_date' === $column ) {

        $label = get_post_meta( $post_id, 'event_date_label', true );
        $start = get_post_meta( $post_id, 'event_start_date', true );

        if ( $label ) {
            echo esc_html( $label );
        } elseif ( $start ) {
            echo esc_html( date_i18n( 'j M Y', strtotime( $start ) ) );
        } else {
            echo '<span style="color:#b32d2e;">Date missing</span>';
        }
    }

    if ( 'pu_event_faculty' === $column ) {
        $faculty = get_post_meta( $post_id, 'event_faculty', true );
        echo $faculty ? esc_html( $faculty ) : '&mdash;';
    }

}, 10, 2 );

add_filter( 'manage_edit-pu_event_sortable_columns', function ( $columns ) {
    $columns['pu_event_date'] = 'pu_event_date';
    return $columns;
} );

add_action( 'pre_get_posts', function ( $query ) {

    if ( ! is_admin() || ! $query->is_main_query() ) {
        return;
    }

    if ( 'pu_event' !== $query->get( 'post_type' ) ) {
        return;
    }

    $orderby = $query->get( 'orderby' );

    // Sort by event date when the column is clicked, and by default
    if ( 'pu_event_date' === $orderby || empty( $orderby ) ) {

        $query->set( 'meta_key', 'event_start_date' );
        $query->set( 'meta_type', 'DATE' );
        $query->set( 'orderby', 'meta_value' );

        if ( empty( $orderby ) ) {
            $query->set( 'order', 'ASC' );
        }
    }
} );

//============================================================================
// stop revisions for home page
//============================================================================

//1. Disable WordPress core revisions strictly for post 66719
add_filter( 'wp_revisions_to_keep', function( $num, $post ) {
    $post_id = is_object( $post ) ? $post->ID : (int) $post;
    if ( $post_id === 66691 ) {
        return 0; // Force 0 revisions for page 66691 only
    }
    return $num; // Keep default (2) for all other posts
}, 10, 2 );

// 2. Prevent ACF Pro from copying metadata into revisions ONLY for post 66691
add_filter( 'acf/should_insert_post_revision', function( $should_insert, $post ) {
    $post_id = is_object( $post ) ? $post->ID : (int) $post;

    // If saving post 66719 during a revision process, block ACF meta duplication
    if ( $post_id === 66691 && wp_is_post_revision( $post_id ) ) {
        return false;
    }

    return $should_insert;
}, 10, 2 );

// 3. Enforce a global 5-second cap on outbound cURL calls to prevent network hangs
add_filter( 'http_request_timeout', function() {
    return 5;
}, 999 );


//============================================================================
// Company Name Search consultancy_center_mou page
//============================================================================

