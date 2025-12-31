<?php
/**
 * Plugin Name: Double-E Ninja Markup
 * Description: Overrides Ninja Forms' front-end HTML markup with BEM-style class names and data attributes as per Comet Components conventions.
 * Requires PHP: 8.3
 * Author: Double-E Design
 * Plugin URI: https://github.com/doubleedesign/doublee-ninja-markup
 * Author URI: https://www.doubleedesign.com.au
 * Version: 0.0.1
 * Text domain: doublee-ninja-markup
 * Requires plugins: ninja-forms
 */

include __DIR__ . '/vendor/autoload.php';
use Doubleedesign\DoubleeNinjaMarkup\PluginEntrypoint;

new PluginEntrypoint();

function activate_doublee_ninja_markup(): void {
	PluginEntrypoint::activate();
}
function deactivate_doublee_ninja_markup(): void {
	PluginEntrypoint::deactivate();
}
function uninstall_doublee_ninja_markup(): void {
	PluginEntrypoint::uninstall();
}
register_activation_hook(__FILE__, 'activate_doublee_ninja_markup');
register_deactivation_hook(__FILE__, 'deactivate_doublee_ninja_markup');
register_uninstall_hook(__FILE__, 'uninstall_doublee_ninja_markup');
