<?php

namespace Doubleedesign\DoubleeNinjaMarkup;

class TemplateHandler {

	public function __construct() {
		add_filter('ninja_forms_field_template_file_paths', [$this, 'override_ninja_forms_markup_templates'], 10, 1);
		add_action('wp_enqueue_scripts', [$this, 'enqueue_styles'], 50);

		if(is_admin()) {
			add_action('enqueue_block_assets', [$this, 'enqueue_styles'], 50);
		}
	}


	/**
	 * Override Ninja Forms markup templates to use the ones in this plugin.
	 * Note: It seems you can only override the .html templates, not the .html.php ones.
	 *
	 * @param  $paths
	 *
	 * @return array
	 */
	public function override_ninja_forms_markup_templates($paths): array {
		array_push($paths, __DIR__ . DIRECTORY_SEPARATOR . 'Templates' . DIRECTORY_SEPARATOR);

		return $paths;
	}

	public function enqueue_styles(): void {
		wp_enqueue_style(
			'doublee-nf-styles',
			plugins_url('src/doublee-ninja.css', __DIR__),
			[],
			//['nf-display'], // wait for Ninja Forms styles to load first to ensure ours override
			PluginEntrypoint::get_version(),
		);
	}

}
