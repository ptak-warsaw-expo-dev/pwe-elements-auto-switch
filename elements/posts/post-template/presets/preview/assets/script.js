(function () {
    'use strict';

    function initPartnerSliders() {
        if (typeof window.Swiper !== 'function') return;

        document.querySelectorAll('.pwe-post-preview__partner-group').forEach(function (group) {
            if (group.querySelector('.pwe-post-preview__partner-slider')) return;
            var list = group.querySelector('ul');
            if (!list) return;
            var logos = Array.from(list.children).filter(function (item) {
                return item.classList.contains('pwe-post-preview__partner-logo');
            });
            if (logos.length <= 7) return;

            var content = document.createElement('div');
            content.className = 'pwe-post-preview__partner-content';
            var slider = document.createElement('div');
            slider.className = 'swiper pwe-post-preview__partner-slider';
            var wrapper = document.createElement('ul');
            wrapper.className = 'swiper-wrapper';
            list.before(content);
            content.appendChild(slider);
            slider.appendChild(wrapper);
            logos.forEach(function (logo) {
                logo.classList.add('swiper-slide');
                wrapper.appendChild(logo);
            });
            // Keep at least two full rows available for looping across Swiper versions.
            if (logos.length < 14) {
                logos.forEach(function (logo) {
                    var copy = logo.cloneNode(true);
                    copy.setAttribute('aria-hidden', 'true');
                    wrapper.appendChild(copy);
                });
            }
            if (list.children.length) content.appendChild(list);
            else list.remove();

            new window.Swiper(slider, {
                slidesPerView: 2,
                spaceBetween: 10,
                loop: true,
                speed: 3000,
                autoplay: {
                    delay: 0,
                    disableOnInteraction: false
                },
                breakpoints: {
                    600: { slidesPerView: 4, spaceBetween: 16 },
                    1024: { slidesPerView: 7, spaceBetween: 16 }
                }
            });
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initPartnerSliders);
    } else {
        initPartnerSliders();
    }
    window.addEventListener('load', initPartnerSliders);
}());
