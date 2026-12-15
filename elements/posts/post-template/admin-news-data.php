<?php
/** Optional manual editor for template news, including existing API data. */
if (!defined('ABSPATH')) exit;

final class PWE_Post_Template_Admin_Data {
    private const META = '_pwe_post_data';

    public static function has_data($document) {
        if ($document === '' || $document === null || $document === []) return false;
        // An empty API envelope is also eligible for manual entry.
        if (is_array($document) && array_key_exists('data', $document)) {
            return !in_array($document['data'], [[], '', null], true);
        }
        return true; // Preserve unexpected legacy values as well.
    }

    public static function register() {
        add_meta_box('pwe-post-template-data', 'Dane szablonu newsa', [__CLASS__, 'render'], 'post', 'normal', 'default');
    }

    private static function schemas() {
        $intro = [
            'title' => ['Tytuł artykułu', 'text'],
            'hero_url' => ['Adres zdjęcia', 'url'],
            'hero_alt' => ['Opis zdjęcia (alt)', 'text'],
        ];
        $copy = ['title' => ['Nagłówek', 'text'], 'description' => ['Treść', 'html']];
        $sections = ['Sekcje artykułu', $copy + ['paragraphs' => ['Akapity (jeden na wiersz)', 'html-lines']], 'repeat'];
        $links = ['label' => ['Tekst przycisku', 'text'], 'url' => ['Adres linku', 'url']];
        $photo = ['url' => ['Adres zdjęcia', 'url'], 'alt' => ['Opis zdjęcia (alt)', 'text']];
        $lead = ['eyebrow' => ['Etykieta nad tytułem', 'text'], 'lead' => ['Wstęp', 'html']];
        $metrics = [
            'visitors' => ['Odwiedzający', 'number'], 'exhibitors' => ['Wystawcy', 'number'],
            'area' => ['Powierzchnia (m²)', 'number'], 'countries' => ['Kraje', 'number'],
        ];
        return [
            'summary' => ['Podsumowanie', array_diff_key($intro, ['hero_alt' => true]) + [
                'description' => ['Wstęp', 'html'], 'year' => ['Rok edycji', 'number'],
                'statistics_title' => ['Nagłówek statystyk', 'html'],
                'statistics' => ['Statystyki', ['current_edition' => ['Bieżąca edycja', $metrics], 'previous_edition' => ['Poprzednia edycja', $metrics]]],
                'video_url' => ['Adres filmu YouTube', 'url'], 'video_title' => ['Tytuł filmu', 'html'],
                'video_description' => ['Opis filmu', 'html'],
                'additional_title' => ['Dodatkowy nagłówek', 'text'], 'additional_description' => ['Dodatkowa treść', 'html'],
                'gallery_title' => ['Nagłówek galerii', 'text'], 'gallery' => ['Adresy zdjęć galerii (jeden na wiersz)', 'url-lines'],
                'conferences_title' => ['Nagłówek konferencji', 'text'], 'conferences_text' => ['Opis konferencji', 'html'],
                'medal_ceremony_title' => ['Nagłówek ceremonii medalowej', 'html'],
                'medal_ceremony_description' => ['Opis ceremonii medalowej', 'html'], 'medal_ceremony_link' => ['Link do ceremonii medalowej', 'url'],
                'next_edition_title' => ['Nagłówek kolejnej edycji', 'html'], 'next_edition' => ['Opis kolejnej edycji', 'html'],
                'fair_url' => ['Adresy targów (oddzielone przecinkiem)', 'text'],
                'next_edition_image_url' => ['Zdjęcie kolejnej edycji', 'url'], 'next_edition_logo_url' => ['Logo kolejnej edycji', 'url'],
            ]],
            'preview' => ['Zapowiedź', $intro + [
                'description' => ['Wstęp', 'html'], 'exhibitions_title' => ['Nagłówek wystaw', 'text'],
                'exhibitions' => ['Wystawy', $copy + [
                    'topics' => ['Tematy (jeden na wiersz)', 'text-lines'],
                    'exhibitors' => ['Wystawcy', ['name' => ['Nazwa', 'text'], 'description' => ['Opis', 'text']], 'repeat'],
                ], 'repeat'],
                'partners_title' => ['Nagłówek partnerów', 'text'],
                'partners' => ['Grupy partnerów', [
                    'title' => ['Nazwa grupy', 'text'], 'names' => ['Nazwy partnerów (jedna na wiersz)', 'text-lines'],
                    'logotypes' => ['Logotypy', $photo, 'repeat'],
                ], 'repeat'],
                'program' => ['Program', $copy + [
                    'items' => ['Pozycje programu', $copy + ['day' => ['Dzień', 'text'], 'speakers' => ['Prelegenci (jeden na wiersz)', 'text-lines']], 'repeat'],
                ]],
                'highlights_title' => ['Nagłówek wyróżnionych punktów', 'text'], 'highlights' => ['Wyróżnione punkty', $copy, 'repeat'],
                'sections' => $sections, 'closing' => ['Zakończenie', $copy], 'registration_links' => ['Linki rejestracji', $links, 'repeat'],
            ]],
            'medal-ceremony' => ['Ceremonia medalowa', $intro + $lead + [
                'ceremony' => ['Ceremonia', $copy + ['people' => ['Osoby', ['name' => ['Imię i nazwisko', 'text'], 'role' => ['Rola', 'text']], 'repeat']]],
                'categories' => ['Kategorie medali', [
                    'title' => ['Nazwa kategorii', 'text'], 'winners' => ['Laureaci (jeden na wiersz)', 'text-lines'],
                    'awards' => ['Nagrody z opisem', ['winner' => ['Laureat', 'text'], 'description' => ['Opis nagrody', 'html']], 'repeat'],
                ], 'repeat'],
                'distinctions' => ['Wyróżnienia', $copy + ['winners' => ['Laureaci (jeden na wiersz)', 'text-lines']], 'repeat'],
                'gallery' => ['Galeria', $photo, 'repeat'], 'sections' => $sections,
            ]],
            'say-about-us' => ['Piszą o nas', $intro + ['lead' => $lead['lead'], 'fair_url' => ['Adres targów (np. https://readyfoodpolandexpo.com)', 'text'], 'year' => ['Rok edycji', 'number']] + [
                'quote' => ['Cytat', ['text' => ['Treść cytatu', 'html'], 'author' => ['Autor cytatu', 'text']]],
                'media' => ['Media', ['name' => ['Nazwa medium', 'text'], 'logo' => ['Adres logo', 'url'], 'url' => ['Adres publikacji', 'url']], 'repeat'],
                'sections' => $sections, 'closing' => ['Zakończenie', $copy], 'links' => ['Linki', $links, 'repeat'],
            ]],
            'custom' => ['Własny układ (kreator)', array_diff_key($intro, ['hero_alt' => true]) + [
                'fair_url' => ['Adres targów (np. https://readyfoodpolandexpo.com)', 'text'],
                'rows' => ['Wiersze', [
                    'cols' => ['Kolumny', [
                        'w' => ['Szerokość kolumny (1–12)', 'number'],
                        'blocks' => ['Bloki', [
                            'type' => ['Typ bloku (title, desc, img, button, quote)', 'text'],
                            'text' => ['Tekst', 'html'],
                            'size' => ['Rozmiar nagłówka (h2–h6)', 'text'],
                            'src' => ['Adres obrazka', 'url'],
                            'alt' => ['Opis obrazka (alt)', 'text'],
                            'url' => ['Adres linku', 'url'],
                            'style' => ['Styl (np. lead, muted, accent, center, outline, wide, square)', 'text'],
                        ], 'repeat'],
                    ], 'repeat'],
                ], 'repeat'],
            ]],
        ];
    }

    private static function inputs($fields, $prefix, $values = []) {
        static $repeat_id = 0;
        foreach ($fields as $key => $field) {
            [$label, $type] = $field;
            $name = $prefix . '[' . $key . ']';
            $value = $values[$key] ?? '';
            if (($field[2] ?? '') === 'repeat') {
                $token = '__PWE_ROW_' . (++$repeat_id) . '__';
                $rows = is_array($value) ? array_values($value) : [];
                echo '<section data-pwe-repeat data-token="' . esc_attr($token) . '" data-next-index="' . count($rows) . '"><h4>' . esc_html($label) . '</h4><div data-pwe-rows>';
                foreach ($rows as $index => $row) {
                    echo '<fieldset style="border:1px solid #ccc;padding:12px;margin-bottom:12px">';
                    self::inputs($type, $name . '[' . $index . ']', is_array($row) ? $row : []);
                    echo '<button type="button" class="button" data-pwe-remove>Usuń pozycję</button></fieldset>';
                }
                echo '</div><template><fieldset style="border:1px solid #ccc;padding:12px;margin-bottom:12px">';
                self::inputs($type, $name . '[' . $token . ']');
                echo '<button type="button" class="button" data-pwe-remove>Usuń pozycję</button></fieldset></template><button type="button" class="button" data-pwe-add>Dodaj pozycję</button></section>';
                continue;
            }
            if (is_array($type)) {
                echo '<fieldset><legend><strong>' . esc_html($label) . '</strong></legend>';
                self::inputs($type, $name, is_array($value) ? $value : []);
                echo '</fieldset>';
                continue;
            }
            echo '<p><label>' . esc_html($label) . '<br>';
            if (substr($type, -6) === '-lines' && is_array($value)) $value = implode("\n", array_filter($value, 'is_string'));
            $value = is_scalar($value) ? (string) $value : '';
            if ($type === 'html' || substr($type, -6) === '-lines') {
                echo '<textarea class="widefat" rows="4" name="' . esc_attr($name) . '">' . esc_textarea($value) . '</textarea>';
            } else {
                echo '<input class="widefat" type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '"' . ($type === 'number' ? ' min="0" step="any"' : '') . '>';
            }
            echo '</label></p>';
        }
    }

    private static function preview($value) {
        if (is_array($value)) {
            echo '<table class="widefat striped"><tbody>';
            foreach ($value as $key => $item) {
                echo '<tr><th scope="row" style="width:180px">' . esc_html((string) $key) . '</th><td style="overflow-wrap:anywhere">';
                self::preview($item);
                echo '</td></tr>';
            }
            echo '</tbody></table>';
        } else {
            echo '<span style="white-space:pre-wrap">' . esc_html(is_scalar($value) ? (string) $value : 'null') . '</span>';
        }
    }

    public static function render($post) {
        $document = get_post_meta($post->ID, self::META, true);
        if (self::has_data($document)) {
            echo '<details><summary>Podgląd zapisanych danych</summary>';
            self::preview($document);
            echo '<details><summary>Podgląd JSON</summary><pre style="white-space:pre-wrap;overflow-wrap:anywhere">' . esc_html(wp_json_encode($document, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)) . '</pre></details>';
            echo '</details>';
        }
        wp_nonce_field('pwe_news_data_' . $post->ID, 'pwe_news_data_nonce');
        echo '<input type="hidden" name="pwe_news_data_version" value="' . esc_attr(wp_hash(serialize($document))) . '">';
        $schemas = self::schemas();
        $selected = is_array($document) ? ($document['template'] ?? '') : '';
        if (!$selected) $selected = get_post_meta($post->ID, '_pwe_post_template', true);
        if ($selected === 'summary_v2') $selected = 'summary';
        if (!is_string($selected) || !isset($schemas[$selected])) $selected = '';
        $values = self::editable_data($document, $selected);
        echo '<div id="pwe-news-manual"><p>Możesz uzupełnić lub edytować dane szablonu. Zmiany zapiszesz przyciskiem „Zaktualizuj” lub „Zapisz szkic” wpisu.</p>';
        echo '<p>W treści wpisu dodaj blok Shortcode lub element WPBakery z kodem <code>[pwe-elements-auto-switch-post-template]</code>. Następnie zapisz szkic i otwórz Podgląd.</p>';
        echo '<p><label><input id="pwe-news-enable" type="checkbox" name="pwe_news_manual_enabled" value="1"> Edytuj dane szablonu</label></p>';
        echo '<fieldset id="pwe-news-fields" hidden disabled><p>Pola treści obsługują podstawowy HTML. Tytuł jest wymagany; pozostałe pola są opcjonalne.</p>';
        echo '<p><label>Szablon <select id="pwe-news-template" name="pwe_news_manual_template"><option value="">— Wybierz szablon —</option>';
        foreach ($schemas as $slug => [$label, $fields]) {
            echo '<option value="' . esc_attr($slug) . '"' . ($slug === $selected ? ' selected' : '') . '>' . esc_html($label . ' (' . $slug . ')') . '</option>';
        }
        echo '</select></label></p>';
        foreach ($schemas as $slug => [$label, $fields]) {
            echo '<fieldset data-pwe-template="' . esc_attr($slug) . '" hidden disabled><legend><strong>' . esc_html($label) . '</strong></legend>';
            self::inputs($fields, 'pwe_news_manual[' . $slug . ']', $slug === $selected ? $values : []);
            echo '</fieldset>';
        }
        echo '</fieldset></div>';
        ?>
        <script>
        (() => {
            const root = document.getElementById('pwe-news-manual');
            const toggle = root.querySelector('#pwe-news-enable');
            const fields = root.querySelector('#pwe-news-fields');
            const select = root.querySelector('#pwe-news-template');
            const sync = () => {
                fields.disabled = !toggle.checked;
                fields.hidden = !toggle.checked;
                select.required = toggle.checked;
                root.querySelectorAll('[data-pwe-template]').forEach(panel => {
                    const active = panel.dataset.pweTemplate === select.value;
                    panel.hidden = !active;
                    panel.disabled = !active || !toggle.checked;
                    panel.querySelector('[name="pwe_news_manual[' + panel.dataset.pweTemplate + '][title]"]').required = active && toggle.checked;
                });
            };
            toggle.addEventListener('change', sync);
            select.addEventListener('change', sync);
            sync();
            root.addEventListener('click', event => {
                if (event.target.matches('[data-pwe-remove]')) event.target.closest('fieldset').remove();
                if (!event.target.matches('[data-pwe-add]')) return;
                const group = event.target.closest('[data-pwe-repeat]');
                const source = Array.from(group.children).find(child => child.tagName === 'TEMPLATE');
                const rows = Array.from(group.children).find(child => child.hasAttribute('data-pwe-rows'));
                const index = Number(group.dataset.nextIndex || 0);
                group.dataset.nextIndex = index + 1;
                const row = document.createElement('template');
                // Replace this group's token inside nested templates, too.
                row.innerHTML = source.innerHTML.split(group.dataset.token).join(String(index));
                rows.appendChild(row.content.cloneNode(true));
            });
        })();
        </script>
        <?php
    }

    private static function editable_data($document, $template) {
        $data = is_array($document['data'] ?? null) ? $document['data'] : [];
        if ($template === 'summary') return $data;
        $data['hero_url'] = $data['hero_url'] ?? ($data['image']['url'] ?? '');
        $data['hero_alt'] = $data['hero_alt'] ?? ($data['image']['alt'] ?? '');
        if ($template === 'preview') $data['description'] = $data['description'] ?? ($data['lead'] ?? '');
        if ($template === 'say-about-us') {
            $data['lead'] = $data['lead'] ?? ($data['description'] ?? '');
            if (is_array($data['media'] ?? null)) {
                $data['media'] = array_map(static function ($row) { return is_string($row) ? ['name' => $row] : $row; }, $data['media']);
            }
        }
        return $data;
    }

    private static function clean($input, $fields, $previous = []) {
        $result = $previous;
        foreach ($fields as $key => $field) {
            [$label, $type] = $field;
            $value = $input[$key] ?? '';
            if (($field[2] ?? '') === 'repeat') {
                $rows = [];
                $old_rows = is_array($previous[$key] ?? null) ? array_values($previous[$key]) : [];
                foreach (is_array($value) ? $value : [] as $index => $row) {
                    if (!is_array($row)) continue;
                    $clean = self::clean($row, $type, is_array($old_rows[$index] ?? null) ? $old_rows[$index] : []);
                    if ($clean) $rows[] = $clean;
                }
                $value = $rows;
            } elseif (is_array($type)) {
                $value = self::clean(is_array($value) ? $value : [], $type, is_array($previous[$key] ?? null) ? $previous[$key] : []);
            } elseif (!is_string($value)) {
                $value = '';
            } elseif (substr($type, -6) === '-lines') {
                $lines = [];
                foreach (preg_split('/\R/u', $value) ?: [] as $line) {
                    $clean = self::clean(['line' => $line], ['line' => ['', substr($type, 0, -6)]]);
                    if (isset($clean['line']) && $clean['line'] !== '') $lines[] = $clean['line'];
                }
                $value = $lines;
            } elseif ($type === 'number') {
                $value = trim($value);
                if ($value !== '' && (!is_numeric($value) || !is_finite((float) $value) || (float) $value < 0)) {
                    wp_die('Nie zapisano danych: pole „' . esc_html($label) . '” wymaga liczby nieujemnej.', 'Nieprawidłowa liczba', ['back_link' => true]);
                }
                if ($value !== '') $value = 0 + $value;
            } elseif ($type === 'html') {
                $value = trim(wp_kses_post($value));
            } elseif ($type === 'url') {
                $value = esc_url_raw(trim($value), ['http', 'https']);
            } else {
                $value = sanitize_text_field($value);
            }
            $result[$key] = $value;
        }
        return $result;
    }

    public static function save($post_id) {
        if ((defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) || wp_is_post_revision($post_id) || wp_is_post_autosave($post_id)) return;
        if (!current_user_can('edit_post', $post_id)) return;
        $nonce = $_POST['pwe_news_data_nonce'] ?? '';
        if (!is_string($nonce) || !wp_verify_nonce(wp_unslash($nonce), 'pwe_news_data_' . $post_id)) return;
        if (($_POST['pwe_news_manual_enabled'] ?? '') !== '1') return;
        $previous = get_post_meta($post_id, self::META, true);
        $version = $_POST['pwe_news_data_version'] ?? '';
        if (!is_string($version) || !hash_equals(wp_hash(serialize($previous)), wp_unslash($version))) {
            wp_die('Dane newsa zmieniły się od otwarcia formularza. Odśwież edycję wpisu przed zapisaniem zmian.', 'Konflikt danych', ['back_link' => true]);
        }
        $schemas = self::schemas();
        $template = $_POST['pwe_news_manual_template'] ?? '';
        if (!is_string($template) || !isset($schemas[$template])) {
            wp_die('Nie zapisano danych: wybierz prawidłowy szablon.', 'Brak szablonu', ['back_link' => true]);
        }
        $submitted = $_POST['pwe_news_manual'] ?? [];
        $input = is_array($submitted) ? ($submitted[$template] ?? []) : [];
        if (!is_array($input)) return;
        $input = wp_unslash($input);
        // A missing form payload must never clear an existing document.
        if (!array_key_exists('title', $input)) return;
        $old_template = is_array($previous) ? ($previous['template'] ?? '') : '';
        if ($old_template === 'summary_v2') $old_template = 'summary';
        $old_data = $old_template === $template ? self::editable_data($previous, $template) : [];
        $data = self::clean($input, $schemas[$template][1], $old_data);
        $data['type'] = $template;
        if (!isset($data['title']) || trim($data['title']) === '') {
            wp_die('Nie zapisano danych szablonu: uzupełnij tytuł artykułu.', 'Brak tytułu', ['back_link' => true]);
        }
        // Recheck immediately before writing: an API import may have filled the post.
        if (get_post_meta($post_id, self::META, true) !== $previous) {
            wp_die('Dane newsa zmieniły się podczas zapisu. Odśwież edycję wpisu.', 'Konflikt danych', ['back_link' => true]);
        }
        $document = is_array($previous) ? $previous : [];
        $document['template'] = $template;
        $document['data'] = $data;
        $document = wp_slash($document);
        $saved = metadata_exists('post', $post_id, self::META)
            ? update_post_meta($post_id, self::META, $document, $previous)
            : add_post_meta($post_id, self::META, $document, true);
        if ($saved) update_post_meta($post_id, '_pwe_post_template', $template);
    }
}

add_action('add_meta_boxes_post', ['PWE_Post_Template_Admin_Data', 'register']);
add_action('save_post_post', ['PWE_Post_Template_Admin_Data', 'save']);
