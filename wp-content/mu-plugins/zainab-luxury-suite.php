<?php
/**
 * Plugin Name: Zainab Collection - Haute Couture Luxury Suite
 * Description: Transforms Zainab Collection into a world-class luxury modest fashion e-commerce boutique on desktop and mobile.
 * Version: 1.0.1
 * Author: Antigravity Luxury Design
 */

if (!defined('ABSPATH')) {
    exit;
}

class Zainab_Luxury_Suite {
    const VERSION = '1.0.1';

    public function __construct() {
        // Unblock Desktop view & purge restriction
        add_filter('wp_get_custom_css', array($this, 'clean_desktop_blocker_css'), 999);
        add_action('init', array($this, 'purge_desktop_blocker_from_db'));

        add_action('wp_enqueue_scripts', array($this, 'enqueue_luxury_assets'), 999);
        add_action('astra_header_before', array($this, 'render_announcement_bar'), 5);
        add_action('wp_body_open', array($this, 'render_announcement_bar_fallback'), 5);
        add_action('woocommerce_single_product_summary', array($this, 'render_single_product_badges'), 35);
        add_action('wp_footer', array($this, 'render_mobile_bottom_nav'), 99);
        add_action('wp_footer', array($this, 'render_whatsapp_concierge'), 98);
    }

    /**
     * Remove the desktop blocker rule from Customizer CSS output
     */
    public function clean_desktop_blocker_css($css) {
        if (empty($css)) return $css;
        $cleaned = preg_replace('/@media[^{]*min-width[^{]*\{[\s\S]*?Please open this website on mobile device[\s\S]*?\}\s*\}/i', '', $css);
        $cleaned = str_replace('Please open this website on mobile device.', '', $cleaned);
        return $cleaned;
    }

    /**
     * Permanently remove the desktop blocker rule from the database
     */
    public function purge_desktop_blocker_from_db() {
        if (function_exists('wp_get_custom_css') && function_exists('wp_update_custom_css_post')) {
            $custom_css = wp_get_custom_css();
            if (strpos($custom_css, 'Please open this website on mobile device') !== false) {
                $cleaned = preg_replace('/@media[^{]*min-width[^{]*\{[\s\S]*?Please open this website on mobile device[\s\S]*?\}\s*\}/i', '', $custom_css);
                $cleaned = str_replace('Please open this website on mobile device.', '', $cleaned);
                wp_update_custom_css_post($cleaned);
            }
        }
    }

    /**
     * Enqueue Google Fonts and Luxury Design Assets
     */
    public function enqueue_luxury_assets() {
        // Enqueue Haute Couture Typography
        wp_enqueue_style(
            'zc-google-fonts',
            'https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,400&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap',
            array(),
            null
        );

        $plugin_url = content_url('/mu-plugins/zainab-assets/');

        // Enqueue Main Luxury Stylesheet (High priority to override defaults)
        wp_enqueue_style(
            'zc-luxury-theme',
            $plugin_url . 'luxury-theme.css',
            array(),
            time() // Cache bust for instant updates
        );

        // Enqueue Interactive Features
        wp_enqueue_script(
            'zc-luxury-js',
            $plugin_url . 'luxury-theme.js',
            array('jquery'),
            time(),
            true
        );
    }

    /**
     * Render Top Announcement Bar with Running Marquee
     */
    public function render_announcement_bar() {
        static $rendered = false;
        if ($rendered) return;
        $rendered = true;
        ?>
        <div class="zc-announcement-bar" role="region" aria-label="Store Announcement">
            <div class="zc-marquee-track">
                <div class="zc-marquee-item">
                    <span class="zc-star">✦</span>
                    <span>Free Express Shipping on Orders Over ₹999</span>
                </div>
                <div class="zc-marquee-item">
                    <span class="zc-star">✦</span>
                    <span>Handcrafted Luxury Abayas & Burkhas</span>
                </div>
                <div class="zc-marquee-item">
                    <span class="zc-star">✦</span>
                    <span>Cash on Delivery & Easy Exchanges Available</span>
                </div>
                <div class="zc-marquee-item">
                    <span class="zc-star">✦</span>
                    <span>Premium Breathable Fabrics Tailored for Grace</span>
                </div>
                <!-- Duplicate for seamless continuous ticker -->
                <div class="zc-marquee-item">
                    <span class="zc-star">✦</span>
                    <span>Free Express Shipping on Orders Over ₹999</span>
                </div>
                <div class="zc-marquee-item">
                    <span class="zc-star">✦</span>
                    <span>Handcrafted Luxury Abayas & Burkhas</span>
                </div>
                <div class="zc-marquee-item">
                    <span class="zc-star">✦</span>
                    <span>Cash on Delivery & Easy Exchanges Available</span>
                </div>
                <div class="zc-marquee-item">
                    <span class="zc-star">✦</span>
                    <span>Premium Breathable Fabrics Tailored for Grace</span>
                </div>
            </div>
        </div>
        <?php
    }

    public function render_announcement_bar_fallback() {
        if (!did_action('astra_header_before')) {
            $this->render_announcement_bar();
        }
    }

    /**
     * Render Reassurance Badges on Single Product Page
     */
    public function render_single_product_badges() {
        ?>
        <div class="zc-trust-badges">
            <div class="zc-trust-item">
                <span class="zc-trust-icon">🚚</span>
                <span>Dispatches in 24–48 Hours</span>
            </div>
            <div class="zc-trust-item">
                <span class="zc-trust-icon">✨</span>
                <span>100% Handcrafted Premium Fabric</span>
            </div>
            <div class="zc-trust-item">
                <span class="zc-trust-icon">💳</span>
                <span>Cash on Delivery Available</span>
            </div>
            <div class="zc-trust-item">
                <span class="zc-trust-icon">🔄</span>
                <span>7-Day Easy Exchange Policy</span>
            </div>
        </div>
        <?php
    }

    /**
     * Render Native App-Like Bottom Navigation Bar for Mobile
     */
    public function render_mobile_bottom_nav() {
        $cart_url = function_exists('wc_get_cart_url') ? wc_get_cart_url() : home_url('/cart-2/');
        $cart_count = (function_exists('WC') && WC()->cart) ? WC()->cart->get_cart_contents_count() : 0;
        ?>
        <nav class="zc-mobile-bottom-nav" aria-label="Mobile Navigation">
            <a href="<?php echo esc_url(home_url('/')); ?>" class="zc-mobile-nav-link">
                <svg viewBox="0 0 24 24"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
                <span>Home</span>
            </a>
            <a href="<?php echo esc_url(home_url('/store/')); ?>" class="zc-mobile-nav-link">
                <svg viewBox="0 0 24 24"><rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect><line x1="8" y1="21" x2="16" y2="21"></line><line x1="12" y1="17" x2="12" y2="21"></line></svg>
                <span>Shop</span>
            </a>
            <a href="<?php echo esc_url(home_url('/product-category/women/')); ?>" class="zc-mobile-nav-link">
                <svg viewBox="0 0 24 24"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"></path><line x1="7" y1="7" x2="7.01" y2="7"></line></svg>
                <span>Abayas</span>
            </a>
            <a href="<?php echo esc_url($cart_url); ?>" class="zc-mobile-nav-link">
                <svg viewBox="0 0 24 24"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path><line x1="3" y1="6" x2="21" y2="6"></line><path d="M16 10a4 4 0 0 1-8 0"></path></svg>
                <span class="zc-mobile-cart-badge" style="<?php echo $cart_count > 0 ? 'display:flex;' : 'display:none;'; ?>">
                    <?php echo esc_html($cart_count); ?>
                </span>
                <span>Cart</span>
            </a>
            <a href="https://wa.me/?text=Hello%20Zainab%20Collection%2C%20I%20would%20like%20assistance%20with%20an%20order" target="_blank" rel="noopener noreferrer" class="zc-mobile-nav-link">
                <svg viewBox="0 0 24 24"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path></svg>
                <span>Stylist</span>
            </a>
        </nav>
        <?php
    }

    /**
     * Render Floating WhatsApp Stylist Concierge
     */
    public function render_whatsapp_concierge() {
        ?>
        <a href="https://wa.me/?text=Hello%20Zainab%20Collection%2C%20I%20would%20like%20assistance%20with%20my%20modest%20wear%20order" 
           target="_blank" 
           rel="noopener noreferrer" 
           class="zc-whatsapp-float" 
           aria-label="Chat with Stylist on WhatsApp">
            <svg viewBox="0 0 24 24">
                <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.312.045-.634.072-1.019-.072-.252-.095-.583-.211-1.002-.395-1.776-.78-2.934-2.575-3.023-2.695-.088-.12-.719-.958-.719-1.826 0-.868.455-1.296.617-1.472.162-.176.353-.221.47-.221.118 0 .235.002.338.006.109.004.256-.041.4.306.148.356.505 1.233.549 1.323.044.09.073.195.015.312-.059.117-.089.19-.176.293-.088.103-.186.23-.265.309-.091.09-.185.188-.08.368.106.18.471.777 1.011 1.258.697.62 1.285.813 1.468.904.183.09.29-.078.397-.202.108-.124.463-.538.586-.723.123-.185.247-.154.416-.092.169.062 1.077.507 1.262.599.185.092.308.138.354.215.045.077.045.447-.099.852zM12 2C6.477 2 2 6.477 2 12c0 1.89.525 3.66 1.438 5.168L2 22l4.98-1.306A9.957 9.957 0 0 0 12 22c5.523 0 10-4.477 10-10S17.523 2 12 2z"/>
            </svg>
            <span class="zc-whatsapp-text">Stylist Support</span>
        </a>
        <?php
    }
}

new Zainab_Luxury_Suite();
