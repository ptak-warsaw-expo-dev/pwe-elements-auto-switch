<?php
if (!defined('ABSPATH')) exit;

$output = '';
$image = is_array($news['image'] ?? null) ? $news['image'] : [];
$hero_url = $news['hero_url'] ?? ($image['url'] ?? '');
$hero_alt = $news['hero_alt'] ?? ($image['alt'] ?? ($news['title'] ?? ''));
$lead = $news['lead'] ?? ($news['description'] ?? '');
$quote = is_array($news['quote'] ?? null) ? $news['quote'] : [];
$quote_text = is_string($quote['text'] ?? null) ? trim($quote['text']) : '';
$quote_author = is_string($quote['author'] ?? null) ? trim($quote['author']) : '';
$sections = is_array($news['sections'] ?? null) ? $news['sections'] : [];
$closing = is_array($news['closing'] ?? null) ? $news['closing'] : [];
// Background lives on the fair's own domain (fair_url).
$fair_url = is_string($news['fair_url'] ?? null) ? trim(explode(',', $news['fair_url'])[0]) : '';
if ($fair_url !== '' && !preg_match('~^https?://~i', $fair_url)) $fair_url = 'https://' . $fair_url;
$fair_host = $fair_url !== '' ? wp_parse_url($fair_url, PHP_URL_HOST) : '';
$background_url = ($fair_host ? (wp_parse_url($fair_url, PHP_URL_SCHEME) ?: 'https') . '://' . $fair_host : '') . '/doc/background.webp';

// Media outlets: {name, url?, logo?} or plain strings.
$media = array_filter(is_array($news['media'] ?? null) ? $news['media'] : [], static function ($outlet) {
    if (is_string($outlet)) return trim($outlet) !== '';
    return is_array($outlet) && !empty($outlet['name']);
});

// Call to action link(s), with fallbacks.
$links = array_filter(is_array($news['links'] ?? null) ? $news['links'] : [], static function ($link) {
    return is_array($link) && !empty($link['label']) && !empty($link['url']) && esc_url($link['url']) !== '';
});
if (empty($links) && !empty($news['link']['url']) && !empty($news['link']['label'])) {
    $links[] = $news['link'];
}
if (empty($links) && !empty($news['event']['url']) && !empty($news['event']['link_label'])) {
    $links[] = ['url' => $news['event']['url'], 'label' => $news['event']['link_label']];
}


$output .= '
<article id="pwePostSayAboutUs" class="pwe-post-say-about-us">
    <div class="pwe-post-say-about-us__wrap">
        ' . (!empty($hero_url) ? '<div class="pwe-post-say-about-us__hero"><img src="' . esc_url($hero_url) . '" alt="' . esc_attr($hero_alt) . '" fetchpriority="high" decoding="async"></div>' : '') . '
        ' . (!empty($news['title']) ? '<h1>' . esc_html($news['title']) . '</h1>' : '');

if (!empty($media)) {
    $output .= '
        <div class="pwe-post-say-about-us__media">
            <span class="pwe-post-say-about-us__media-label">' . esc_html(PWE_Functions::multi_translation(count($media) > 1 ? 'media_many' : 'media_one')) . '</span>';
    foreach ($media as $outlet) {
        $name = is_array($outlet) ? $outlet['name'] : $outlet;
        $url = is_array($outlet) && is_string($outlet['url'] ?? null) && esc_url($outlet['url']) !== '' ? $outlet['url'] : '';
        $logo = is_array($outlet) && is_string($outlet['logo'] ?? null) && esc_url($outlet['logo']) !== '' ? $outlet['logo'] : '';
        $tag = $url ? 'a' : 'span';
        $output .= '
            <' . $tag . ' class="pwe-post-say-about-us__outlet"' . ($url ? ' href="' . esc_url($url) . '" target="_blank" rel="noopener"' : '') . '>
                ' . ($logo ? '<img class="pwe-post-say-about-us__logo" src="' . esc_url($logo) . '" alt="" loading="lazy" decoding="async">' : '') . esc_html($name) . '
            </' . $tag . '>';
    }
    $output .= '</div>';
}

$output .= (!empty($lead) ? '<div class="pwe-post-say-about-us__lead">' . wp_kses_post($lead) . '</div>' : '') . '
    </div>';

if ($quote_text !== '') {
    $output .= '
    <div class="pwe-post-say-about-us__quote">
        <div class="pwe-post-say-about-us__quote-bg" style="background-image:url(' . esc_url($background_url) . ')" aria-hidden="true"></div>' . '
        <figure>
            <blockquote>' . wp_kses_post($quote_text) . '</blockquote>
            ' . ($quote_author !== '' ? '<figcaption>' . esc_html($quote_author) . '</figcaption>' : '') . '
        </figure>
    </div>';
}

$output .= '
    <div class="pwe-post-say-about-us__wrap">';

foreach ($sections as $section) {
    if (!is_array($section)) continue;
    $paragraphs = array_filter(is_array($section['paragraphs'] ?? null) ? $section['paragraphs'] : [], static function ($paragraph) {
        return is_string($paragraph) && trim($paragraph) !== '';
    });
    if (empty($section['title']) && empty($section['description']) && empty($paragraphs)) continue;

    $output .= '
        <section class="pwe-post-say-about-us__section">
            ' . (!empty($section['title']) ? '<h2>' . esc_html($section['title']) . '</h2>' : '') . '
            ' . (!empty($section['description']) ? '<div class="pwe-post-say-about-us__text">' . wp_kses_post($section['description']) . '</div>' : '');
    foreach ($paragraphs as $paragraph) {
        $output .= '<div class="pwe-post-say-about-us__text">' . wp_kses_post($paragraph) . '</div>';
    }
    $output .= '</section>';
}

if (!empty($closing['title']) || !empty($closing['description']) || !empty($links)) {
    $output .= '
        <section class="pwe-post-say-about-us__cta">
            <img class="pwe-post-say-about-us__cta-bg" src="' . esc_url($background_url) . '" alt="" loading="lazy" decoding="async">' . '
            <div class="pwe-post-say-about-us__cta-content">
                <div class="pwe-post-say-about-us__cta-text">
                    ' . (!empty($closing['title']) ? '<h2>' . esc_html($closing['title']) . '</h2>' : '') . '
                    ' . (!empty($closing['description']) ? '<div class="pwe-post-say-about-us__text">' . wp_kses_post($closing['description']) . '</div>' : '') . '
                </div>';
    foreach ($links as $link) {
        $output .= '<a href="' . esc_url($link['url']) . '">' . esc_html($link['label']) . '</a>';
    }
    $output .= '
            </div>
        </section>';
}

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
        <div class="pwe-post-say-about-us__bottom">
            <p class="pwe-post-say-about-us__thanks">' . PWE_Functions::multi_translation("thanks_message") . '</p>
            <a class="pwe-post-say-about-us__newsletter" href="https://www.linkedin.com/build-relation/newsletter-follow?entityUrn=7185929412658302977" target="_blank" rel="noopener noreferrer">' . $icon('linkedin') . '<span>' . PWE_Functions::multi_translation("linkedin_newsletter") . '</span></a>';

if ($published_date !== '') {
    $output .= '<p class="pwe-post-say-about-us__publication">' . PWE_Functions::multi_translation("publication_date") . ': <time datetime="' . esc_attr($published_iso) . '">' . esc_html($published_date) . '</time></p>';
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
$output .= '<nav class="pwe-post-say-about-us__social" aria-label="' . esc_attr(PWE_Functions::multi_translation("social_media")) . '">';
foreach ($social_links as $name => $link) {
    $output .= '<a href="' . esc_url($link[1]) . '" aria-label="' . esc_attr($link[0] . ' — ' . PWE_Functions::multi_translation("opens_new_tab")) . '" title="' . esc_attr($link[0]) . '" target="_blank" rel="noopener noreferrer">' . $icon($name) . '</a>';
}
$output .= '</nav>
        </div>';

$output .= '
    </div>
</article>';

return $output;
