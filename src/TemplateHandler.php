<?php

namespace Doubleedesign\DoubleeNinjaMarkup;

class TemplateHandler {

	public function __construct() {
		add_filter('ninja_forms_field_template_file_paths', [$this, 'override_ninja_forms_markup_templates'], 10, 1);
	}


	/**
	 * Override Ninja Forms markup templates to use the ones in this plugin.
	 *
	 * @param  $paths
	 *
	 * @return array
	 */
	public function override_ninja_forms_markup_templates($paths): array {
		array_push($paths, __DIR__ . DIRECTORY_SEPARATOR . 'Templates' . DIRECTORY_SEPARATOR);

		return $paths;
	}
}
