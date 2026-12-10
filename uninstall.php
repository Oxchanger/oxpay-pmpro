<?php
/**
 * Uninstall cleanup for OxPay Crypto Payment Gateway for Paid Memberships Pro.
 *
 * @package OxPay_PMPro
 */

if (!defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}

$options = array(
    'pmpro_oxpay_api_url',
    'pmpro_oxpay_api_key',
    'pmpro_oxpay_webhook_secret',
    'pmpro_oxpay_custody_mode',
    'pmpro_oxpay_replay_protection',
);

foreach ($options as $option_name) {
    delete_option($option_name);
}
