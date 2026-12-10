<?php
/**
 * OxPay Payment Gateway class for Paid Memberships Pro.
 *
 * @package OxPay_PMPro
 */

if (!defined('ABSPATH')) {
    exit;
}

class PMProGateway_oxpay extends PMProGateway {
    /**
     * @param string|null $gateway
     */
    public function __construct($gateway = null) {
        $this->gateway = $gateway;
        return $this->gateway;
    }

    /**
     * Register all Paid Memberships Pro hooks and webhook listener.
     */
    public static function init() {
        add_filter('pmpro_gateways', array(__CLASS__, 'pmpro_gateways'));
        add_filter('pmpro_payment_options', array(__CLASS__, 'pmpro_payment_options'));
        add_filter('pmpro_payment_option_fields', array(__CLASS__, 'pmpro_payment_option_fields'), 10, 2);

        $gateway = function_exists('pmpro_getGateway') ? pmpro_getGateway() : '';
        if ('oxpay' === $gateway) {
            add_filter('pmpro_include_billing_address_fields', '__return_false');
            add_filter('pmpro_include_payment_information_fields', array(__CLASS__, 'pmpro_include_payment_information_fields'));
            add_filter('pmpro_required_billing_fields', array(__CLASS__, 'pmpro_required_billing_fields'));
            add_filter('pmpro_checkout_default_submit_button', array(__CLASS__, 'pmpro_checkout_default_submit_button'));
            add_action('pmpro_checkout_before_change_membership_level', array(__CLASS__, 'pmpro_checkout_before_change_membership_level'), 10, 2);
        }

        add_action('init', array(__CLASS__, 'handle_webhook'));
    }

    /**
     * Add OxPay to the PMPro gateways dropdown.
     *
     * @param array $gateways
     * @return array
     */
    public static function pmpro_gateways($gateways) {
        if (empty($gateways['oxpay'])) {
            $gateways['oxpay'] = __('OxPay Crypto Gateway (OxWallet)', 'oxpay-pmpro');
        }
        return $gateways;
    }

    /**
     * Register OxPay settings keys saved by PMPro Payment Settings.
     *
     * @param array $options
     * @return array
     */
    public static function pmpro_payment_options($options) {
        $oxpay_options = array(
            'oxpay_api_url',
            'oxpay_api_key',
            'oxpay_webhook_secret',
            'oxpay_custody_mode',
            'oxpay_replay_protection',
        );

        return array_merge($oxpay_options, $options);
    }

    /**
     * Render OxPay gateway fields on PMPro -> Settings -> Payment Gateway & SSL.
     *
     * @param array  $values
     * @param string $gateway
     */
    public static function pmpro_payment_option_fields($values, $gateway) {
        $api_url           = !empty($values['oxpay_api_url']) ? $values['oxpay_api_url'] : 'https://oxwallet.app';
        $api_key           = isset($values['oxpay_api_key']) ? $values['oxpay_api_key'] : '';
        $webhook_secret    = isset($values['oxpay_webhook_secret']) ? $values['oxpay_webhook_secret'] : '';
        $custody_mode      = isset($values['oxpay_custody_mode']) ? $values['oxpay_custody_mode'] : '';
        $replay_protection = isset($values['oxpay_replay_protection']) ? $values['oxpay_replay_protection'] : '1';
        $webhook_url       = home_url('/?pmpro-oxpay-webhook=1');
        $row_style         = ('oxpay' !== $gateway) ? 'display: none;' : '';
        ?>
        <tr class="pmpro_settings_divider gateway gateway_oxpay" style="<?php echo esc_attr($row_style); ?>">
            <td colspan="2">
                <hr />
                <h2><?php esc_html_e('OxPay Crypto Gateway Settings', 'oxpay-pmpro'); ?></h2>
            </td>
        </tr>
        <tr class="gateway gateway_oxpay" style="<?php echo esc_attr($row_style); ?>">
            <th scope="row" valign="top">
                <label for="oxpay_api_url"><?php esc_html_e('OxPay API Base URL', 'oxpay-pmpro'); ?></label>
            </th>
            <td>
                <input type="url" id="oxpay_api_url" name="oxpay_api_url" class="regular-text" value="<?php echo esc_attr($api_url); ?>" />
                <p class="description"><?php esc_html_e('Default: https://oxwallet.app', 'oxpay-pmpro'); ?></p>
            </td>
        </tr>
        <tr class="gateway gateway_oxpay" style="<?php echo esc_attr($row_style); ?>">
            <th scope="row" valign="top">
                <label for="oxpay_api_key"><?php esc_html_e('OxPay API Key (X-OxPay-Key)', 'oxpay-pmpro'); ?></label>
            </th>
            <td>
                <input type="password" id="oxpay_api_key" name="oxpay_api_key" class="regular-text" value="<?php echo esc_attr($api_key); ?>" autocomplete="off" />
                <p class="description"><?php esc_html_e('Paste your Live (oxp_live_...) or Sandbox (oxp_test_...) API key from OxWallet Merchant Hub (https://oxwallet.app/oxpay).', 'oxpay-pmpro'); ?></p>
            </td>
        </tr>
        <tr class="gateway gateway_oxpay" style="<?php echo esc_attr($row_style); ?>">
            <th scope="row" valign="top">
                <label for="oxpay_webhook_secret"><?php esc_html_e('Webhook Secret (HMAC-SHA256)', 'oxpay-pmpro'); ?></label>
            </th>
            <td>
                <input type="password" id="oxpay_webhook_secret" name="oxpay_webhook_secret" class="regular-text" value="<?php echo esc_attr($webhook_secret); ?>" autocomplete="off" />
                <p class="description">
                    <?php
                    echo wp_kses(
                        sprintf(
                            /* translators: %s: Webhook URL */
                            __('Set your OxPay Webhook URL to: %s', 'oxpay-pmpro'),
                            '<code>' . esc_html($webhook_url) . '</code>'
                        ),
                        array('code' => array())
                    );
                    ?>
                </p>
            </td>
        </tr>
        <tr class="gateway gateway_oxpay" style="<?php echo esc_attr($row_style); ?>">
            <th scope="row" valign="top">
                <label for="oxpay_custody_mode"><?php esc_html_e('Custody Mode Override', 'oxpay-pmpro'); ?></label>
            </th>
            <td>
                <select id="oxpay_custody_mode" name="oxpay_custody_mode">
                    <option value="" <?php selected($custody_mode, ''); ?>><?php esc_html_e('Use Store Default', 'oxpay-pmpro'); ?></option>
                    <option value="non_custodial" <?php selected($custody_mode, 'non_custodial'); ?>><?php esc_html_e('Non-Custodial (Direct to Merchant Wallet)', 'oxpay-pmpro'); ?></option>
                    <option value="custodial" <?php selected($custody_mode, 'custodial'); ?>><?php esc_html_e('Custodial (OxPay Merchant Vault)', 'oxpay-pmpro'); ?></option>
                </select>
            </td>
        </tr>
        <tr class="gateway gateway_oxpay" style="<?php echo esc_attr($row_style); ?>">
            <th scope="row" valign="top">
                <label for="oxpay_replay_protection"><?php esc_html_e('Webhook Replay Protection', 'oxpay-pmpro'); ?></label>
            </th>
            <td>
                <select id="oxpay_replay_protection" name="oxpay_replay_protection">
                    <option value="1" <?php selected($replay_protection, '1'); ?>><?php esc_html_e('Enabled (5-minute window)', 'oxpay-pmpro'); ?></option>
                    <option value="0" <?php selected($replay_protection, '0'); ?>><?php esc_html_e('Disabled', 'oxpay-pmpro'); ?></option>
                </select>
            </td>
        </tr>
        <?php
    }

    /**
     * Replace default credit card form with OxPay informational box.
     *
     * @param bool $include
     * @return bool
     */
    public static function pmpro_include_payment_information_fields($include) {
        echo '<div id="pmpro_payment_information_fields" class="pmpro_checkout">';
        echo '<h3><span class="pmpro_checkout-h3-name">' . esc_html__('Pay with Crypto (OxPay)', 'oxpay-pmpro') . '</span></h3>';
        echo '<p>' . esc_html__('You will be redirected to OxPay hosted checkout to pay with USDT (TRC-20, TON, BEP-20, Polygon, Arbitrum, Base, ERC-20), USDC, TON, SOL, or Bitcoin.', 'oxpay-pmpro') . '</p>';
        echo '</div>';
        return false;
    }

    /**
     * Remove credit card fields from PMPro required billing fields.
     *
     * @param array $fields
     * @return array
     */
    public static function pmpro_required_billing_fields($fields) {
        unset(
            $fields['bfirstname'],
            $fields['blastname'],
            $fields['baddress1'],
            $fields['bcity'],
            $fields['bstate'],
            $fields['bzipcode'],
            $fields['bphone'],
            $fields['bemail'],
            $fields['bcountry'],
            $fields['CardType'],
            $fields['AccountNumber'],
            $fields['ExpirationMonth'],
            $fields['ExpirationYear'],
            $fields['CVV']
        );
        return $fields;
    }

    /**
     * Customize checkout button text for OxPay.
     *
     * @param bool $show
     * @return bool
     */
    public static function pmpro_checkout_default_submit_button($show) {
        return $show;
    }

    /**
     * Prevent immediate membership activation before off-site payment is confirmed,
     * and redirect the member to OxPay hosted checkout.
     *
     * @param int         $user_id
     * @param MemberOrder $morder
     */
    public static function pmpro_checkout_before_change_membership_level($user_id, $morder) {
        if (empty($morder) || 'oxpay' !== $morder->gateway) {
            return;
        }

        $checkout_url = !empty($morder->oxpay_checkout_url) ? $morder->oxpay_checkout_url : '';
        if ('' !== $checkout_url) {
            wp_redirect(esc_url_raw($checkout_url));
            exit;
        }
    }

    /**
     * Retrieve an OxPay invoice via GET /v1/pay/invoices/{invoiceCode}.
     *
     * @param string $invoice_code
     * @return array|WP_Error
     */
    public static function get_invoice($invoice_code) {
        $api_url      = untrailingslashit(esc_url_raw((string) pmpro_getOption('oxpay_api_url')));
        $api_url      = '' !== $api_url ? $api_url : 'https://oxwallet.app';
        $api_key      = trim((string) pmpro_getOption('oxpay_api_key'));
        $invoice_code = sanitize_text_field((string) $invoice_code);

        if ('' === $api_key || '' === $invoice_code) {
            return new WP_Error('oxpay_invalid_request', 'Missing OxPay API key or invoice code.');
        }

        $response = wp_remote_get(
            $api_url . '/v1/pay/invoices/' . rawurlencode($invoice_code),
            array(
                'timeout' => 20,
                'headers' => array(
                    'Accept'      => 'application/json',
                    'X-OxPay-Key' => $api_key,
                ),
            )
        );

        if (is_wp_error($response)) {
            return $response;
        }

        $code = (int) wp_remote_retrieve_response_code($response);
        $body = json_decode(wp_remote_retrieve_body($response), true);
        if ($code < 200 || $code >= 300 || !is_array($body)) {
            $err = (is_array($body) && !empty($body['error'])) ? sanitize_text_field((string) $body['error']) : 'Unable to fetch OxPay invoice.';
            return new WP_Error('oxpay_api_error', $err);
        }

        return $body;
    }

    /**
     * Create an OxPay invoice during PMPro checkout processing.
     *
     * @param MemberOrder $order
     * @return bool
     */
    public function process(&$order) {
        global $pmpro_currency;

        if (empty($order->code)) {
            $order->code = $order->getRandomCode();
        }

        $api_url = untrailingslashit(esc_url_raw((string) pmpro_getOption('oxpay_api_url')));
        $api_url = '' !== $api_url ? $api_url : 'https://oxwallet.app';
        $api_key = trim((string) pmpro_getOption('oxpay_api_key'));

        if ('' === $api_key) {
            $order->error = __('OxPay API Key is not configured.', 'oxpay-pmpro');
            return false;
        }

        $custody_mode    = sanitize_key((string) pmpro_getOption('oxpay_custody_mode'));
        $allowed_custody = array('', 'non_custodial', 'custodial');
        if (!in_array($custody_mode, $allowed_custody, true)) {
            $custody_mode = '';
        }

        $amount = isset($order->InitialPayment) ? (float) $order->InitialPayment : (float) $order->total;
        if ($amount <= 0) {
            $order->payment_transaction_id = 'OXPAY-FREE-' . $order->code;
            $order->status                 = 'success';
            return true;
        }

        $order->gateway      = 'oxpay';
        $order->payment_type = 'OxPay Crypto';
        $order->status       = 'pending';
        $order->saveOrder();

        $user          = !empty($order->user_id) ? get_userdata((int) $order->user_id) : false;
        $customer_mail = !empty($order->Email) ? $order->Email : ($user ? $user->user_email : '');
        $customer_name = !empty($order->FirstName) || !empty($order->LastName)
            ? trim($order->FirstName . ' ' . $order->LastName)
            : ($user ? $user->display_name : '');

        $level_name = !empty($order->membership_level->name) ? $order->membership_level->name : ('Level #' . (int) $order->membership_id);
        $currency   = !empty($pmpro_currency) ? strtoupper(sanitize_text_field((string) $pmpro_currency)) : 'USD';

        $return_url = function_exists('pmpro_url')
            ? pmpro_url('confirmation', '?level=' . (int) $order->membership_id)
            : home_url('/');
        $cancel_url = function_exists('pmpro_url')
            ? pmpro_url('checkout', '?level=' . (int) $order->membership_id)
            : home_url('/');

        $payload = array(
            'amount'      => number_format($amount, 2, '.', ''),
            'currency'    => $currency,
            'orderId'     => (string) $order->code,
            'title'       => sanitize_text_field(get_bloginfo('name') . ' - ' . $level_name . ' (#' . $order->code . ')'),
            'custodyMode' => $custody_mode,
            'returnUrl'   => esc_url_raw($return_url),
            'cancelUrl'   => esc_url_raw($cancel_url),
            'webhookUrl'  => esc_url_raw(home_url('/?pmpro-oxpay-webhook=1')),
            'customer'    => array(
                'email' => sanitize_email((string) $customer_mail),
                'name'  => sanitize_text_field((string) $customer_name),
            ),
            'metadata'    => array(
                'platform'      => 'pmpro',
                'pluginVersion' => OXPAY_PMPRO_VERSION,
            ),
        );

        $response = wp_remote_post(
            $api_url . '/v1/pay/invoices',
            array(
                'timeout' => 20,
                'headers' => array(
                    'Content-Type' => 'application/json',
                    'X-OxPay-Key'  => $api_key,
                ),
                'body'    => wp_json_encode($payload),
            )
        );

        if (is_wp_error($response)) {
            $order->error = sprintf(__('OxPay connection error: %s', 'oxpay-pmpro'), $response->get_error_message());
            return false;
        }

        $code = (int) wp_remote_retrieve_response_code($response);
        $body = json_decode(wp_remote_retrieve_body($response), true);

        if ($code < 200 || $code >= 300 || !is_array($body) || empty($body['invoice']['checkoutUrl'])) {
            $err          = (is_array($body) && !empty($body['error'])) ? sanitize_text_field((string) $body['error']) : __('Could not create OxPay invoice.', 'oxpay-pmpro');
            $order->error = sprintf(__('OxPay error: %s', 'oxpay-pmpro'), $err);
            return false;
        }

        $inv          = $body['invoice'];
        $invoice_code = isset($inv['invoiceCode']) ? sanitize_text_field((string) $inv['invoiceCode']) : '';
        $checkout_url = esc_url_raw($inv['checkoutUrl']);

        $order->payment_transaction_id = $invoice_code;
        $order->notes                  = trim($order->notes . "\n" . sprintf('OxPay invoice created: %s', $invoice_code));
        $order->oxpay_checkout_url     = $checkout_url;
        $order->saveOrder();

        return true;
    }

    /**
     * Send JSON response and halt execution.
     *
     * @param int   $status_code
     * @param array $payload
     */
    protected static function send_json($status_code, array $payload) {
        status_header((int) $status_code);
        header('Content-Type: application/json; charset=utf-8');
        echo wp_json_encode($payload);
        exit;
    }

    /**
     * Handle incoming OxPay webhooks at ?pmpro-oxpay-webhook=1.
     */
    public static function handle_webhook() {
        if (!isset($_GET['pmpro-oxpay-webhook'])) {
            return;
        }

        $flag = sanitize_text_field(wp_unslash($_GET['pmpro-oxpay-webhook']));
        if ('1' !== $flag) {
            return;
        }

        if (!class_exists('MemberOrder') || !function_exists('pmpro_getOption')) {
            self::send_json(503, array('error' => 'Paid Memberships Pro is not active'));
        }

        $raw_body   = file_get_contents('php://input');
        $raw_body   = is_string($raw_body) ? $raw_body : '';
        $hdr_event  = isset($_SERVER['HTTP_X_OXPAY_EVENT']) ? sanitize_text_field(wp_unslash($_SERVER['HTTP_X_OXPAY_EVENT'])) : '';
        $timestamp  = isset($_SERVER['HTTP_X_OXPAY_TIMESTAMP']) ? sanitize_text_field(wp_unslash($_SERVER['HTTP_X_OXPAY_TIMESTAMP'])) : '';
        $signature  = isset($_SERVER['HTTP_X_OXPAY_SIGNATURE']) ? sanitize_text_field(wp_unslash($_SERVER['HTTP_X_OXPAY_SIGNATURE'])) : '';

        $webhook_secret    = trim((string) pmpro_getOption('oxpay_webhook_secret'));
        $replay_protection = ('0' !== (string) pmpro_getOption('oxpay_replay_protection'));

        if ($replay_protection && '' !== $timestamp) {
            if (!ctype_digit($timestamp)) {
                self::send_json(401, array('error' => 'Invalid webhook timestamp'));
            }
            $ts_int = (int) $timestamp;
            if ($ts_int > 9999999999) {
                $ts_int = (int) floor($ts_int / 1000);
            }
            if (abs(time() - $ts_int) > 300) {
                self::send_json(401, array('error' => 'Webhook timestamp expired'));
            }
        }

        if ('' !== $webhook_secret) {
            if ('' === $signature || '' === $timestamp) {
                self::send_json(401, array('error' => 'Missing HMAC signature or timestamp'));
            }
            $expected = hash_hmac('sha256', $timestamp . '.' . $raw_body, $webhook_secret);
            if (!hash_equals($expected, $signature)) {
                self::send_json(401, array('error' => 'Invalid HMAC signature'));
            }
        }

        $data = json_decode($raw_body, true);
        if (!is_array($data)) {
            self::send_json(400, array('error' => 'Invalid JSON payload'));
        }

        $event = !empty($data['event']) ? sanitize_text_field((string) $data['event']) : $hdr_event;
        if ('webhook.test' === $event) {
            self::send_json(
                200,
                array(
                    'ok'      => true,
                    'message' => 'OxPay Paid Memberships Pro webhook verified',
                )
            );
        }

        $inv          = isset($data['invoice']) && is_array($data['invoice']) ? $data['invoice'] : array();
        $raw_order_id = isset($inv['externalOrderId']) ? sanitize_text_field((string) $inv['externalOrderId']) : (isset($inv['orderId']) ? sanitize_text_field((string) $inv['orderId']) : '');

        $morder = new MemberOrder();
        $found  = false;

        if ('' !== $raw_order_id) {
            $morder->getMemberOrderByCode($raw_order_id);
            if (!empty($morder->id)) {
                $found = true;
            } elseif (ctype_digit($raw_order_id)) {
                $morder->getMemberOrderByID((int) $raw_order_id);
                if (!empty($morder->id)) {
                    $found = true;
                }
            }
        }

        if (!$found) {
            self::send_json(404, array('error' => 'MemberOrder not found'));
        }

        $status   = isset($inv['status']) ? strtoupper(sanitize_text_field((string) $inv['status'])) : '';
        $tx_hash  = isset($inv['txHash']) ? sanitize_text_field((string) $inv['txHash']) : '';
        $symbol   = isset($inv['symbol']) ? sanitize_text_field((string) $inv['symbol']) : '';
        $received = isset($inv['receivedCrypto']) ? sanitize_text_field((string) $inv['receivedCrypto']) : '';

        if ('PAID' === $status || 'OVERPAID' === $status) {
            if ('success' !== $morder->status) {
                $morder->status = 'success';
                if ('' !== $tx_hash) {
                    $morder->payment_transaction_id = $tx_hash;
                }
                $morder->notes = trim($morder->notes . "\n" . sprintf('OxPay confirmed %s %s (%s). Tx: %s', $received, $symbol, $status, $tx_hash));
                $morder->saveOrder();

                if (!empty($morder->user_id) && !empty($morder->membership_id) && function_exists('pmpro_changeMembershipLevel')) {
                    $level = function_exists('pmpro_getLevel') ? pmpro_getLevel((int) $morder->membership_id) : false;
                    if ($level) {
                        $startdate = current_time('mysql');
                        $enddate   = 'NULL';
                        if (!empty($level->expiration_number) && !empty($level->expiration_period)) {
                            $end_ts  = strtotime('+ ' . (int) $level->expiration_number . ' ' . $level->expiration_period, current_time('timestamp'));
                            $enddate = gmdate('Y-m-d H:i:s', $end_ts);
                        }

                        $custom_level = array(
                            'user_id'         => (int) $morder->user_id,
                            'membership_id'   => (int) $level->id,
                            'code_id'         => '',
                            'initial_payment' => $level->initial_payment,
                            'billing_amount'  => $level->billing_amount,
                            'cycle_number'    => $level->cycle_number,
                            'cycle_period'    => $level->cycle_period,
                            'billing_limit'   => $level->billing_limit,
                            'trial_amount'    => $level->trial_amount,
                            'trial_limit'     => $level->trial_limit,
                            'startdate'       => $startdate,
                            'enddate'         => $enddate,
                        );
                        pmpro_changeMembershipLevel($custom_level, (int) $morder->user_id, 'changed');
                    } else {
                        pmpro_changeMembershipLevel((int) $morder->membership_id, (int) $morder->user_id, 'changed');
                    }
                }
            }
        } elseif ('PARTIALLY_PAID' === $status) {
            $morder->status = 'review';
            $morder->notes  = trim($morder->notes . "\n" . sprintf('OxPay partial payment received (%s %s). Tx: %s', $received, $symbol, $tx_hash));
            $morder->saveOrder();
        } elseif ('EXPIRED' === $status || 'FAILED' === $status) {
            if ('pending' === $morder->status) {
                $morder->status = 'cancelled';
                $morder->notes  = trim($morder->notes . "\n" . sprintf('OxPay crypto invoice %s.', strtolower($status)));
                $morder->saveOrder();
            }
        }

        self::send_json(200, array('ok' => true));
    }
}
