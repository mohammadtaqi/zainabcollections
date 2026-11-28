/**
 * Zainab Collection - Haute Couture Interactive Suite
 * Lightweight, vanilla JavaScript for sticky header, cart sync, and mobile navigation
 */
(function() {
  'use strict';

  document.addEventListener('DOMContentLoaded', function() {
    // 1. Mobile Bottom Bar Active Item Detection
    var currentPath = window.location.pathname;
    var mobileLinks = document.querySelectorAll('.zc-mobile-nav-link');
    mobileLinks.forEach(function(link) {
      var href = link.getAttribute('href');
      if (href) {
        var linkPath = new URL(href, window.location.origin).pathname;
        if (currentPath === linkPath || (linkPath !== '/' && currentPath.indexOf(linkPath) === 0)) {
          link.classList.add('active');
        }
      }
    });

    // 2. Sync Cart Counter
    function updateMobileCartCount(count) {
      var badge = document.querySelector('.zc-mobile-cart-badge');
      if (badge) {
        badge.textContent = count;
        badge.style.display = count > 0 ? 'flex' : 'none';
      }
    }

    // Initial check from Astra / Modern Cart header total
    var astraCart = document.querySelector('.ast-site-header-cart i.astra-icon');
    if (astraCart && astraCart.hasAttribute('data-cart-total')) {
      var total = parseInt(astraCart.getAttribute('data-cart-total'), 10) || 0;
      updateMobileCartCount(total);
    }

    // Listen to jQuery / WooCommerce cart events if available
    if (window.jQuery) {
      window.jQuery(document.body).on('added_to_cart removed_from_cart wc_fragments_refreshed', function(event, fragments) {
        var cartCountElem = document.querySelector('.ast-site-header-cart i.astra-icon');
        if (cartCountElem && cartCountElem.hasAttribute('data-cart-total')) {
          var updatedCount = parseInt(cartCountElem.getAttribute('data-cart-total'), 10) || 0;
          updateMobileCartCount(updatedCount);
        }
      });
    }

    // 3. Header Scroll Elevation
    var header = document.querySelector('.main-header-bar-wrap');
    if (header) {
      window.addEventListener('scroll', function() {
        if (window.scrollY > 20) {
          header.classList.add('zc-scrolled');
        } else {
          header.classList.remove('zc-scrolled');
        }
      }, { passive: true });
    }
  });
})();
