<?php
if (!defined('ABSPATH')) exit;

$plan_imgs = array_values($plan_imgs ?? []);
$is_pl = strpos(strtolower((string) get_bloginfo('language')), 'pl') === 0;
$image_label = $is_pl ? 'Plan targów' : 'Trade Fair Plan';
$open_label = $is_pl ? 'Powiększ plan targów — zdjęcie %d' : 'Enlarge fair plan — image %d';

if ($plan_imgs) {
    $script_file = __DIR__ . '/assets/fair-plan-lightbox.js';

    wp_enqueue_script(
        'pwe-fair-plan-lightbox',
        plugins_url('assets/fair-plan-lightbox.js', __FILE__),
        [],
        is_file($script_file) ? (string) filemtime($script_file) : '1.0.0',
        true
    );
}

$output = '<div id="' . esc_attr(wp_unique_id('pweFairPlan-')) . '" class="pwe-fair-plan">';

if (!empty($plan_pdf)) {
    $output .= '
        <div class="pwe-fair-plan__download">
            <a href="' . esc_url($plan_pdf) . '" class="pwe-fair-plan__btn" target="_blank" rel="noopener noreferrer">
                ' . PWE_Functions::multi_translation('download_btn_text') . '
            </a>
        </div>';
}

if ($plan_imgs) {
    $output .= '<div class="pwe-fair-plan__gallery">';
    foreach ($plan_imgs as $index => $img) {
        $output .= '
            <div class="pwe-fair-plan__item">
                <button type="button" class="pwe-fair-plan__zoom" data-pwe-plan-src="' . esc_url($img) . '"
                    aria-haspopup="dialog" aria-label="' . esc_attr(sprintf($open_label, $index + 1)) . '">
                    <img src="' . esc_url($img) . '" alt="' . esc_attr($image_label . ' ' . ($index + 1)) . '" loading="lazy" decoding="async">
                </button>
            </div>';
    }
    $output .= '</div>';
} else {
    $output .= '<div class="pwe-fair-plan__no-img">' . PWE_Functions::multi_translation('plan_comming_soon') . '</div>';
}

$output .= '</div>';
return $output;