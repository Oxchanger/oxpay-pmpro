<?php
/**
 * Plugin Name:       OxPay Crypto Payment Gateway for Paid Memberships Pro
 * Plugin URI:        https://oxwallet.app/oxpay
 * Description:       Accept USDT (TRC-20, TON, BEP-20, Polygon, Arbitrum, Base, ERC-20), USDC, TON, SOL, BTC & more for Paid Memberships Pro via OxPay (Non-Custodial Direct Wallet or Custodial Vault).
 * Version:           1.0.0
 * Requires at least: 5.8
 * Requires PHP:      7.4
 * Author:            OxWallet / OxLabs
 * Author URI:        https://oxwallet.app
 * License:           MIT
 * License URI:       https://opensource.org/licenses/MIT
 * Text Domain:       oxpay-pmpro
 * Domain Path:       /languages
 */

if (!defined('ABSPATH')) {
    exit;
}

define('OXPAY_PMPRO_VERSION', '1.0.0');
define('OXPAY_PMPRO_PLUGIN_FILE', __FILE__);
define('OXPAY_PMPRO_PLUGIN_DIR', plugin_dir_path(__FILE__));

/**
 * Add Settings action link on the WordPress Plugins page.
 */
add_filter('plugin_action_links_' . plugin_basename(__FILE__), function ($links) {
    $url = admin_url('admin.php?page=pmpro-paymentsettings');
    array_unshift($links, '<a href="' . esc_url($url) . '">' . esc_html__('Settings', 'oxpay-pmpro') . '</a>');
    return $links;
});

/**
 * Load the OxPay gateway class once Paid Memberships Pro is initialized.
 */
function oxpay_pmpro_load_gateway() {
    if (!class_exists('PMProGateway')) {
        return;
    }

    require_once OXPAY_PMPRO_PLUGIN_DIR . 'classes/class.pmprogateway_oxpay.php';
    PMProGateway_oxpay::init();
}
add_action('plugins_loaded', 'oxpay_pmpro_load_gateway', 20);
