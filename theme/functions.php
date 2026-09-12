<?php
/**
 * Xenon theme functions.
 *
 * Xenon is a block theme. The design lives in theme.json, the layout lives in
 * templates and patterns, and this file does five small jobs: it loads the
 * stylesheet, adds the editor stylesheet, registers pattern categories, loads
 * per-block CSS only when a block renders, and repairs two pieces of core
 * markup that fail an accessibility check.
 *
 * Nothing here registers a post type, a block, a shortcode, or a settings page.
 * That is plugin territory and the theme directory rejects it.
 *
 * @package Xenon
 * @since 0.1.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! defined( 'XENON_VERSION' ) ) {
	$xenon_theme = wp_get_theme( 'xenon' );
	define( 'XENON_VERSION', $xenon_theme->get( 'Version' ) ? $xenon_theme->get( 'Version' ) : '0.1.0' );
}

/**
 * Load the theme stylesheet on the front end.
 *
 * It depends on `global-styles` so it parses after the theme.json output,
 * because it reads the preset custom properties global styles defines.
 *
 * @since 0.1.0
 * @return void
 */
function xenon_enqueue_styles() {
	wp_enqueue_style(
		'xenon-style',
		get_stylesheet_uri(),
		array( 'global-styles' ),
		XENON_VERSION
	);
}
add_action( 'wp_enqueue_scripts', 'xenon_enqueue_styles' );

/**
 * Give the editor the same stylesheet the front end gets.
 *
 * The editor is iframed, so its CSS arrives through add_editor_style.
 *
 * @since 0.1.0
 * @return void
 */
function xenon_editor_styles() {
	add_editor_style( array( 'style.css', 'assets/css/editor.css' ) );
}
add_action( 'after_setup_theme', 'xenon_editor_styles' );

/**
 * Register the theme's pattern categories.
 *
 * Patterns name these in their `Categories` header. Core's header, footer, and
 * query categories are reused where they fit.
 *
 * @since 0.1.0
 * @return void
 */
function xenon_register_pattern_categories() {
	$categories = array(
		'xenon-openers' => array(
			'label'       => _x( 'Xenon: Openers', 'Block pattern category', 'xenon' ),
			'description' => __( 'The first thing on a page: a name set large, a statement, a cover, or an index.', 'xenon' ),
		),
		'xenon-work'    => array(
			'label'       => _x( 'Xenon: Work', 'Block pattern category', 'xenon' ),
			'description' => __( 'Grids, indexes, and strips that show your projects.', 'xenon' ),
		),
		'xenon-project' => array(
			'label'       => _x( 'Xenon: Project kit', 'Block pattern category', 'xenon' ),
			'description' => __( 'The parts of a case study: facts, brief, image layouts, quotes, credits, and the link to the next project.', 'xenon' ),
		),
		'xenon-studio'  => array(
			'label'       => _x( 'Xenon: Studio', 'Block pattern category', 'xenon' ),
			'description' => __( 'About, people, services, clients, recognition, commissions, and contact.', 'xenon' ),
		),
		'xenon-pages'   => array(
			'label'       => _x( 'Xenon: Pages', 'Block pattern category', 'xenon' ),
			'description' => __( 'Complete pages to start from: home, studio, services, contact, and a work index.', 'xenon' ),
		),
		'xenon-starter' => array(
			'label'       => _x( 'Xenon: Post layouts', 'Block pattern category', 'xenon' ),
			'description' => __( 'Starting structures for a new post: a case study, a photo story, or a journal entry.', 'xenon' ),
		),
		'xenon-headers' => array(
			'label'       => _x( 'Xenon: Headers', 'Block pattern category', 'xenon' ),
			'description' => __( 'Site headers you can swap into the header template part.', 'xenon' ),
		),
		'xenon-footers' => array(
			'label'       => _x( 'Xenon: Footers', 'Block pattern category', 'xenon' ),
			'description' => __( 'Site footers you can swap into the footer template part.', 'xenon' ),
		),
	);

	foreach ( $categories as $name => $properties ) {
		register_block_pattern_category( $name, $properties );
	}
}
add_action( 'init', 'xenon_register_pattern_categories' );

/**
 * Register block styles whose look needs CSS that theme.json cannot express.
 *
 * Styles that theme.json can describe are JSON files in styles/blocks and
 * styles/sections and register themselves. These need hover states, pseudo
 * elements, or child selectors, so their CSS sits in assets/css/blocks.
 *
 * @since 0.1.0
 * @return void
 */
function xenon_register_block_styles() {
	$styles = array(
		'core/image'               => array(
			'flash' => _x( 'Flash', 'Block style name', 'xenon' ),
			'mono'  => _x( 'Mono until hover', 'Block style name', 'xenon' ),
		),
		'core/post-featured-image' => array(
			'flash' => _x( 'Flash', 'Block style name', 'xenon' ),
			'mono'  => _x( 'Mono until hover', 'Block style name', 'xenon' ),
		),
		'core/list'                => array(
			'index' => _x( 'Index', 'Block style name', 'xenon' ),
		),
		'core/paragraph'           => array(
			'status' => _x( 'Status', 'Block style name', 'xenon' ),
		),
		'core/table'               => array(
			'spec' => _x( 'Spec', 'Block style name', 'xenon' ),
		),
		'core/post-template'       => array(
			'mosaic'  => _x( 'Mosaic', 'Block style name', 'xenon' ),
			'stagger' => _x( 'Stagger', 'Block style name', 'xenon' ),
			'index'   => _x( 'Index', 'Block style name', 'xenon' ),
			'strip'   => _x( 'Strip', 'Block style name', 'xenon' ),
		),
		'core/group'               => array(
			'sticky' => _x( 'Sticky column', 'Block style name', 'xenon' ),
		),
	);

	foreach ( $styles as $block => $variations ) {
		foreach ( $variations as $name => $label ) {
			register_block_style(
				$block,
				array(
					'name'  => $name,
					'label' => $label,
				)
			);
		}
	}
}
add_action( 'init', 'xenon_register_block_styles' );

/**
 * Attach per-block stylesheets.
 *
 * Each file loads only on pages where its block renders, and in the editor
 * whenever the block is present. Add a file to assets/css/blocks named after
 * the block and it is picked up here.
 *
 * @since 0.1.0
 * @return void
 */
function xenon_enqueue_block_styles() {
	$blocks = array(
		'core/button',
		'core/details',
		'core/gallery',
		'core/group',
		'core/image',
		'core/list',
		'core/navigation',
		'core/paragraph',
		'core/post-featured-image',
		'core/post-navigation-link',
		'core/post-template',
		'core/query-pagination',
		'core/read-more',
		'core/search',
		'core/table',
	);

	foreach ( $blocks as $block ) {
		$file = 'assets/css/blocks/' . str_replace( 'core/', '', $block ) . '.css';
		$path = get_theme_file_path( $file );

		if ( ! file_exists( $path ) ) {
			continue;
		}

		wp_enqueue_block_style(
			$block,
			array(
				'handle' => 'xenon-' . str_replace( '/', '-', $block ),
				'src'    => get_theme_file_uri( $file ),
				'path'   => $path,
				'ver'    => XENON_VERSION,
			)
		);
	}
}
add_action( 'init', 'xenon_enqueue_block_styles' );

/**
 * Make a horizontally scrolling table reachable from the keyboard.
 *
 * A wide table scrolls inside its own box on narrow screens, and a scrolling
 * box that cannot take focus is unreachable without a mouse (WCAG 2.1.1).
 * tabindex puts it in the tab order, and a caption, when there is one, names
 * the region for a screen reader.
 *
 * @since 0.1.0
 *
 * @param string $block_content Rendered block HTML.
 * @return string Rendered block HTML with the scroll box made focusable.
 */
function xenon_make_tables_focusable( $block_content ) {
	if ( false === strpos( $block_content, 'wp-block-table' ) ) {
		return $block_content;
	}

	$processor = new WP_HTML_Tag_Processor( $block_content );

	if ( ! $processor->next_tag( array( 'tag_name' => 'FIGURE' ) ) ) {
		return $block_content;
	}

	$processor->set_attribute( 'tabindex', '0' );

	if ( preg_match( '#<figcaption[^>]*>(.*?)</figcaption>#s', $block_content, $caption ) ) {
		$label = trim( wp_strip_all_tags( $caption[1] ) );
		if ( '' !== $label ) {
			$processor->set_attribute( 'role', 'group' );
			$processor->set_attribute( 'aria-label', $label );
		}
	}

	return $processor->get_updated_html();
}
add_filter( 'render_block_core/table', 'xenon_make_tables_focusable' );

/**
 * Repair the Navigation block's markup before a menu exists.
 *
 * With no menu assigned, core falls back to a Page List and nests that list's
 * `ul` directly inside the navigation's own `ul`, which is invalid and is what
 * every visitor sees on a freshly activated theme. Lifting the inner items up
 * one level fixes the structure without changing what is on screen. It only
 * fires on that exact nesting, so a change in core makes it a no-op.
 *
 * @since 0.1.0
 *
 * @param string $block_content Rendered block HTML.
 * @return string Rendered block HTML with a valid list structure.
 */
function xenon_fix_navigation_fallback_markup( $block_content ) {
	if ( false === strpos( $block_content, 'wp-block-page-list' ) ) {
		return $block_content;
	}

	$pattern = '#(<ul[^>]*class="[^"]*wp-block-navigation__container[^"]*"[^>]*>)\s*<ul[^>]*class="[^"]*wp-block-page-list[^"]*"[^>]*>(.*?)</ul>\s*(</ul>)#s';

	return preg_replace( $pattern, '$1$2$3', $block_content, 1 );
}
add_filter( 'render_block_core/navigation', 'xenon_fix_navigation_fallback_markup' );

/**
 * Find the category that holds a site's projects.
 *
 * Work patterns show projects when a category with the slug `work`,
 * `projects`, or `portfolio` exists, and every post otherwise, so a fresh
 * install still fills its grids. The answer feeds a Query block's taxQuery.
 *
 * @since 0.1.0
 * @return int Category ID, or 0 when the site has no work category.
 */
function xenon_work_category_id() {
	foreach ( array( 'work', 'projects', 'portfolio' ) as $slug ) {
		$term = get_term_by( 'slug', $slug, 'category' );
		if ( $term && ! is_wp_error( $term ) ) {
			return (int) $term->term_id;
		}
	}

	return 0;
}

/**
 * Link to the work: the work category's archive, or the front page.
 *
 * @since 0.1.0
 * @return string URL.
 */
function xenon_work_url() {
	$work = xenon_work_category_id();
	$link = $work ? get_category_link( $work ) : '';

	return $link ? $link : home_url( '/' );
}

/**
 * Link to the journal: the journal category, then the posts page, then home.
 *
 * @since 0.1.0
 * @return string URL.
 */
function xenon_journal_url() {
	$term = get_term_by( 'slug', 'journal', 'category' );
	if ( $term && ! is_wp_error( $term ) ) {
		return get_category_link( $term );
	}

	$posts_page = (int) get_option( 'page_for_posts' );

	return $posts_page ? get_permalink( $posts_page ) : home_url( '/' );
}

/**
 * Build the query attributes a work pattern should use.
 *
 * Patterns print this into the Query block's comment, so a grid is scoped to
 * the work category whenever the site has one.
 *
 * @since 0.1.0
 *
 * @param int $per_page Posts to show.
 * @return string JSON for the Query block's `query` attribute.
 */
function xenon_work_query( $per_page = 6 ) {
	return xenon_query_json( $per_page, xenon_work_category_id() );
}

/**
 * Build query attributes scoped to one category, by slug.
 *
 * Used for a journal list, for example. When the category does not exist,
 * the query falls back to every post rather than showing nothing.
 *
 * @since 0.1.0
 *
 * @param string $slug     Category slug.
 * @param int    $per_page Posts to show.
 * @return string JSON for the Query block's `query` attribute.
 */
function xenon_category_query( $slug, $per_page = 3 ) {
	$term = get_term_by( 'slug', $slug, 'category' );
	return xenon_query_json( $per_page, ( $term && ! is_wp_error( $term ) ) ? (int) $term->term_id : 0 );
}

/**
 * Build the query for the posts page.
 *
 * When the site has a category with the slug `journal`, the posts page lists
 * only that category, so projects stay in the work grids and the journal
 * stays a journal. Without one it lists every post, as WordPress normally does.
 *
 * @since 0.1.0
 * @return string JSON for the Query block's `query` attribute.
 */
function xenon_journal_query() {
	$term = get_term_by( 'slug', 'journal', 'category' );
	if ( $term && ! is_wp_error( $term ) ) {
		return xenon_query_json( 12, (int) $term->term_id );
	}

	$query            = json_decode( xenon_query_json( 12, 0 ), true );
	$query['inherit'] = true;

	return wp_json_encode( $query );
}

/**
 * Encode a Query block `query` attribute.
 *
 * @since 0.1.0
 *
 * @param int $per_page    Posts to show.
 * @param int $category_id Category to scope to, or 0 for every post.
 * @return string JSON.
 */
function xenon_query_json( $per_page, $category_id ) {
	$query = array(
		'perPage'  => (int) $per_page,
		'pages'    => 0,
		'offset'   => 0,
		'postType' => 'post',
		'order'    => 'desc',
		'orderBy'  => 'date',
		'author'   => '',
		'search'   => '',
		'exclude'  => array(),
		'sticky'   => '',
		'inherit'  => false,
	);

	if ( $category_id ) {
		$query['taxQuery'] = array( 'category' => array( (int) $category_id ) );
	}

	return wp_json_encode( $query );
}
