<?php
/**
 * Plugin Name:       Konami Code Block
 * Description:       Example block scaffolded with Create Block tool.
 * Version:           0.1.0
 * Requires at least: 6.7
 * Requires PHP:      7.4
 * Author:            The WordPress Contributors
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       konami-code-block
 *
 * @package Konami
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

// Plugin version for cache busting
define( 'KONAMI_CODE_BLOCK_VERSION', '0.1.0' );

/**
 * Register external web component script.
 * This is registered but not enqueued - the block will enqueue it via view_script_handles.
 */
function konami_code_block_register_scripts() {
	wp_register_script(
		'konami-reveal-component',
		plugin_dir_url( __FILE__ ) . 'assets/js/konami-reveal.light.iife.js',
		array(),
		KONAMI_CODE_BLOCK_VERSION,
		true
	);
}
add_action( 'init', 'konami_code_block_register_scripts' );

/**
 * Render callback for the Konami Code block.
 *
 * @param array    $attributes Block attributes.
 * @param string   $content    Block default content.
 * @param WP_Block $block      Block instance.
 * @return string Rendered block HTML.
 */
function konami_code_block_render_callback( $attributes, $content, $block ) {
	// Get attributes with defaults
	$has_initial_content = isset( $attributes['hasInitialContent'] ) ? $attributes['hasInitialContent'] : false;
	$custom_code = isset( $attributes['customCode'] ) ? $attributes['customCode'] : array();
	$timeout = isset( $attributes['timeout'] ) ? $attributes['timeout'] : 2000;

	// Access inner blocks from WP_Block object
	$inner_blocks = $block->inner_blocks;

	$initial_content = '';
	$revealed_content = '';

	// Render initial content slot (first inner block)
	if ( isset( $inner_blocks[0] ) ) {
		$initial_content = $inner_blocks[0]->render();
	}

	// Render revealed content slot (second inner block)
	if ( isset( $inner_blocks[1] ) ) {
		$revealed_content = $inner_blocks[1]->render();
	}

	// Build component attributes
	$component_attrs = '';

	// Add custom code attribute if provided
	if ( ! empty( $custom_code ) ) {
		$component_attrs .= sprintf( ' code=\'%s\'', esc_attr( wp_json_encode( $custom_code ) ) );
	}

	// Add timeout attribute
	$component_attrs .= sprintf( ' timeout="%d"', absint( $timeout ) );

	// Add light-dom and data-auto-init attributes
	$component_attrs .= ' light-dom data-auto-init';

	// Build the final HTML
	$wrapper_attributes = get_block_wrapper_attributes();

	// Conditionally render initial content based on toggle
	$initial_slot = $has_initial_content ? sprintf( '<div slot="initial">%s</div>', $initial_content ) : '';

	return sprintf(
		'<div %s><konami-reveal%s>%s<div slot="revealed">%s</div></konami-reveal></div>',
		$wrapper_attributes,
		$component_attrs,
		$initial_slot,
		$revealed_content
	);
}

/**
 * Registers the block using a `blocks-manifest.php` file, which improves the performance of block type registration.
 * Behind the scenes, it also registers all assets so they can be enqueued
 * through the block editor in the corresponding context.
 *
 * @see https://make.wordpress.org/core/2025/03/13/more-efficient-block-type-registration-in-6-8/
 * @see https://make.wordpress.org/core/2024/10/17/new-block-type-registration-apis-to-improve-performance-in-wordpress-6-7/
 */
function konami_konami_code_block_block_init() {
	/**
	 * For dynamic blocks with render callbacks, we can't use the simplified
	 * wp_register_block_types_from_metadata_collection() as it doesn't support
	 * render callbacks. Instead, we use the metadata collection for performance
	 * but register block types manually with the callback.
	 */

	/**
	 * Registers the block(s) metadata from the `blocks-manifest.php` file.
	 * Added to WordPress 6.7 to improve the performance of block type registration.
	 *
	 * @see https://make.wordpress.org/core/2024/10/17/new-block-type-registration-apis-to-improve-performance-in-wordpress-6-7/
	 */
	if ( function_exists( 'wp_register_block_metadata_collection' ) ) {
		wp_register_block_metadata_collection( __DIR__ . '/build', __DIR__ . '/build/blocks-manifest.php' );
	}

	/**
	 * Registers the block type(s) in the `blocks-manifest.php` file with render callback.
	 *
	 * @see https://developer.wordpress.org/reference/functions/register_block_type/
	 */
	$manifest_data = require __DIR__ . '/build/blocks-manifest.php';
	foreach ( array_keys( $manifest_data ) as $block_type ) {
		register_block_type(
			__DIR__ . "/build/{$block_type}",
			array(
				'render_callback' => 'konami_code_block_render_callback',
			)
		);
	}
}
add_action( 'init', 'konami_konami_code_block_block_init' );
