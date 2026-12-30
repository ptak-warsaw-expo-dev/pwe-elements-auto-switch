<?php

// Wspolny podglad dla presetow all oraz single.
defined('ABSPATH') || exit;

$pwe_badge_assets_url = plugin_dir_url(__FILE__);
$pwe_badge_event_name = do_shortcode('[pwe_name_' . $lang . ']');
$pwe_badge_html = '
<div class="pwe-badge-preview" style="background: url(' . esc_url($pwe_badge_assets_url . 'badge_tlo.webp') . ') no-repeat center center; background-size: cover; height: 100%;">
<div class="pwe-badge-badge-mockup">
  <div class="pwe-badge-badge" aria-label="Identyfikator VIP Gold ' . esc_attr($pwe_badge_event_name) . '">
    <header class="pwe-badge-header" aria-label="' . esc_attr($pwe_badge_event_name) . '">
      <img class="pwe-badge-event-logo" alt="' . esc_attr($pwe_badge_event_name) . '" src="/doc/logo.webp">
      <p class="pwe-badge-vip-gold">VIP GOLD</p>
    </header>
    <img class="pwe-badge-gold-tongue" src="' . esc_url($pwe_badge_assets_url . 'gold-tongue.svg') . '" alt="" aria-hidden="true">
    <img class="pwe-badge-sparkles" src="' . esc_url($pwe_badge_assets_url . 'sparkles.svg') . '" alt="" aria-hidden="true">
    <section class="pwe-badge-identity" aria-label="Dane gościa">
      <h1><strong>GOŚĆ VIP</strong> / VIP GUEST</h1>
      <div class="pwe-badge-company"><strong>Nazwa Twojej Firmy</strong><span>Your Company Name</span></div>
    </section>
    <h2 class="pwe-badge-benefits-title">BĘDĄC VIP’EM ZYSKUJESZ <span>/ AS A VIP, YOU GAIN:</span></h2>
    <section class="pwe-badge-benefits' . (($fair_group === 'gr1') ? ' pwe-badge-benefits--two' : '') . '" aria-label="Korzyści VIP">
      <div class="pwe-badge-benefit"><img src="' . esc_url($pwe_badge_assets_url . 'conference.svg') . '" alt="" width="79" height="78"><strong>Udział w konferencjach</strong><span>Participation in conferences</span></div>
      <div class="pwe-badge-benefit"><img src="' . esc_url($pwe_badge_assets_url . 'concierge.svg') . '" alt="" width="79" height="78"><strong>Obsługa Concierge’a</strong><span>Concierge service</span></div>
      ' . (($fair_group !== 'gr1') ? '<div class="pwe-badge-benefit"><img src="' . esc_url($pwe_badge_assets_url . 'vip-room.svg') . '" alt="" width="79" height="78"><strong>VIP Room</strong><span>VIP Room</span></div>' : '') . '
    </section>
    <footer class="pwe-badge-footer">
      <div class="pwe-badge-contact">
        <div class="pwe-badge-contact-row">
          <svg class="pwe-badge-phone-icon" viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M6 2 2 5c-1 7 8 17 15 17l4-4-6-4-2 3c-3-1-5-4-6-7l3-2z"/></svg>
          <span class="pwe-badge-contact-text">' . esc_html((string) ($phone_number ?? '')) . '</span>
        </div>
        <div class="pwe-badge-contact-row pwe-badge-contact-row--email">
          <span class="pwe-badge-mail-icon" aria-hidden="true"><img src="' . esc_url($pwe_badge_assets_url . 'email.svg') . '" alt="" aria-hidden="true"></span>
          <span class="pwe-badge-contact-text">' . esc_html((string) ($email ?? '')) . '</span>
        </div>
      </div>
      <address><strong>PTAK WARSAW EXPO</strong>Al. Katowicka 62, 05-830 Nadarzyn</address>
      
      <img class="pwe-badge-qr" src="/doc/qr_code_rej.svg" alt="Kod QR rejestracji">
    </footer>
  </div>
  <img class="pwe-badge-badge-frame" src="' . esc_url($pwe_badge_assets_url . 'badge_obrys.webp') . '" alt="" aria-hidden="true" width="1400" height="1861">
  </div>
            </div>';

return $pwe_badge_html;
