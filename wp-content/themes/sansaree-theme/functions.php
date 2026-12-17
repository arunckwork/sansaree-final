<?php
/**
 * sansaree-theme functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package sansaree-theme
 */

if (!defined('_S_VERSION')) {
	// Replace the version number of the theme on each release.
	define('_S_VERSION', '1.0.0');
}

/**
 * Sets up theme defaults and registers support for various WordPress features.
 *
 * Note that this function is hooked into the after_setup_theme hook, which
 * runs before the init hook. The init hook is too late for some features, such
 * as indicating support for post thumbnails.
 */
function sansaree_theme_setup()
{
	/*
	 * Make theme available for translation.
	 * Translations can be filed in the /languages/ directory.
	 * If you're building a theme based on sansaree-theme, use a find and replace
	 * to change 'sansaree-theme' to the name of your theme in all the template files.
	 */
	load_theme_textdomain('sansaree-theme', get_template_directory() . '/languages');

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
			'menu-1' => esc_html__('Primary', 'sansaree-theme'),
			'header-menu' => esc_html__('Header Menu', 'sansaree-theme'),
			'footer-menu' => esc_html__('Footer Menu', 'sansaree-theme'),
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
			'sansaree_theme_custom_background_args',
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

	// Declare WooCommerce support and product gallery features.
	add_theme_support('woocommerce');
	add_theme_support('wc-product-gallery-zoom');
	add_theme_support('wc-product-gallery-lightbox');
	add_theme_support('wc-product-gallery-slider');
}
add_action('after_setup_theme', 'sansaree_theme_setup');

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function sansaree_theme_content_width()
{
	$GLOBALS['content_width'] = apply_filters('sansaree_theme_content_width', 640);
}
add_action('after_setup_theme', 'sansaree_theme_content_width', 0);

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function sansaree_theme_widgets_init()
{
	register_sidebar(
		array(
			'name' => esc_html__('Sidebar', 'sansaree-theme'),
			'id' => 'sidebar-1',
			'description' => esc_html__('Add widgets here.', 'sansaree-theme'),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget' => '</section>',
			'before_title' => '<h2 class="widget-title">',
			'after_title' => '</h2>',
		)
	);
}
add_action('widgets_init', 'sansaree_theme_widgets_init');

/**
 * Enqueue scripts and styles.
 */
function sansaree_theme_scripts()
{
	wp_enqueue_style('sansaree-theme-style', get_stylesheet_uri(), array(), _S_VERSION);
	wp_style_add_data('sansaree-theme-style', 'rtl', 'replace');

	// Fonts
	wp_enqueue_style('sansaree-fonts', get_stylesheet_directory_uri() . '/fonts/fonts.css', array(), _S_VERSION);
	wp_enqueue_style('sansaree-font-icons', get_stylesheet_directory_uri() . '/fonts/font-icons.css', array(), _S_VERSION);

	// Vendor CSS
	wp_enqueue_style('sansaree-bootstrap', get_stylesheet_directory_uri() . '/css/bootstrap.min.css', array(), _S_VERSION);
	wp_enqueue_style('sansaree-swiper', get_stylesheet_directory_uri() . '/css/swiper-bundle.min.css', array(), _S_VERSION);
	wp_enqueue_style('sansaree-animate', get_stylesheet_directory_uri() . '/css/animate.css', array(), _S_VERSION);

	// Main stylesheet
	wp_enqueue_style('sansaree-styles', get_stylesheet_directory_uri() . '/css/styles.css', array(), _S_VERSION);

	// Font Awesome (external)
	wp_enqueue_style('sansaree-font-awesome', 'https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css', array(), '4.7.0');

	wp_enqueue_script('sansaree-theme-navigation', get_template_directory_uri() . '/js/navigation.js', array(), _S_VERSION, true);

	// Vendor JS (footer)
	wp_enqueue_script('sansaree-bootstrap-js', get_stylesheet_directory_uri() . '/js/bootstrap.min.js', array(), _S_VERSION, true);
	wp_enqueue_script('sansaree-jquery', get_template_directory_uri() . '/js/jquery.min.js', array(), _S_VERSION, true);
	wp_enqueue_script('sansaree-swiper-js', get_stylesheet_directory_uri() . '/js/swiper-bundle.min.js', array(), _S_VERSION, true);
	wp_enqueue_script('sansaree-carousel', get_stylesheet_directory_uri() . '/js/carousel.js', array('sansaree-swiper-js'), _S_VERSION, true);
	wp_enqueue_script('sansaree-bootstrap-select', get_stylesheet_directory_uri() . '/js/bootstrap-select.min.js', array('jquery'), _S_VERSION, true);
	wp_enqueue_script('sansaree-lazysize', get_stylesheet_directory_uri() . '/js/lazysize.min.js', array(), _S_VERSION, true);
	wp_enqueue_script('sansaree-wow', get_stylesheet_directory_uri() . '/js/wow.min.js', array(), _S_VERSION, true);
	wp_enqueue_script('sansaree-multiple-modal', get_stylesheet_directory_uri() . '/js/multiple-modal.js', array('jquery'), _S_VERSION, true);
	wp_enqueue_script('sansaree-main', get_stylesheet_directory_uri() . '/js/main.js', array('jquery'), _S_VERSION, true);

	// Expose admin-ajax.php URL to all front-end scripts.
	wp_localize_script('sansaree-main', 'sansaree_ajax', array(
		'ajax_url'          => admin_url('admin-ajax.php'),
		'quick_add_nonce'   => wp_create_nonce('sansaree_quick_add_nonce'),
		'quick_view_nonce'  => wp_create_nonce('sansaree_quick_view_nonce'),
		'cart_drawer_nonce' => wp_create_nonce('sansaree_cart_drawer_nonce'),
		'currency_symbol'   => html_entity_decode( get_woocommerce_currency_symbol(), ENT_QUOTES, 'UTF-8' ),
	));

	// Enqueue Load More, Quick Add, and Quick View handlers only on the Homepage custom template.
	if (is_page_template('custom-template.php/homepage.php')) {
		wp_enqueue_script(
			'sansaree-homepage-loadmore',
			get_stylesheet_directory_uri() . '/js/homepage-loadmore.js',
			array('jquery', 'sansaree-main'),
			_S_VERSION,
			true
		);
		wp_enqueue_script(
			'sansaree-quick-add',
			get_stylesheet_directory_uri() . '/js/quick-add.js',
			array('jquery', 'sansaree-main'),
			_S_VERSION,
			true
		);
		wp_enqueue_script(
			'sansaree-quick-view',
			get_stylesheet_directory_uri() . '/js/quick-view.js',
			array('jquery', 'sansaree-main', 'sansaree-swiper-js'),
			_S_VERSION,
			true
		);
	}

	if (is_singular() && comments_open() && get_option('thread_comments')) {
		wp_enqueue_script('comment-reply');
	}

	// Ensure WooCommerce cart fragments and cart drawer scripts are loaded site-wide
	if (class_exists('WooCommerce')) {
		wp_enqueue_script('wc-cart-fragments');
		wp_enqueue_script(
			'sansaree-cart-drawer',
			get_stylesheet_directory_uri() . '/js/cart-drawer.js',
			array('jquery', 'sansaree-main'),
			_S_VERSION,
			true
		);

		if (function_exists('is_product') && is_product()) {
			wp_enqueue_style(
				'sansaree-single-product',
				get_stylesheet_directory_uri() . '/css/single-product.css',
				array('sansaree-styles'),
				_S_VERSION
			);
			wp_enqueue_script(
				'sansaree-single-product',
				get_stylesheet_directory_uri() . '/js/single-product.js',
				array('jquery'),
				_S_VERSION,
				true
			);
		}

		if ((function_exists('is_shop') && is_shop()) || (function_exists('is_product_taxonomy') && is_product_taxonomy())) {
			wp_enqueue_style(
				'sansaree-shop-css',
				get_stylesheet_directory_uri() . '/css/shop.css',
				array('sansaree-styles'),
				_S_VERSION
			);
			wp_enqueue_script(
				'sansaree-nouislider',
				get_stylesheet_directory_uri() . '/js/nouislider.min.js',
				array(),
				_S_VERSION,
				true
			);
			wp_enqueue_script(
				'sansaree-shop-archive',
				get_stylesheet_directory_uri() . '/js/shop-archive.js',
				array('jquery', 'sansaree-nouislider'),
				_S_VERSION,
				true
			);
			wp_enqueue_script(
				'sansaree-quick-add',
				get_stylesheet_directory_uri() . '/js/quick-add.js',
				array('jquery', 'sansaree-main'),
				_S_VERSION,
				true
			);
			wp_enqueue_script(
				'sansaree-quick-view',
				get_stylesheet_directory_uri() . '/js/quick-view.js',
				array('jquery', 'sansaree-main', 'sansaree-swiper-js'),
				_S_VERSION,
				true
			);
		}

		if (function_exists('is_cart') && is_cart()) {
			wp_enqueue_style(
				'sansaree-cart-css',
				get_stylesheet_directory_uri() . '/css/cart.css',
				array('sansaree-styles'),
				_S_VERSION
			);
			wp_enqueue_script(
				'sansaree-cart-page',
				get_stylesheet_directory_uri() . '/js/cart-page.js',
				array('jquery'),
				_S_VERSION,
				true
			);
		}

		if (function_exists('is_checkout') && is_checkout()) {
			wp_enqueue_style(
				'sansaree-checkout-css',
				get_stylesheet_directory_uri() . '/css/checkout.css',
				array('sansaree-styles'),
				_S_VERSION
			);
		}
	}
}
add_action('wp_enqueue_scripts', 'sansaree_theme_scripts');

/**
 * Remove the default WooCommerce sidebar (Search, Recent Posts, Comments, etc.)
 * from single product pages.
 */
function sansaree_remove_single_product_sidebar()
{
	if (function_exists('is_product') && is_product()) {
		remove_action('woocommerce_sidebar', 'woocommerce_get_sidebar', 10);
	}
}
add_action('wp', 'sansaree_remove_single_product_sidebar');

/**
 * Implement the Custom Header feature.
 */
require get_template_directory() . '/inc/custom-header.php';

/**
 * Custom template tags for this theme.
 */
require get_template_directory() . '/inc/template-tags.php';

/**
 * Functions which enhance the theme by hooking into WordPress.
 */
require get_template_directory() . '/inc/template-functions.php';

/**
 * Customizer additions.
 */
require get_template_directory() . '/inc/customizer.php';

/**
 * Dynamic WooCommerce shopping cart drawer helpers & AJAX handlers.
 */
require get_template_directory() . '/inc/cart-drawer.php';

/**
 * Load Jetpack compatibility file.
 */
if (defined('JETPACK__VERSION')) {
	require get_template_directory() . '/inc/jetpack.php';
}

/**
 * Load Theme Options (ACF PRO fallback to Native WP Admin Settings).
 */
require get_template_directory() . '/inc/theme-options.php';

/**
 * Custom Post Type for Home Slider
 */

function create_home_slider_cpt()
{

	$args = array(
		'labels' => array(
			'name' => 'Home Sliders',
			'singular_name' => 'Home Slider'
		),
		'public' => true,
		'menu_icon' => 'dashicons-images-alt2',
		'supports' => array(
			'title',
			'thumbnail',
			'page-attributes'
		),
		'show_in_rest' => true,
		'has_archive' => false,
	);

	register_post_type('home_slider', $args);
}

add_action('init', 'create_home_slider_cpt');


/**
 * Custom Post Type for Announcements
 */

function create_announcements_cpt()
{

	$args = array(
		'labels' => array(
			'name' => 'Announcements',
			'singular_name' => 'Announcement'
		),
		'public' => true,
		'menu_icon' => 'dashicons-megaphone',
		'supports' => array(
			'title',
			// 'editor',
			// 'thumbnail',
			// 'page-attributes'
		),
		'show_in_rest' => true,
		'has_archive' => false,
	);

	register_post_type('announcements', $args);
}

add_action('init', 'create_announcements_cpt');

/**
 * Dynamically inject WooCommerce product categories (and their children)
 * as sub-menu items under the top-level "Shop" menu item.
 */
add_filter('wp_nav_menu_objects', 'sansaree_inject_categories_under_shop', 10, 2);

function sansaree_inject_categories_under_shop($items, $args)
{
	// Only run on our header menu
	if (!isset($args->theme_location) || $args->theme_location !== 'header-menu') {
		return $items;
	}

	// Find the "Shop" top-level menu item
	$shop_item = null;
	$shop_db_id = null;
	foreach ($items as $item) {
		if (strtolower(trim($item->title)) === 'shop' && (int) $item->menu_item_parent === 0) {
			$shop_item = $item;
			$shop_db_id = (int) $item->db_id;
			break;
		}
	}

	if (!$shop_db_id) {
		return $items; // No "Shop" item found — leave menu untouched
	}

	// Determine taxonomy: prefer WooCommerce product_cat, fallback to category
	$taxonomy = taxonomy_exists('product_cat') ? 'product_cat' : 'category';

	// Resolve IDs to exclude by slug — slugs are always lowercase/canonical,
	// unlike names which vary by locale ('Uncategorized' vs 'Uncategorised').
	$excluded_ids = array();
	foreach (array('uncategorized', 'uncategorised') as $slug) {
		$t = get_term_by('slug', $slug, $taxonomy);
		if ($t && !is_wp_error($t)) {
			$excluded_ids[] = $t->term_id;
		}
	}

	// Fetch top-level categories
	$top_cats = get_terms(array(
		'taxonomy' => $taxonomy,
		'parent' => 0,
		'hide_empty' => false,
		'orderby' => 'name',
		'order' => 'ASC',
		'exclude' => $excluded_ids,
	));

	if (is_wp_error($top_cats) || empty($top_cats)) {
		return $items;
	}

	// Build injected items — use a high fake ID range to avoid collisions
	$fake_id = 90000;
	$injected = array();

	foreach ($top_cats as $cat) {
		// Fetch children of this category
		$child_cats = get_terms(array(
			'taxonomy' => $taxonomy,
			'parent' => $cat->term_id,
			'hide_empty' => false,
			'orderby' => 'name',
			'order' => 'ASC',
			'exclude' => $excluded_ids,
		));
		$has_children = (!is_wp_error($child_cats) && !empty($child_cats));

		$parent_fake_id = $fake_id;
		$cat_item = sansaree_make_menu_item($fake_id, $shop_db_id, $cat, $taxonomy);
		$injected[] = $cat_item;
		$fake_id++;

		if ($has_children) {
			foreach ($child_cats as $child_cat) {
				$injected[] = sansaree_make_menu_item($fake_id, $parent_fake_id, $child_cat, $taxonomy);
				$fake_id++;
			}
		}
	}

	// Insert all injected items right after the Shop menu item
	$result = array();
	foreach ($items as $item) {
		$result[] = $item;
		if ((int) $item->db_id === $shop_db_id) {
			foreach ($injected as $injected_item) {
				$result[] = $injected_item;
			}
		}
	}

	return $result;
}

/**
 * Helper: build a stdClass menu item from a WP_Term for use in the nav walker.
 */
function sansaree_make_menu_item($db_id, $parent_db_id, WP_Term $term, $taxonomy)
{
	$item = new stdClass();
	$item->ID = $db_id;
	$item->db_id = $db_id;
	$item->menu_item_parent = $parent_db_id;
	$item->object_id = $term->term_id;
	$item->object = $taxonomy;
	$item->type = 'taxonomy';
	$item->type_label = 'Category';
	$item->title = $term->name;
	$item->url = get_term_link($term);
	$item->target = '';
	$item->attr_title = '';
	$item->description = $term->description;
	$item->classes = array('menu-item', 'menu-item-type-taxonomy', 'menu-item-object-' . $taxonomy);
	$item->xfn = '';
	$item->current = false;
	$item->current_item_ancestor = false;
	$item->current_item_parent = false;
	$item->post_parent = 0;
	return $item;
}


/**
 * Custom Walker for the Header Navigation Menu.
 * Outputs the theme's exact HTML structure:
 *  - Top-level: <li class="menu-item [position-relative]">
 *  - Submenus:  <div class="sub-menu submenu-default"><ul class="menu-list">
 *  - Nested:    <li class="menu-item-2"> with another sub-menu layer
 */
class Sansaree_Walker_Nav_Menu extends Walker_Nav_Menu
{
	/** @var int Track depth for class decisions */

	// Opening <li>
	public function start_el(&$output, $data_object, $depth = 0, $args = null, $current_object_id = 0)
	{
		$item = $data_object;
		$has_children = $args->walker->has_children;
		$classes = empty($item->classes) ? array() : (array) $item->classes;

		if ($depth === 0) {
			$li_class = 'menu-item' . ($has_children ? ' position-relative' : '');
			$output .= '<li class="' . esc_attr($li_class) . '">';

			$atts = array();
			$atts['href'] = !empty($item->url) ? $item->url : '#';
			$atts['class'] = 'item-link';
			if (!empty($item->target))
				$atts['target'] = $item->target;
			if (!empty($item->xfn))
				$atts['rel'] = $item->xfn;

			$attr_str = '';
			foreach ($atts as $attr => $value) {
				$attr_str .= ' ' . $attr . '="' . esc_attr($value) . '"';
			}

			$title = apply_filters('nav_menu_item_title', $item->title, $item, $args, $depth);
			$arrow = $has_children ? '<i class="icon icon-arrow-down"></i>' : '';
			$output .= '<a' . $attr_str . '>' . esc_html($title) . $arrow . '</a>';
		} else {
			// Deeper levels
			$li_class = $has_children ? 'menu-item-2' : '';
			$output .= '<li' . ($li_class ? ' class="' . esc_attr($li_class) . '"' : '') . '>';

			$atts = array();
			$atts['href'] = !empty($item->url) ? $item->url : '#';
			$atts['class'] = 'menu-link-text link text_black-2' . ($has_children ? '' : ' position-relative');
			if (!empty($item->target))
				$atts['target'] = $item->target;
			if (!empty($item->xfn))
				$atts['rel'] = $item->xfn;

			$attr_str = '';
			foreach ($atts as $attr => $value) {
				$attr_str .= ' ' . $attr . '="' . esc_attr($value) . '"';
			}

			$title = apply_filters('nav_menu_item_title', $item->title, $item, $args, $depth);
			$output .= '<a' . $attr_str . '>' . esc_html($title) . '</a>';
		}
	}

	// Closing </li>
	public function end_el(&$output, $data_object, $depth = 0, $args = null)
	{
		$output .= '</li>';
	}

	// Opening submenu wrapper
	public function start_lvl(&$output, $depth = 0, $args = null)
	{
		$output .= '<div class="sub-menu submenu-default"><ul class="menu-list">';
	}

	// Closing submenu wrapper
	public function end_lvl(&$output, $depth = 0, $args = null)
	{
		$output .= '</ul></div>';
	}
}

/**
 * Custom Walker for the Mobile Offcanvas Navigation Menu
 *
 * Outputs the exact markup expected by the mobile menu in footer.php:
 *  - Top-level: <li class="nav-mb-item"> with <a class="mb-menu-link">
 *  - Submenus:  <div id="mb-submenu-{id}" class="collapse"><ul class="sub-nav-menu">
 */
class Sansaree_Mobile_Walker_Nav_Menu extends Walker_Nav_Menu
{
	/** @var string Track current parent item ID for start_lvl */
	private $current_submenu_id = '';

	public function start_lvl(&$output, $depth = 0, $args = null)
	{
		$submenu_id = !empty($this->current_submenu_id) ? $this->current_submenu_id : 'mb-submenu-' . wp_unique_id();
		$ul_class = ($depth === 0) ? 'sub-nav-menu' : 'sub-nav-menu sub-menu-level-' . ($depth + 1);
		$output .= '<div id="' . esc_attr($submenu_id) . '" class="collapse"><ul class="' . esc_attr($ul_class) . '">';
	}

	public function end_lvl(&$output, $depth = 0, $args = null)
	{
		$output .= '</ul></div>';
	}

	public function start_el(&$output, $data_object, $depth = 0, $args = null, $current_object_id = 0)
	{
		$item = $data_object;
		$has_children = !empty($args->walker->has_children);
		$classes = empty($item->classes) ? array() : (array) $item->classes;
		$is_current = in_array('current-menu-item', $classes, true) || in_array('current-menu-ancestor', $classes, true);
		$title = apply_filters('nav_menu_item_title', $item->title, $item, $args, $depth);

		$output .= ($depth === 0) ? '<li class="nav-mb-item">' : '<li>';

		if ($has_children) {
			$submenu_id = 'mb-submenu-' . $item->ID;
			$this->current_submenu_id = $submenu_id;

			$link_class = ($depth === 0) ? 'collapsed mb-menu-link' : 'sub-nav-link collapsed';
			if ($is_current) {
				$link_class .= ' current';
			}

			$output .= '<a href="#' . esc_attr($submenu_id) . '" class="' . esc_attr($link_class) . '" data-bs-toggle="collapse" aria-expanded="false" aria-controls="' . esc_attr($submenu_id) . '">';
			$output .= '<span>' . esc_html($title) . '</span>';
			$output .= '<span class="btn-open-sub"></span>';
			$output .= '</a>';
		} else {
			$atts = array();
			$atts['href'] = !empty($item->url) ? $item->url : '#';
			$link_class = ($depth === 0) ? 'mb-menu-link' : 'sub-nav-link';
			if ($is_current) {
				$link_class .= ' current';
			}
			$atts['class'] = $link_class;

			if (!empty($item->target)) {
				$atts['target'] = $item->target;
			}
			if (!empty($item->xfn)) {
				$atts['rel'] = $item->xfn;
			}

			$attr_str = '';
			foreach ($atts as $attr => $value) {
				$attr_str .= ' ' . $attr . '="' . esc_attr($value) . '"';
			}

			$output .= '<a' . $attr_str . '>' . esc_html($title) . '</a>';
		}
	}

	public function end_el(&$output, $data_object, $depth = 0, $args = null)
	{
		$output .= '</li>';
	}
}


/**
 * AJAX handler — Load More Products (Homepage)
 *
 * Replicates the same WP_Query args used on the homepage and returns
 * the next page of product card HTML as JSON.
 *
 * Hooked for both authenticated and guest (nopriv) requests.
 */
function sansaree_load_more_products()
{
	// Security: verify the nonce sent from the front-end.
	check_ajax_referer('load_more_products', 'nonce');

	$paged = isset($_POST['page']) ? absint($_POST['page']) : 1;

	$args = array(
		'post_type'      => 'product',
		'posts_per_page' => 4,
		'post_status'    => 'publish',
		'paged'          => $paged,
		'tax_query'      => array(
			'relation' => 'AND',
			array(
				'taxonomy' => 'product_cat',
				'field'    => 'slug',
				'terms'    => 'sarees',
			),
			array(
				'taxonomy' => 'product_tag',
				'field'    => 'slug',
				'terms'    => 'new',
			),
		),
		'meta_key'  => '_stock',
		'orderby'   => 'meta_value',
		'order'     => 'DESC',
		'meta_query' => array(
			array(
				'key'     => '_stock_status',
				'value'   => 'instock',
				'compare' => '=',
			),
		),
	);

	$products = new WP_Query($args);
	$html     = '';

	if ($products->have_posts()) {
		while ($products->have_posts()) {
			$products->the_post();

			global $product;

			$main_image_url = get_the_post_thumbnail_url($product->get_id(), 'woocommerce_thumbnail');
			if (!$main_image_url) {
				$main_image_url = wc_placeholder_img_src('woocommerce_thumbnail');
			}

			$gallery_image_ids = $product->get_gallery_image_ids();
			$has_hover_img    = !empty($gallery_image_ids) && !empty($gallery_image_ids[0]);
			$hover_image_url  = $has_hover_img
				? wp_get_attachment_image_url($gallery_image_ids[0], 'woocommerce_thumbnail')
				: '';

			$card_class = 'card-product fl-item' . (!$has_hover_img ? ' none-hover' : '');

			ob_start();
			?>
			<div class="<?php echo esc_attr($card_class); ?>" style="display: block;">
				<div class="card-product-wrapper">
					<a href="<?php the_permalink(); ?>" class="product-img">
						<img class="img-product lazyload"
							data-src="<?php echo esc_url($main_image_url); ?>"
							src="<?php echo esc_url($main_image_url); ?>"
							alt="<?php echo esc_attr(get_the_title()); ?>">
						<?php if ($has_hover_img) : ?>
							<img class="img-hover lazyload"
								data-src="<?php echo esc_url($hover_image_url); ?>"
								src="<?php echo esc_url($hover_image_url); ?>"
								alt="<?php echo esc_attr(get_the_title()); ?>">
						<?php endif; ?>
					</a>
					<div class="list-product-btn">
						<a href="#quick_add"
							data-bs-toggle="modal"
							class="box-icon bg_white quick-add tf-btn-loading"
							data-product-id="<?php echo esc_attr( $product->get_id() ); ?>"
							data-product-title="<?php echo esc_attr( get_the_title() ); ?>"
							data-product-price="<?php echo esc_attr( $product->get_price() ); ?>"
							data-product-image="<?php echo esc_url( $main_image_url ); ?>"
							data-product-url="<?php echo esc_url( get_permalink() ); ?>"
							data-product-stock="<?php echo esc_attr( $product->get_stock_quantity() ); ?>">
							<span class="icon icon-bag"></span>
							<span class="tooltip">Quick Add</span>
						</a>
						<a href="#quick_view"
							data-bs-toggle="modal"
							class="box-icon bg_white quickview tf-btn-loading"
							data-product-id="<?php echo esc_attr( $product->get_id() ); ?>">
							<span class="icon icon-view"></span>
							<span class="tooltip">Quick View</span>
						</a>
					</div>
				</div>
				<div class="card-product-info">
					<a href="<?php the_permalink(); ?>" class="title link">
						<?php the_title(); ?>
					</a>
					<span class="price">
						<span class="old-price">
							<?php echo wc_price($product->get_regular_price()); ?>
						</span>
						<?php echo wc_price($product->get_price()); ?>
					</span>
				</div>
			</div>
			<?php
			$html .= ob_get_clean();
		}
		wp_reset_postdata();
	}

	if (empty($html)) {
		wp_send_json_error(array('message' => 'No more products found.'));
	}

	wp_send_json_success(array(
		'html'      => $html,
		'max_pages' => (int) $products->max_num_pages,
	));
}
add_action('wp_ajax_load_more_products',        'sansaree_load_more_products');
add_action('wp_ajax_nopriv_load_more_products', 'sansaree_load_more_products');

/**
 * AJAX handler — Quick Add to Cart
 *
 * Validates the product, adds the requested quantity to the WooCommerce
 * session cart, and returns updated mini-cart fragments so the header
 * cart drawer refreshes without a full page reload.
 *
 * Hooked for both authenticated and guest (nopriv) requests.
 */
function sansaree_quick_add_to_cart() {

	// 1. Security — verify nonce
	check_ajax_referer( 'sansaree_quick_add_nonce', 'nonce' );

	// 2. Sanitise inputs
	$product_id   = isset( $_POST['product_id'] )   ? absint( $_POST['product_id'] )   : 0;
	$variation_id = isset( $_POST['variation_id'] ) ? absint( $_POST['variation_id'] ) : 0;
	$quantity     = isset( $_POST['quantity'] )     ? absint( $_POST['quantity'] )     : 1;

	if ( ! $product_id ) {
		wp_send_json_error( array( 'message' => __( 'Invalid product.', 'sansaree-theme' ) ) );
	}

	if ( $quantity < 1 ) {
		$quantity = 1;
	}

	// 3. Load and validate the product
	$product = wc_get_product( $product_id );

	if ( ! $product ) {
		wp_send_json_error( array( 'message' => __( 'Product not found.', 'sansaree-theme' ) ) );
	}

	if ( $product->is_type( 'variable' ) ) {
		wp_send_json_error( array(
			'message' => __( 'Please select product options from the product page.', 'sansaree-theme' ),
		) );
	}

	if ( ! $product->is_purchasable() ) {
		wp_send_json_error( array( 'message' => __( 'This product is not available for purchase.', 'sansaree-theme' ) ) );
	}

	if ( ! $product->is_in_stock() ) {
		wp_send_json_error( array( 'message' => __( 'This product is out of stock.', 'sansaree-theme' ) ) );
	}

	// 4. Add to cart
	$cart_item_key = WC()->cart->add_to_cart( $product_id, $quantity );

	if ( false === $cart_item_key ) {
		// WooCommerce will have queued a notice; surface a generic message.
		wp_send_json_error( array( 'message' => __( 'Could not add product to cart. Please try again.', 'sansaree-theme' ) ) );
	}

	// 5. Recalculate totals and build mini-cart fragment
	WC()->cart->calculate_totals();

	ob_start();
	woocommerce_mini_cart();
	$mini_cart_html = ob_get_clean();

	$cart_count = WC()->cart->get_cart_contents_count();

	$fragments = array(
		'.widget_shopping_cart_content' =>
			'<div class="widget_shopping_cart_content">' . $mini_cart_html . '</div>',
	);

	if ( function_exists( 'sansaree_get_cart_drawer_fragments' ) ) {
		$fragments = array_merge( $fragments, sansaree_get_cart_drawer_fragments() );
	} else {
		$fragments['span.header-cart-count'] = '<span class="count-box header-cart-count">' . esc_html( $cart_count ) . '</span>';
		$fragments['.toolbar-cart-count']    = '<div class="toolbar-count toolbar-cart-count">' . esc_html( $cart_count ) . '</div>';
	}

	wp_send_json_success( array(
		'fragments'  => $fragments,
		'cart_count' => $cart_count,
		'cart_total' => WC()->cart->get_cart_total(),
	) );
}
add_action( 'wp_ajax_sansaree_quick_add_to_cart',        'sansaree_quick_add_to_cart' );
add_action( 'wp_ajax_nopriv_sansaree_quick_add_to_cart', 'sansaree_quick_add_to_cart' );

/**
 * AJAX handler — Quick Buy Now
 *
 * Validates product and stock availability for the requested quantity,
 * clears any existing cart items to ensure only the selected product/quantity
 * is present, adds the item, and returns the WooCommerce checkout redirect URL.
 *
 * Hooked for both authenticated and guest (nopriv) requests.
 */
function sansaree_quick_buy_now() {

	// 1. Security — verify nonce
	check_ajax_referer( 'sansaree_quick_add_nonce', 'nonce' );

	// 2. Sanitise inputs
	$product_id   = isset( $_POST['product_id'] )   ? absint( $_POST['product_id'] )   : 0;
	$variation_id = isset( $_POST['variation_id'] ) ? absint( $_POST['variation_id'] ) : 0;
	$quantity     = isset( $_POST['quantity'] )     ? absint( $_POST['quantity'] )     : 1;

	if ( ! $product_id ) {
		wp_send_json_error( array( 'message' => __( 'Invalid product.', 'sansaree-theme' ) ) );
	}

	if ( $quantity < 1 ) {
		$quantity = 1;
	}

	// 3. Load and validate the product
	$product = wc_get_product( $product_id );

	if ( ! $product ) {
		wp_send_json_error( array( 'message' => __( 'Product not found.', 'sansaree-theme' ) ) );
	}

	$variation_data = array();
	$stock_target   = $product;

	if ( $product->is_type( 'variable' ) ) {
		if ( ! $variation_id ) {
			wp_send_json_error( array(
				'message' => __( 'Please select product options before buying.', 'sansaree-theme' ),
			) );
		}

		$variation = wc_get_product( $variation_id );
		if ( ! $variation || (int) $variation->get_parent_id() !== (int) $product_id ) {
			wp_send_json_error( array(
				'message' => __( 'Selected product variation is invalid.', 'sansaree-theme' ),
			) );
		}

		$stock_target = $variation;

		if ( isset( $_POST['variation'] ) && is_array( $_POST['variation'] ) ) {
			foreach ( wp_unslash( $_POST['variation'] ) as $attr_key => $attr_val ) {
				$clean_key = sanitize_key( $attr_key );
				if ( 0 === strpos( $clean_key, 'attribute_' ) ) {
					$variation_data[ $clean_key ] = sanitize_text_field( $attr_val );
				}
			}
		}
	}

	if ( ! $stock_target->is_purchasable() ) {
		wp_send_json_error( array( 'message' => __( 'This product is not available for purchase.', 'sansaree-theme' ) ) );
	}

	if ( ! $stock_target->is_in_stock() ) {
		wp_send_json_error( array( 'message' => __( 'This product is currently out of stock.', 'sansaree-theme' ) ) );
	}

	// 4. Validate stock quantity
	if ( $stock_target->managing_stock() && ! $stock_target->backorders_allowed() ) {
		$stock_quantity = $stock_target->get_stock_quantity();
		if ( null !== $stock_quantity && $quantity > $stock_quantity ) {
			wp_send_json_error( array(
				'message' => sprintf(
					/* translators: %d: Available stock quantity */
					_n( 'Only %d item available in stock.', 'Only %d items available in stock.', $stock_quantity, 'sansaree-theme' ),
					$stock_quantity
				),
			) );
		}
	}

	if ( ! $stock_target->has_enough_stock( $quantity ) ) {
		wp_send_json_error( array(
			'message' => __( 'There is not enough stock to fulfill this quantity.', 'sansaree-theme' ),
		) );
	}

	// 5. Empty existing cart so checkout has ONLY the selected product & quantity
	WC()->cart->empty_cart();

	// 6. Add selected product with quantity to cart
	$cart_item_key = $variation_id
		? WC()->cart->add_to_cart( $product_id, $quantity, $variation_id, $variation_data )
		: WC()->cart->add_to_cart( $product_id, $quantity );

	if ( false === $cart_item_key ) {
		wp_send_json_error( array( 'message' => __( 'Could not add product to cart. Please try again.', 'sansaree-theme' ) ) );
	}

	// 7. Recalculate totals
	WC()->cart->calculate_totals();

	// 8. Return checkout redirect URL
	wp_send_json_success( array(
		'redirect_url' => wc_get_checkout_url(),
	) );
}
add_action( 'wp_ajax_sansaree_quick_buy_now',        'sansaree_quick_buy_now' );
add_action( 'wp_ajax_nopriv_sansaree_quick_buy_now', 'sansaree_quick_buy_now' );

/**
 * Render Buy Now button below the Add to Cart button on single product pages.
 */
function sansaree_single_product_buy_now_button() {
	if ( ! function_exists( 'is_product' ) || ! is_product() ) {
		return;
	}

	global $product;
	if ( ! is_a( $product, WC_Product::class ) || ! $product->is_purchasable() ) {
		return;
	}

	if ( $product->is_type( 'external' ) || $product->is_type( 'grouped' ) ) {
		return;
	}

	if ( $product->is_type( 'simple' ) && ! $product->is_in_stock() ) {
		return;
	}
	?>
	<div class="sansaree-single-buy-now-wrap">
		<button type="button"
			id="sansaree-single-buy-now-btn"
			class="sansaree-single-buy-now-btn"
			data-product-id="<?php echo esc_attr( $product->get_id() ); ?>">
			<span><?php esc_html_e( 'Buy Now', 'sansaree-theme' ); ?></span>
		</button>
		<div class="sansaree-single-buy-now-msg" role="alert" aria-live="polite"></div>
	</div>
	<?php
}
add_action( 'woocommerce_after_add_to_cart_button', 'sansaree_single_product_buy_now_button', 20 );

/**
 * AJAX handler — Quick View Product Data
 *
 * Fetches WooCommerce product details (title, prices, gallery images,
 * short description, stock status) for the #quick_view modal.
 *
 * Hooked for both authenticated and guest (nopriv) requests.
 */
function sansaree_get_quick_view_product() {
	check_ajax_referer( 'sansaree_quick_view_nonce', 'nonce' );

	$product_id = isset( $_POST['product_id'] ) ? absint( $_POST['product_id'] ) : 0;
	if ( ! $product_id ) {
		wp_send_json_error( array( 'message' => __( 'Invalid product.', 'sansaree-theme' ) ) );
	}

	$product = wc_get_product( $product_id );
	if ( ! $product || 'publish' !== get_post_status( $product_id ) ) {
		wp_send_json_error( array( 'message' => __( 'Product not found.', 'sansaree-theme' ) ) );
	}

	// Build gallery images list (main image first, then gallery images).
	$images  = array();
	$main_id = $product->get_image_id();
	if ( $main_id ) {
		$main_url = wp_get_attachment_image_url( $main_id, 'woocommerce_single' );
		if ( $main_url ) {
			$images[] = array(
				'url' => $main_url,
				'alt' => get_post_meta( $main_id, '_wp_attachment_image_alt', true ) ?: $product->get_name(),
			);
		}
	}

	$gallery_ids = $product->get_gallery_image_ids();
	if ( ! empty( $gallery_ids ) ) {
		foreach ( $gallery_ids as $gid ) {
			$gurl = wp_get_attachment_image_url( $gid, 'woocommerce_single' );
			if ( $gurl ) {
				$images[] = array(
					'url' => $gurl,
					'alt' => get_post_meta( $gid, '_wp_attachment_image_alt', true ) ?: $product->get_name(),
				);
			}
		}
	}

	if ( empty( $images ) ) {
		$images[] = array(
			'url' => wc_placeholder_img_src( 'woocommerce_single' ),
			'alt' => $product->get_name(),
		);
	}

	// Short description with fallback to trimmed full description.
	$short_desc = $product->get_short_description();
	if ( empty( trim( wp_strip_all_tags( $short_desc ) ) ) ) {
		$full_desc = $product->get_description();
		if ( ! empty( trim( wp_strip_all_tags( $full_desc ) ) ) ) {
			$short_desc = wp_trim_words( wp_strip_all_tags( $full_desc ), 30, '...' );
		}
	}

	$stock_quantity = ( $product->managing_stock() && ! $product->backorders_allowed() )
		? $product->get_stock_quantity()
		: null;

	// Badge text: Sale, Out of Stock, or primary category.
	$badge = '';
	if ( ! $product->is_in_stock() ) {
		$badge = __( 'Out of Stock', 'sansaree-theme' );
	} elseif ( $product->is_on_sale() ) {
		$badge = __( 'Sale', 'sansaree-theme' );
	} else {
		$terms = get_the_terms( $product_id, 'product_cat' );
		if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) {
			$badge = $terms[0]->name;
		}
	}

	// Stock status note.
	$stock_status_text = '';
	if ( ! $product->is_in_stock() ) {
		$stock_status_text = __( 'Currently out of stock.', 'sansaree-theme' );
	} elseif ( null !== $stock_quantity && $stock_quantity > 0 && $stock_quantity <= 5 ) {
		$stock_status_text = sprintf(
			/* translators: %d: Available stock quantity */
			_n( 'Hurry! Only %d item left in stock.', 'Hurry! Only %d items left in stock.', $stock_quantity, 'sansaree-theme' ),
			$stock_quantity
		);
	}

	$price         = (float) $product->get_price();
	$regular_price = (float) $product->get_regular_price();

	wp_send_json_success( array(
		'id'                => $product_id,
		'title'             => $product->get_name(),
		'url'               => get_permalink( $product_id ),
		'price'             => $price,
		'regular_price'     => $regular_price,
		'is_on_sale'        => $product->is_on_sale(),
		'price_html'        => $product->get_price_html(),
		'short_description' => $short_desc ? wp_kses_post( wpautop( $short_desc ) ) : '',
		'images'            => $images,
		'in_stock'          => $product->is_in_stock(),
		'stock_quantity'    => $stock_quantity,
		'is_purchasable'    => $product->is_purchasable(),
		'is_variable'       => $product->is_type( 'variable' ),
		'badge'             => $badge,
		'stock_status_text' => $stock_status_text,
	) );
}
add_action( 'wp_ajax_sansaree_get_quick_view_product',        'sansaree_get_quick_view_product' );
add_action( 'wp_ajax_nopriv_sansaree_get_quick_view_product', 'sansaree_get_quick_view_product' );

/**
 * Live update header and mobile cart counts via WooCommerce cart fragments.
 *
 * @param array $fragments Existing fragments.
 * @return array Modified fragments.
 */
function sansaree_cart_count_fragments( $fragments ) {
	if ( function_exists( 'sansaree_get_cart_drawer_fragments' ) ) {
		return array_merge( $fragments, sansaree_get_cart_drawer_fragments() );
	}

	$count = ( function_exists( 'WC' ) && WC()->cart ) ? WC()->cart->get_cart_contents_count() : 0;

	// Desktop header cart count
	$fragments['span.header-cart-count'] = '<span class="count-box header-cart-count">' . esc_html( $count ) . '</span>';

	// Mobile toolbar cart count
	$fragments['.toolbar-cart-count'] = '<div class="toolbar-count toolbar-cart-count">' . esc_html( $count ) . '</div>';

	return $fragments;
}
add_filter( 'woocommerce_add_to_cart_fragments', 'sansaree_cart_count_fragments' );

/**
 * Remove the "Additional information" tab from the single product page.
 *
 * @param array $tabs Product tabs.
 * @return array Modified product tabs.
 */
function sansaree_remove_product_tabs( $tabs ) {
	unset( $tabs['additional_information'] );
	return $tabs;
}
add_filter( 'woocommerce_product_tabs', 'sansaree_remove_product_tabs', 98 );

/**
 * Remove default WooCommerce shop loop chrome on Shop and Product Archive pages
 * because archive-product.php renders the themed equivalents.
 */
function sansaree_customize_shop_archive_hooks() {
	if ( ( function_exists( 'is_shop' ) && is_shop() ) || ( function_exists( 'is_product_taxonomy' ) && is_product_taxonomy() ) ) {
		remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );
		remove_action( 'woocommerce_before_main_content', 'woocommerce_breadcrumb', 20 );
		remove_action( 'woocommerce_before_shop_loop', 'woocommerce_result_count', 20 );
		remove_action( 'woocommerce_before_shop_loop', 'woocommerce_catalog_ordering', 30 );
	}
}
add_action( 'wp', 'sansaree_customize_shop_archive_hooks' );

/**
 * Get the minimum and maximum product prices across published catalog products.
 *
 * @return array{min:int,max:int}
 */
function sansaree_get_shop_price_bounds() {
	$cached = get_transient( 'sansaree_shop_price_bounds' );
	if ( is_array( $cached ) && isset( $cached['min'], $cached['max'] ) ) {
		return $cached;
	}

	global $wpdb;
	$table = $wpdb->prefix . 'wc_product_meta_lookup';
	$row   = $wpdb->get_row(
		"SELECT FLOOR(MIN(min_price)) AS min_p, CEIL(MAX(max_price)) AS max_p
		 FROM {$table} AS lookup
		 INNER JOIN {$wpdb->posts} AS posts ON posts.ID = lookup.product_id
		 WHERE posts.post_type = 'product' AND posts.post_status = 'publish' AND lookup.min_price > 0"
	);

	$bounds = array(
		'min' => ( $row && null !== $row->min_p ) ? (int) $row->min_p : 0,
		'max' => ( $row && null !== $row->max_p ) ? max( 100, (int) $row->max_p ) : 50000,
	);

	set_transient( 'sansaree_shop_price_bounds', $bounds, HOUR_IN_SECONDS );
	return $bounds;
}

/**
 * Apply Sansaree offcanvas filter parameters to the main WooCommerce shop query.
 *
 * Supports filter_cat[], filter_stock, on_sale, and dynamic filter_<attribute>[].
 * Native WooCommerce query vars (orderby, min_price, max_price, s, paged) remain handled by WC.
 *
 * @param WP_Query $query Main query instance.
 */
function sansaree_shop_filter_query( $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}

	if ( ! ( $query->is_post_type_archive( 'product' ) || $query->is_tax( get_object_taxonomies( 'product' ) ) ) ) {
		return;
	}

	$tax_query  = (array) $query->get( 'tax_query' );
	$meta_query = (array) $query->get( 'meta_query' );

	// Category filter (filter_cat[]).
	if ( ! empty( $_GET['filter_cat'] ) ) {
		$cats = array_filter( array_map( 'sanitize_title', (array) wp_unslash( $_GET['filter_cat'] ) ) );
		if ( ! empty( $cats ) ) {
			$tax_query[] = array(
				'taxonomy' => 'product_cat',
				'field'    => 'slug',
				'terms'    => $cats,
				'operator' => 'IN',
			);
		}
	}

	// Product attribute filters (filter_<attribute>[]).
	if ( function_exists( 'wc_get_attribute_taxonomies' ) ) {
		foreach ( wc_get_attribute_taxonomies() as $tax ) {
			$param_key = 'filter_' . $tax->attribute_name;
			if ( ! empty( $_GET[ $param_key ] ) ) {
				$raw_vals = is_array( $_GET[ $param_key ] )
					? wp_unslash( $_GET[ $param_key ] )
					: explode( ',', sanitize_text_field( wp_unslash( $_GET[ $param_key ] ) ) );
				$slugs = array_filter( array_map( 'sanitize_title', (array) $raw_vals ) );
				if ( ! empty( $slugs ) ) {
					$tax_query[] = array(
						'taxonomy' => wc_attribute_taxonomy_name( $tax->attribute_name ),
						'field'    => 'slug',
						'terms'    => $slugs,
						'operator' => 'IN',
					);
				}
			}
		}
	}

	// Stock availability filter.
	if ( ! empty( $_GET['filter_stock'] ) ) {
		$stock_status = sanitize_key( wp_unslash( $_GET['filter_stock'] ) );
		if ( in_array( $stock_status, array( 'instock', 'outofstock' ), true ) ) {
			$meta_query[] = array(
				'key'     => '_stock_status',
				'value'   => $stock_status,
				'compare' => '=',
			);
		}
	}

	// On-sale filter.
	if ( ! empty( $_GET['on_sale'] ) && function_exists( 'wc_get_product_ids_on_sale' ) ) {
		$sale_ids = wc_get_product_ids_on_sale();
		$sale_ids = ! empty( $sale_ids ) ? $sale_ids : array( 0 );
		$existing_post_in = (array) $query->get( 'post__in' );
		if ( ! empty( $existing_post_in ) ) {
			$sale_ids = array_values( array_intersect( $existing_post_in, $sale_ids ) );
			$sale_ids = ! empty( $sale_ids ) ? $sale_ids : array( 0 );
		}
		$query->set( 'post__in', $sale_ids );
	}

	if ( ! empty( $tax_query ) ) {
		$query->set( 'tax_query', $tax_query );
	}
	if ( ! empty( $meta_query ) ) {
		$query->set( 'meta_query', $meta_query );
	}
}
add_action( 'pre_get_posts', 'sansaree_shop_filter_query' );



