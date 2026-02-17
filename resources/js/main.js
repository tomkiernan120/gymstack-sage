/**
 * GymStack Main JavaScript
 */

// Wait for DOM and jQuery to be ready
document.addEventListener('DOMContentLoaded', function() {
    if (typeof jQuery === 'undefined') {
        console.warn('jQuery is not loaded');
        return;
    }
    
    const $ = jQuery;
    
    // Mobile Menu Toggle
    function initMobileMenu() {
        const toggle = $('.mobile-menu-toggle');
        const nav = $('.main-navigation');
        
        toggle.on('click', function() {
            nav.toggleClass('active');
            $(this).toggleClass('active');
        });
        
        // Close menu when clicking outside
        $(document).on('click', function(e) {
            if (!$(e.target).closest('.main-navigation, .mobile-menu-toggle').length) {
                nav.removeClass('active');
                toggle.removeClass('active');
            }
        });
    }
    
    // Smooth Scroll
    function initSmoothScroll() {
        $('a[href^="#"]').on('click', function(e) {
            const target = $(this.getAttribute('href'));
            if (target.length) {
                e.preventDefault();
                $('html, body').animate({
                    scrollTop: target.offset().top - 80
                }, 600);
            }
        });
    }
    
    // Sticky Header
    function initStickyHeader() {
        const header = $('.site-header');
        let lastScroll = 0;
        
        $(window).on('scroll', function() {
            const currentScroll = $(this).scrollTop();
            
            if (currentScroll > 100) {
                header.addClass('scrolled');
            } else {
                header.removeClass('scrolled');
            }
            
            lastScroll = currentScroll;
        });
    }
    
    // Add to Cart AJAX
    function initAjaxAddToCart() {
        $(document).on('click', '.ajax_add_to_cart', function(e) {
            e.preventDefault();
            
            const $button = $(this);
            const productId = $button.data('product_id');
            
            $button.addClass('loading');
            
            $.ajax({
                url: gymstackData.ajaxUrl,
                type: 'POST',
                data: {
                    action: 'gymstack_add_to_cart',
                    product_id: productId,
                    nonce: gymstackData.nonce
                },
                success: function(response) {
                    if (response.success) {
                        // Update cart count
                        updateCartCount();
                        
                        // Show success message
                        showNotification('Product added to cart!', 'success');
                    }
                },
                complete: function() {
                    $button.removeClass('loading');
                }
            });
        });
    }
    
    // Update Cart Count
    function updateCartCount() {
        $.ajax({
            url: gymstackData.ajaxUrl,
            type: 'POST',
            data: {
                action: 'gymstack_get_cart_count',
                nonce: gymstackData.nonce
            },
            success: function(response) {
                if (response.success) {
                    $('.cart-count').text(response.data.count);
                }
            }
        });
    }
    
    // Show Notification
    function showNotification(message, type = 'info') {
        const notification = $('<div>', {
            class: `notification notification-${type}`,
            text: message
        });
        
        $('body').append(notification);
        
        setTimeout(() => {
            notification.addClass('show');
        }, 100);
        
        setTimeout(() => {
            notification.removeClass('show');
            setTimeout(() => {
                notification.remove();
            }, 300);
        }, 3000);
    }
    
    // Product Gallery
    function initProductGallery() {
        if ($('.woocommerce-product-gallery').length) {
            // Add custom gallery enhancements
            $('.woocommerce-product-gallery__image').on('click', function() {
                // Custom lightbox functionality could go here
            });
        }
    }
    
    // Quantity Input
    function initQuantityInput() {
        $(document).on('click', '.quantity-plus, .quantity-minus', function() {
            const $input = $(this).siblings('input.qty');
            const currentVal = parseInt($input.val()) || 0;
            const max = parseInt($input.attr('max')) || 999;
            const min = parseInt($input.attr('min')) || 1;
            
            if ($(this).hasClass('quantity-plus')) {
                if (currentVal < max) {
                    $input.val(currentVal + 1).trigger('change');
                }
            } else {
                if (currentVal > min) {
                    $input.val(currentVal - 1).trigger('change');
                }
            }
        });
    }
    
    // Scroll Animations
    function initScrollAnimations() {
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };
        
        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('fade-in-up');
                    observer.unobserve(entry.target);
                }
            });
        }, observerOptions);
        
        $('.product-card, .feature-item, .testimonial-card').each(function() {
            observer.observe(this);
        });
    }
    
    // Product Filter
    function initProductFilter() {
        $('.filter-btn').on('click', function() {
            const filter = $(this).data('filter');
            
            $('.filter-btn').removeClass('active');
            $(this).addClass('active');
            
            if (filter === 'all') {
                $('.product-card').fadeIn();
            } else {
                $('.product-card').hide();
                $(`.product-card[data-category="${filter}"]`).fadeIn();
            }
        });
    }
    
    // Initialize on Document Ready
    $(document).ready(function() {
        // Initialize all functions
        initMobileMenu();
        initSmoothScroll();
        initStickyHeader();
        initAjaxAddToCart();
        initProductGallery();
        initQuantityInput();
        initScrollAnimations();
        initProductFilter();
        
        // Update cart count on page load
        updateCartCount();
    });
});
