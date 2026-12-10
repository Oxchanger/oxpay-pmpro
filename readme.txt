=== OxPay Crypto Payment Gateway for Paid Memberships Pro ===
Contributors: oxchanger
Tags: paid memberships pro, pmpro, crypto payments, usdt, memberships
Requires at least: 5.8
Tested up to: 6.7
Requires PHP: 7.4
Stable tag: 1.0.0
License: MIT
License URI: https://opensource.org/licenses/MIT

Accept USDT (TRC-20, TON, BEP-20, Polygon, Arbitrum, Base, ERC-20), USDC, TON, SOL & BTC for Paid Memberships Pro via OxPay with 0.5% flat fee.

== Description ==

**OxPay** (by [OxWallet / OxLabs](https://oxwallet.app/oxpay)) integrates global cryptocurrency checkout directly into **Paid Memberships Pro** with **zero KYC**, **0.5% flat fee**, and **your choice of Non-Custodial Direct Wallet or Custodial Merchant Vault mode**.

= Supported Cryptocurrencies & Networks =

* **USDT:** TRON (TRC-20), TON, BNB Smart Chain (BEP-20), Polygon, Arbitrum, Base, Ethereum (ERC-20)
* **USDC:** Base, Arbitrum, Polygon, Solana, Ethereum
* **Native Coins:** Bitcoin (BTC), Toncoin (TON), Solana (SOL), TRON (TRX), Ethereum (ETH), BNB

= Key Features =

* **Native PMPro Gateway Class:** Extends `PMProGateway` and integrates cleanly into PMPro Payment Settings.
* **Automatic Membership Activation:** HMAC-SHA256 verified webhooks (`?pmpro-oxpay-webhook=1`) mark `MemberOrder` as `success`, store the on-chain `txHash`, and activate the member's level automatically via `pmpro_changeMembershipLevel()`.
* **Partial & Expired Handling:** Marks `PARTIALLY_PAID` orders for review and cancels still-pending orders on `EXPIRED` or `FAILED`.
* **Zero KYC Onboarding:** Generate Live (`oxp_live_...`) or Sandbox (`oxp_test_...`) API keys inside [OxWallet Merchant Hub](https://oxwallet.app/oxpay) or Telegram (`https://t.me/OxWalletAppBot/wallet`).

== Installation ==

1. Upload `oxpay-pmpro.zip` via **Plugins -> Add New -> Upload Plugin** and activate it.
2. Go to **Memberships -> Settings -> Payment Gateway & SSL** and select **OxPay Crypto Gateway (OxWallet)**.
3. Paste your **API Key (`X-OxPay-Key`)** and **Webhook Secret** from [OxWallet Merchant Hub](https://oxwallet.app/oxpay).
4. Set your OxPay Webhook URL in OxWallet to `https://YOUR-SITE.com/?pmpro-oxpay-webhook=1` and click **Test Webhook**.

== Frequently Asked Questions ==

= When does a user receive access to their membership level? =
As soon as OxPay confirms the on-chain transaction, the HMAC-SHA256 signed webhook activates the membership level immediately via `pmpro_changeMembershipLevel()`.

= Does this require KYC? =
No. You can create a store and start accepting crypto payments right away.

== Screenshots ==

1. OxPay Crypto Gateway settings inside Paid Memberships Pro Payment Settings.
2. Membership checkout redirecting to OxPay multi-chain crypto checkout.
3. MemberOrder record updated with confirmed on-chain transaction hash.

== Changelog ==

= 1.0.0 =
* Initial release extending `PMProGateway` with hosted OxPay checkout, automatic membership activation, and HMAC-SHA256 verified webhooks.
