<?php
/**
 * Plugin Name: Codetrappers AI Product Description
 * Description: Starter AI plugin for generating WooCommerce product copy.
 * Version: 0.1.0
 * Author: Codetrappers
 * License: GPL-2.0-or-later
 * Requires at least: 6.4
 * Requires PHP: 7.4
 * Text Domain: codetrappers-ai-product-description
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'COETRAPPERS_AI_PRODUCT_DESCRIPTION_VERSION', '0.1.0' );
define( 'COETRAPPERS_AI_PRODUCT_DESCRIPTION_FILE', __FILE__ );
define( 'COETRAPPERS_AI_PRODUCT_DESCRIPTION_PATH', plugin_dir_path( __FILE__ ) );
define( 'COETRAPPERS_AI_PRODUCT_DESCRIPTION_URL', plugin_dir_url( __FILE__ ) );

require_once COETRAPPERS_AI_PRODUCT_DESCRIPTION_PATH . 'includes/class-codetrappers-ai-product-description.php';

function codetrappers_ai_product_description_bootstrap() {
	$plugin = new \Codetrappers\CodetrappersAiProductDescription\CodetrappersAiProductDescriptionPlugin();
	$plugin->boot();
}

codetrappers_ai_product_description_bootstrap();
