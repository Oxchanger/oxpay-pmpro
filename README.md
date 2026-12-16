# OxPay Crypto Payment Gateway for Paid Memberships Pro

[![Live Gateway](https://img.shields.io/badge/Live-oxwallet.app%2Foxpay-7c3aed)](https://oxwallet.app/oxpay)
[![Telegram Mini App](https://img.shields.io/badge/Telegram-@OxWalletAppBot-229ED9)](https://t.me/OxWalletAppBot/wallet)
[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg)](LICENSE)

Accept **USDT (TRC-20, TON, BEP-20, Polygon, Arbitrum, Base, ERC-20), USDC, TON, SOL, BTC & more** for **Paid Memberships Pro** via [OxPay by OxWallet / OxLabs](https://oxwallet.app/oxpay).

## Features

- **Native `PMProGateway` Extension:** Integrates directly into Paid Memberships Pro -> Settings -> Payment Gateway & SSL.
- **Automated Membership Activation:** Verifies HMAC-SHA256 webhooks on `?pmpro-oxpay-webhook=1`, updates `MemberOrder` idempotently, stores the `txHash`, and calls `pmpro_changeMembershipLevel()`.
- **Non-Custodial or Custodial Mode:** Receive funds directly to your own self-custodied wallet or via OxPay Merchant Vault.
- **Replay Protection:** Validates `X-OxPay-Timestamp` within a 5-minute window by default.

## Installation

1. Copy `oxpay-pmpro` to `wp-content/plugins/` (or upload `oxpay-pmpro.zip`) and activate.
2. Navigate to **Memberships -> Settings -> Payment Gateway & SSL** and choose **OxPay Crypto Gateway (OxWallet)**.
3. Enter your **API Key (`X-OxPay-Key`)** and **Webhook Secret** from [OxWallet Merchant Hub](https://oxwallet.app/oxpay).
4. Set your OxPay Webhook URL to `https://your-site.com/?pmpro-oxpay-webhook=1` and test it.

## Links

- **OxPay Merchant Hub:** https://oxwallet.app/oxpay
- **Telegram Mini App:** https://t.me/OxWalletAppBot/wallet
- **GitHub Repository:** https://github.com/Oxchanger/oxpay-pmpro

<!-- oxpay-seo-links-v1 -->
## Merchant Resources & Comparisons

- **Founding 50 Offer (0% up to $10K, then 0.5% flat):** [OxPay Merchant Hub](https://oxwallet.app/oxpay?utm_source=github&utm_campaign=plugin_pmpro)
- **Migrating from Custodial Gateways:** [OxPay vs Cryptomus & NOWPayments (No-KYC Comparison)](https://oxwallet.app/cryptomus-alternative?utm_source=github&utm_campaign=plugin_pmpro)
- **No-Code Invoices & Telegram Billing:** [Hosted Crypto Payment Links (`/paylink`)](https://oxwallet.app/crypto-payment-links?utm_source=github&utm_campaign=plugin_pmpro)
- **Instant Multi-Chain Swaps (USDT, BTC, XMR, TON, SOL):** [No-KYC Crypto Swap](https://oxwallet.app/no-kyc-crypto-swap?utm_source=github&utm_campaign=plugin_pmpro)
- **All 25 Official MIT Plugins:** [Oxchanger/oxpay-plugins](https://github.com/Oxchanger/oxpay-plugins)

## License

MIT License — see [LICENSE](LICENSE).
