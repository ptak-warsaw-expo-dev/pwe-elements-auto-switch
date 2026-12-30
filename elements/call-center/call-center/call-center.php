<?php

if (!defined('ABSPATH')) exit;

class Call_Center {

    public static function get_data() {
        return [
            'types' => ['call-center'],
            'presets' => ['all' => plugin_dir_path(__FILE__) . 'presets/all/preset.php'],
        ];
    }

    public static function render($group = '', $params = [], $atts = []) {

        if (!current_user_can('administrator')) {
            if (!is_callable(['PWE_System_Functions', 'website_login'])) {
                if (!defined('DONOTCACHEPAGE')) define('DONOTCACHEPAGE', true);
                if (!headers_sent()) nocache_headers();
                echo '<p role="alert">Moduł zabezpieczenia jest niedostępny. Skontaktuj się z administratorem.</p>';
                return;
            }

            if (!PWE_System_Functions::website_login('cc_password', 'Dostęp do call center')) return;
        }

        $data = self::get_data();
        $element_type = $data['types'][0];
        $element_slug = 'call-center';
        $group = 'all';

        // Add context to translations function
        PWE_Functions::set_translation_context($element_slug, $group, $element_type);
        // Global assets
        PWE_Functions::assets_per_element($element_slug, $element_type);
        // Assets per group
        PWE_Functions::assets_per_group($element_slug, $group, $element_type);

        $preset_file = self::get_data()['presets'][$group] ?? null;
        if ($preset_file && file_exists($preset_file)) {

            /* <-------------> General code start <-------------> */

            $form_id = PWE_Functions::get_gf_form_id('Rejestracja Zaproszeń - call centre PL/EN');

            if (!$form_id) return;

            /* <-------------> General code end <-------------> */

            $output = include $preset_file;

            if ($output) {
                echo do_shortcode($output);
            }
        }
    }
}

