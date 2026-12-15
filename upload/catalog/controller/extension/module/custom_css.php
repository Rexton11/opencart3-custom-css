<?php
class ControllerExtensionModuleCustomCss extends Controller {
	public function index() {
		if ($this->config->get('module_custom_css_status')) {
			$css_code = $this->config->get('module_custom_css_code');
			
			if (!empty($css_code)) {
                // В OpenCart 3 мы возвращаем стили, которые будут выведены в header через OCMOD
				return '<style type="text/css" id="custom-css-module">' . "\n" . html_entity_decode($css_code, ENT_QUOTES, 'UTF-8') . "\n" . '</style>';
			}
		}
        
        return '';
	}
}