/**
 * Poti Mosaic Gallery - JavaScript Frontend
 * Gerencia lightbox e interações da galeria
 */

(function($) {
    'use strict';

    class PotiMosaicGallery {
        constructor() {
            this.lightbox = null;
            this.currentImageIndex = 0;
            this.images = [];
            this.init();
        }

        init() {
            this.setupLightbox();
            this.setupGalleryItems();
            this.setupKeyboardNavigation();
        }

        setupGalleryItems() {
            const galleries = document.querySelectorAll('.poti-mosaic-gallery');

            galleries.forEach((gallery) => {
                const items = gallery.querySelectorAll('.poti-gallery-item');
                const animation = gallery.getAttribute('data-animation') || 'fade';

                // Aplicar animação com delay
                items.forEach((item, index) => {
                    setTimeout(() => {
                        item.style.opacity = '1';
                    }, index * 100);
                });

                // Setup dos links do lightbox
                if (gallery.getAttribute('data-lightbox') === 'true') {
                    const links = gallery.querySelectorAll('.poti-gallery-link');

                    links.forEach((link, index) => {
                        link.addEventListener('click', (e) => {
                            e.preventDefault();
                            this.openLightbox(links, index);
                        });
                    });
                }
            });
        }

        setupLightbox() {
            this.lightbox = document.getElementById('poti-lightbox');

            if (!this.lightbox) return;

            // Fechar lightbox
            const closeBtn = this.lightbox.querySelector('.poti-lightbox-close');
            const overlay = this.lightbox.querySelector('.poti-lightbox-overlay');

            if (closeBtn) {
                closeBtn.addEventListener('click', () => this.closeLightbox());
            }

            if (overlay) {
                overlay.addEventListener('click', () => this.closeLightbox());
            }

            // Navegação
            const prevBtn = this.lightbox.querySelector('.poti-lightbox-prev');
            const nextBtn = this.lightbox.querySelector('.poti-lightbox-next');

            if (prevBtn) {
                prevBtn.addEventListener('click', () => this.previousImage());
            }

            if (nextBtn) {
                nextBtn.addEventListener('click', () => this.nextImage());
            }
        }

        setupKeyboardNavigation() {
            document.addEventListener('keydown', (e) => {
                if (!this.lightbox || !this.lightbox.classList.contains('active')) {
                    return;
                }

                switch(e.key) {
                    case 'Escape':
                        this.closeLightbox();
                        break;
                    case 'ArrowLeft':
                        this.previousImage();
                        break;
                    case 'ArrowRight':
                        this.nextImage();
                        break;
                }
            });
        }

        openLightbox(links, index) {
            this.images = Array.from(links);
            this.currentImageIndex = index;

            this.updateLightboxImage();
            this.lightbox.classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        closeLightbox() {
            this.lightbox.classList.remove('active');
            document.body.style.overflow = '';
        }

        nextImage() {
            this.currentImageIndex = (this.currentImageIndex + 1) % this.images.length;
            this.updateLightboxImage();
        }

        previousImage() {
            this.currentImageIndex = (this.currentImageIndex - 1 + this.images.length) % this.images.length;
            this.updateLightboxImage();
        }

        updateLightboxImage() {
            const currentLink = this.images[this.currentImageIndex];
            const imageUrl = currentLink.getAttribute('href');
            const caption = currentLink.getAttribute('data-caption') || '';
            const title = currentLink.getAttribute('data-title') || '';

            const lightboxImage = this.lightbox.querySelector('.poti-lightbox-image');
            const lightboxCaption = this.lightbox.querySelector('.poti-lightbox-caption');

            if (lightboxImage) {
                // Adicionar efeito de fade
                lightboxImage.style.opacity = '0';

                setTimeout(() => {
                    lightboxImage.src = imageUrl;
                    lightboxImage.alt = title;
                    lightboxImage.style.opacity = '1';
                }, 200);
            }

            if (lightboxCaption) {
                lightboxCaption.textContent = caption || title;
                lightboxCaption.style.display = (caption || title) ? 'block' : 'none';
            }

            // Atualizar contador (opcional)
            this.updateCounter();
        }

        updateCounter() {
            // Você pode adicionar um contador aqui se desejar
            // Ex: "Imagem 1 de 10"
        }

        /**
         * Lazy loading de imagens
         */
        setupLazyLoading() {
            const images = document.querySelectorAll('.poti-gallery-image[loading="lazy"]');

            if ('IntersectionObserver' in window) {
                const imageObserver = new IntersectionObserver((entries, observer) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            const img = entry.target;
                            img.src = img.dataset.src || img.src;
                            img.classList.add('loaded');
                            observer.unobserve(img);
                        }
                    });
                });

                images.forEach(img => imageObserver.observe(img));
            }
        }

        /**
         * Masonry layout (opcional para layouts mais complexos)
         */
        initMasonry() {
            const galleries = document.querySelectorAll('.poti-mosaic-gallery');

            galleries.forEach(gallery => {
                // Implementação básica de masonry se necessário
                // Pode usar bibliotecas como Masonry.js ou Isotope
            });
        }
    }

    // Inicializar quando o DOM estiver pronto
    $(document).ready(function() {
        new PotiMosaicGallery();
    });

    // Suporte para carregamento dinâmico (AJAX)
    $(document).on('poti_gallery_loaded', function() {
        new PotiMosaicGallery();
    });

})(jQuery);
