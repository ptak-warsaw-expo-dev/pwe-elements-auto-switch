<?php
if (!defined('ABSPATH')) exit;

$output = '';
$image = is_array($news['image'] ?? null) ? $news['image'] : [];
$hero_url = $news['hero_url'] ?? ($image['url'] ?? '');
$hero_alt = $news['hero_alt'] ?? ($image['alt'] ?? ($news['title'] ?? ''));
$rows = is_array($news['rows'] ?? null) ? $news['rows'] : [];

// Fair origin, used to resolve relative image/link paths (e.g. /doc/photo.webp).
$fair_url = is_string($news['fair_url'] ?? null) ? trim(explode(',', $news['fair_url'])[0]) : '';
if ($fair_url !== '' && !preg_match('~^https?://~i', $fair_url)) $fair_url = 'https://' . $fair_url;
$fair_host = $fair_url !== '' ? wp_parse_url($fair_url, PHP_URL_HOST) : '';
$fair_origin = $fair_host ? (wp_parse_url($fair_url, PHP_URL_SCHEME) ?: 'https') . '://' . $fair_host : '';

$resolve_url = static function ($url) use ($fair_origin) {
    $url = is_string($url) ? trim($url) : '';
    if ($url === '') return '';
    if (strpos($url, '/') === 0 && strpos($url, '//') !== 0 && $fair_origin !== '') $url = $fair_origin . $url;
    return esc_url($url);
};
// Free-form "style" field is reduced to a safe modifier (letters, digits, dashes).
$variant = static function ($style) {
    $style = is_string($style) ? sanitize_html_class(strtolower(trim($style))) : '';
    return $style;
};

$render_block = static function ($block) use ($resolve_url, $variant) {
    if (!is_array($block)) return '';
    $type = is_string($block['type'] ?? null) ? $block['type'] : '';
    $text = is_string($block['text'] ?? null) ? trim($block['text']) : '';
    $style = $variant($block['style'] ?? '');
    $modifier = $style !== '' ? ' pwe-post-custom__block--' . $style : '';

    if ($type === 'title') {
        if ($text === '') return '';
        $size = in_array($block['size'] ?? '', ['h2', 'h3', 'h4', 'h5', 'h6'], true) ? $block['size'] : 'h2';
        return '<' . $size . ' class="pwe-post-custom__block pwe-post-custom__title' . $modifier . '">' . wp_kses($text, ['br' => [], 'strong' => [], 'em' => []]) . '</' . $size . '>';
    }
    if ($type === 'desc') {
        if ($text === '') return '';
        return '<div class="pwe-post-custom__block pwe-post-custom__copy' . $modifier . '">' . wp_kses_post($text) . '</div>';
    }
    if ($type === 'img') {
        $src = $resolve_url($block['src'] ?? '');
        if ($src === '') return '';
        $link = $resolve_url($block['url'] ?? '');
        $img = '<img src="' . $src . '" alt="' . esc_attr($block['alt'] ?? '') . '" loading="lazy" decoding="async">';
        return '<figure class="pwe-post-custom__block pwe-post-custom__image' . $modifier . '">'
            . ($link !== '' ? '<a href="' . $link . '" target="_blank" rel="noopener">' . $img . '</a>' : $img)
            . ($text !== '' ? '<figcaption>' . esc_html(wp_strip_all_tags($text)) . '</figcaption>' : '')
            . '</figure>';
    }
    if ($type === 'button') {
        $link = $resolve_url($block['url'] ?? '');
        if ($link === '' || $text === '') return '';
        return '<p class="pwe-post-custom__block pwe-post-custom__action' . $modifier . '"><a class="pwe-post-custom__button" href="' . $link . '"><span>' . esc_html(wp_strip_all_tags($text)) . '</span><span aria-hidden="true">↗</span></a></p>';
    }
    if ($type === 'quote') {
        if ($text === '') return '';
        return '<blockquote class="pwe-post-custom__block pwe-post-custom__quote' . $modifier . '">' . wp_kses_post($text) . '</blockquote>';
    }
    return '';
};

// Build rows first so empty rows/columns are dropped.
$rows_html = '';
foreach ($rows as $row) {
    if (!is_array($row) || !is_array($row['cols'] ?? null)) continue;
    $cols = [];
    foreach ($row['cols'] as $col) {
        if (!is_array($col)) continue;
        $content = '';
        foreach (is_array($col['blocks'] ?? null) ? $col['blocks'] : [] as $block) $content .= $render_block($block);
        if ($content === '') continue;
        $width = max(1, min(12, (int) ($col['w'] ?? 12)));
        $cols[] = '<div class="pwe-post-custom__col pwe-post-custom__col--w' . $width . '">' . $content . '</div>';
    }
    if ($cols) $rows_html .= '<section class="pwe-post-custom__row">' . implode('', $cols) . '</section>';
}

$output .= '
<article id="pwePostCustom" class="pwe-post-custom">
    ' . (!empty($hero_url) || !empty($news['title']) ? '
        <header class="pwe-post-custom__hero">
            <div class="pwe-post-custom__wrap">
                ' . (!empty($hero_url) ? '<div class="pwe-post-custom__banner"><img src="' . esc_url($hero_url) . '" alt="' . esc_attr($hero_alt) . '" fetchpriority="high" decoding="async"></div>' : '') . '
                ' . (!empty($news['title']) ? '<h1>' . esc_html($news['title']) . '</h1>' : '') . '
            </div>
        </header>
    ' : '') . '
    <div class="pwe-post-custom__wrap pwe-post-custom__body">' . $rows_html;

$post_id = get_the_ID();
$published_date = $post_id ? get_the_date('j F Y', $post_id) : '';
$published_iso = $post_id ? get_the_date('c', $post_id) : '';
$article_url = $post_id ? get_permalink($post_id) : '';
$share_url = rawurlencode($article_url ?: '');
$share_title = rawurlencode(is_string($news['title'] ?? null) ? $news['title'] : '');
$icons = [
    'facebook' => '<path d="M14 21v-8h3l.5-4H14V7c0-1 .3-2 2-2h2V1.5A24 24 0 0 0 15 1c-3 0-5 2-5 5v3H7v4h3v8z"/>',
    'x' => '<path d="M18.9 2H22l-6.8 7.8L23 22h-6.3l-4.9-7.4L5.3 22H2l8.3-9.6L2 2h6.5l4.4 6.8zM17.8 20h1.8L7.5 4H5.6z"/>',
    'instagram' => '<rect x="3" y="3" width="18" height="18" rx="5" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="12" cy="12" r="4" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="17.5" cy="6.5" r="1.2"/>',
    'linkedin' => '<path d="M3 8h4v13H3zm2-6a2.3 2.3 0 1 1 0 4.6A2.3 2.3 0 0 1 5 2zm5 6h4v1.8C15 8.3 16 8 17.5 8 21 8 22 10 22 13v8h-4v-7c0-2-.4-3-2-3s-2 1-2 3v7h-4z"/>',
    'telegram' => '<path d="M22 3 18.6 21l-6-4.5-3 3 .6-5.8L19 5.5 7 12.7 2 11z"/>',
];
$icon = static function ($name) use ($icons) {
    return '<svg viewBox="0 0 24 24" width="20" height="20" fill="currentColor" aria-hidden="true" focusable="false">' . $icons[$name] . '</svg>';
};

// Editorial bottom row, identical to the summary preset.
$output .= '
        <div class="pwe-post-custom__bottom">
            <p class="pwe-post-custom__thanks">' . PWE_Functions::multi_translation("thanks_message") . '</p>
            <a class="pwe-post-custom__newsletter" href="https://www.linkedin.com/build-relation/newsletter-follow?entityUrn=7185929412658302977" target="_blank" rel="noopener noreferrer">' . $icon('linkedin') . '<span>' . PWE_Functions::multi_translation("linkedin_newsletter") . '</span></a>';

if ($published_date !== '') {
    $output .= '<p class="pwe-post-custom__publication">' . PWE_Functions::multi_translation("publication_date") . ': <time datetime="' . esc_attr($published_iso) . '">' . esc_html($published_date) . '</time></p>';
}
$social_links = [];
if ($article_url) {
    $social_links['facebook'] = [PWE_Functions::multi_translation("share_facebook"), 'https://www.facebook.com/sharer/sharer.php?u=' . $share_url];
    $social_links['x'] = [PWE_Functions::multi_translation("share_x"), 'https://twitter.com/intent/tweet?url=' . $share_url . '&text=' . $share_title];
}
$social_links['instagram'] = [PWE_Functions::multi_translation("instagram_profile"), 'https://www.instagram.com/ptak_warsaw_expo/'];
if ($article_url) {
    $social_links['linkedin'] = [PWE_Functions::multi_translation("share_linkedin"), 'https://www.linkedin.com/sharing/share-offsite/?url=' . $share_url];
    $social_links['telegram'] = [PWE_Functions::multi_translation("share_telegram"), 'https://t.me/share/url?url=' . $share_url . '&text=' . $share_title];
}
$output .= '<nav class="pwe-post-custom__social" aria-label="' . esc_attr(PWE_Functions::multi_translation("social_media")) . '">';
foreach ($social_links as $name => $link) {
    $output .= '<a href="' . esc_url($link[1]) . '" aria-label="' . esc_attr($link[0] . ' — ' . PWE_Functions::multi_translation("opens_new_tab")) . '" title="' . esc_attr($link[0]) . '" target="_blank" rel="noopener noreferrer">' . $icon($name) . '</a>';
}
$output .= '</nav>
        </div>';

$output .= '
    </div>
</article>';

return $output;
