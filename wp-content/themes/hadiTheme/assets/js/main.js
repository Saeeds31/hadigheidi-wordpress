// Hide header on scroll down, show on scroll up
(function() {
    const header = document.getElementById('site-header');
    let lastScroll = 0;

    window.addEventListener('scroll', function() {
        const currentScroll = window.pageYOffset;

        if (currentScroll > lastScroll && currentScroll > 80) {
            header.classList.add('hidden');
        } else {
            header.classList.remove('hidden');
        }

        lastScroll = currentScroll;
    });
})();
// Hamburger menu toggle
(function() {
    const toggle    = document.getElementById('menu-toggle');
    const wrapper   = document.querySelector('.nav-menu-wrapper');
    const closeBtn  = document.getElementById('menu-close');
    const links     = document.querySelectorAll('.nav-menu a');

    if (toggle && wrapper) {
        toggle.addEventListener('click', function() {
            toggle.classList.toggle('active');
            wrapper.classList.toggle('open');
        });

        if (closeBtn) {
            closeBtn.addEventListener('click', function() {
                toggle.classList.remove('active');
                wrapper.classList.remove('open');
            });
        }

        links.forEach(function(link) {
            link.addEventListener('click', function() {
                toggle.classList.remove('active');
                wrapper.classList.remove('open');
            });
        });
    }
})();
// Portfolio single page slider
(function() {
    if (!document.getElementById('portfolio-single-page')) return;

    window.addEventListener('load', function() {
        new Swiper('.portfolio-single-swiper', {
            slidesPerView: 1,
            speed: 600,
            navigation: {
                nextEl: '.portfolio-single-next',
                prevEl: '.portfolio-single-prev',
            },
            pagination: {
                el: '.portfolio-single-pagination',
                clickable: true,
            },
            keyboard: { enabled: true },
        });
    });
})();
// Books
(function() {
    if (!document.getElementById('books-page')) return;

    window.addEventListener('load', function() {
        var lightbox        = document.getElementById('booksLightbox');
        var lightboxClose   = document.getElementById('booksLightboxClose');
        var lightboxWrapper = document.getElementById('booksLightboxWrapper');
        var lightboxText    = document.getElementById('booksLightboxText');
        var lightboxSwiper  = null;

        function openLightbox(item) {
            var data    = item.querySelector('.books-gallery-data');
            var images  = data.querySelectorAll('span[data-url]');
            var content = data.querySelector('.books-gallery-content').innerHTML;
            var title   = item.querySelector('.book-title').textContent;

            // Build slides
            lightboxWrapper.innerHTML = '';
            images.forEach(function(span) {
                var url = span.getAttribute('data-url');
                var div = document.createElement('div');
                div.className = 'swiper-slide';
                div.innerHTML = '<img src="' + url + '" alt="">';
                lightboxWrapper.appendChild(div);
            });

            // Set text
            lightboxText.innerHTML = '<h2>' + title + '</h2>' + content;

            lightbox.classList.add('active');
            document.body.style.overflow = 'hidden';

            setTimeout(function() {
                if (lightboxSwiper) lightboxSwiper.destroy(true, true);
                lightboxSwiper = new Swiper('#booksLightboxSwiper', {
                    slidesPerView: 1,
                    speed: 600,
                    navigation: {
                        nextEl: '.books-lightbox-next',
                        prevEl: '.books-lightbox-prev',
                    },
                    keyboard: { enabled: true },
                });
            }, 100);
        }

        function closeLightbox() {
            lightbox.classList.remove('active');
            document.body.style.overflow = '';
            if (lightboxSwiper) {
                lightboxSwiper.destroy(true, true);
                lightboxSwiper = null;
            }
        }

        document.querySelectorAll('.book-item').forEach(function(item) {
            item.addEventListener('click', function() {
                openLightbox(this);
            });
        });

        lightboxClose.addEventListener('click', closeLightbox);
        document.querySelector('.books-lightbox-overlay').addEventListener('click', closeLightbox);

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') closeLightbox();
        });
    });
})();