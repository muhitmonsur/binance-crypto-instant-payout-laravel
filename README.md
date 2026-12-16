[![Latest Stable Version](https://poser.pugx.org/payerurl/binance-and-crypto-checkout/v/stable)](https://packagist.org/packages/payerurl/binance-and-crypto-checkout)
[![Total Downloads](https://poser.pugx.org/payerurl/binance-and-crypto-checkout/downloads)](https://packagist.org/packages/payerurl/binance-and-crypto-checkout)
[![License](https://poser.pugx.org/payerurl/binance-and-crypto-checkout/license)](https://packagist.org/packages/payerurl/binance-and-crypto-checkout)
# 🪙 Crypto gateway || Binance API (no merchant account needed) || all instant payout
Laravel SDK to connecting payerurl API . 

> By using this API Receive customer payments directly and instantly in your crypto wallet. Accept BTC, ETH, USDT, and USDC from customers across all major networks.
> Accept payment using your binance regular account QR code payment (C2C).

**Powered by [PayerURL](https://payerurl.com)** — the direct-to-wallet crypto payment processor for Laravel developers.

🔴 **[LIVE DEMO](https://laravel.payerurl.com/)** | 🔑 **[Get API Key](https://dash.payerurl.com)** | 💬 **[Telegram Support](https://t.me/Payerurl)**

---
## Overview

This payment gateway sends customers to a secure PayerURL checkout page. Once they pay, your app is told through an instant webhook so you can confirm the order. Store owners can view complete transaction records in their PayerURL dashboard. PayerURL is safe, secure, and uses real-time exchange rates.

Depending on your PayerURL settings, your checkout offers:

- Popular Cryptos: Accepts Bitcoin, Ethereum, USDT, and USDC.
- Major Networks: Works on TRON (TRC20), Ethereum (ERC20), Binance Smart Chain (BEP20), and Bitcoin networks.
- Binance QR Code: Customers can pay by scanning a QR code with a personal Binance account—no merchant account needed.
- Global Currencies: Supports 169+ local currencies with automatic, live conversion to crypto.
- Card Payments: Options to buy crypto and pay instantly using credit cards, debit cards, Google Pay, or Apple Pay.
- New Address Per Order: Creates a unique receiving address for every order using XPUB to keep payments private and secure.

---

## ✅ Why Developers Choose This Package

| Feature | Detail |
|---|---|
| 🏦 **No merchant account needed** | Payments go directly to your crypto wallet |
| 🌍 **169+ fiat currencies** | USD, EUR, GBP, CAD and more — converted at live rates |
| ⚡ **10-minute integration** | Simple composer install, clear docs, copy-paste code |
| 🔒 **No KYC for basic accounts** | Start accepting payments without identity verification |
| 📱 **Binance QR Code payments** | Customers scan and pay with their personal Binance app |
| 💸 **Zero hidden fees** | No network surcharges or platform fees on the package |
| 🛠️ **Laravel 7 to 13** | Works with Laravel 7, 8, 9, 10, 11, 12 and 13 |

---

## 📦 Installation

```bash
composer require payerurl/binance-and-crypto-checkout
```

---

## ⚙️ Publish Configuration

```bash
php artisan vendor:publish \
  --provider="Payerurl\Providers\AppServiceProvider" \
  --tag=config
```

---

## 🔑 Get Your API Key (Free)

1. Sign up at **[dash.payerurl.com](https://dash.payerurl.com)**
2. Go to **Dashboard → Get API Credentials**
3. Copy your **Public Key** and **Secret Key**

> 👉 Registration is free and takes under 2 minutes. No credit card required.

---

## 🔑 Environment Configuration

Add your API credentials to `.env`:

```env
PAYERURL_PUBLIC_KEY="your_public_key"
PAYERURL_SECRET_KEY="your_secret_key"
```

Get your API keys from: https://dash.payerurl.com/profile/get-api-credentials

---

## 🚀 Quick Start (Controller Integration)

```php
use Payerurl\Payerurl;

public function pay()
{
    $invoiceId = 'LRB-' . time();
    $amount    = 1000; // $1000.00 (main currency unit, not cents)
    $currency  = 'usd';

    // Order items. Pass an empty array [] if you don't want to send items.
    $orderItems = [
        [
            'name' => str_replace(' ', '_', 'Order item name'), // Replace spaces with '_' , no space allowed
            'qty' => 1,
            'price' => '123',
        ]
    ];

    $data = [
        'first_name'   => 'Alice',
        'last_name'    => 'Smith',
        'email'        => 'alice@example.com',
        'redirect_url' => route('payment.success'),
        'cancel_url'   => route('cart'),
    ];

    $response = Payerurl::payment($invoiceId, $amount, $currency, $data, $orderItems);

    if ($response['status']) {
        return redirect()->away($response['redirectUrl']);
    }

    return back()->with('error', $response['message']);
}
```

Send the customer to `$response['redirectUrl']` — they pay with crypto, you receive it instantly in your wallet.

---

## 🌐 Supported Cryptocurrencies & Networks

| Currency | Network / Method |
|---|---|
| **Bitcoin (BTC)** | Bitcoin |
| **Ethereum (ETH)** | ERC20 |
| **USDT** | TRC20 (TRON), ERC20 (Ethereum), BEP20 (BSC) |
| **USDC** | ERC20 (Ethereum), BEP20 (BSC) |
| **TON** | The Open Network |
| **Binance Pay** | Binance QR Code (scan to pay with a personal Binance account) |
| **XPUB addresses** | HD wallet, a new receiving address for every order |

Which of these your customers see depends on the wallets you set up in your [PayerURL dashboard](https://dash.payerurl.com).

---

## 💳 Payment Integration

### 📌 Function Signature

```php
Payerurl::payment($invoiceId, $amount, $currency, $data, $orderItems)
```

Pass all five arguments in this order.

### ✅ Parameters

| Parameter | Type | Required | Description |
|---|---|---|---|
| `$invoiceId` | string | Yes | Unique order ID |
| `$amount` | int or float | Yes | Order total in the main currency unit, for example `1000` = $1000.00 and `19.99` = $19.99. Not cents. |
| `$currency` | string | Yes | Lowercase currency code, for example `usd` |
| `$data` | array | Yes | Customer and URL information (see below) |
| `$orderItems` | array | Yes | List of items, each with `name` (no spaces, use `_`), `qty` and `price`. Pass `[]` if you have none. |

### 📦 `$data` Array Structure

```php
$data = [
    'first_name'   => 'John',
    'last_name'    => 'Doe',
    'email'        => 'john@example.com',
    'redirect_url' => 'https://yourdomain.com/payment-success',
    'cancel_url'   => 'https://yourdomain.com/checkout',
];
```

> The package registers a webhook route automatically (`POST /payerurl/notify`, route name `payerurl.notify`). You do not need to pass `notify_url` in `$data`.

---

## 📲 How the Binance QR Payment Works

1. Your Laravel app calls the API and gets a **payment URL**
2. Customer is redirected to a secure hosted checkout page
3. Customer **scans the QR code** with their Binance app
4. Payment is confirmed and funds land **directly in your wallet**
5. The package's webhook route (`POST /payerurl/notify`) receives the payment result and fires an event your app listens to

No bank accounts. No intermediaries. No waiting.

---

## 🔔 Webhook (Payment Notify)

After payment, Payerurl POSTs to the package endpoint automatically:

- **URL:** `POST {APP_URL}/payerurl/notify`
- **Route name:** `payerurl.notify`

Verification (public key, signature, order fields) is handled by the package. Every callback is rejected until both `PAYERURL_PUBLIC_KEY` and `PAYERURL_SECRET_KEY` are set. On successful payment (`status_code` 200), it fires `Payerurl\Events\PaymentNotifySuccess`. On a cancelled payment (`status_code` 20000), it fires `Payerurl\Events\PaymentNotifyCancelled`.

> **Important:** in your listener, only update orders that were placed with Payerurl, and check that the received amount matches the order total. Never change an order that was paid with another payment method.

Listen in `app/Providers/EventServiceProvider.php`:

```php
use Payerurl\Events\PaymentNotifySuccess;

protected $listen = [
    PaymentNotifySuccess::class => [
        \App\Listeners\UpdateOrderOnPayerurlPayment::class,
    ],
];
```

Example listener:

```php
public function handle(PaymentNotifySuccess $event): void
{
    $orderId = $event->payload['order_id'];

    $order = Order::find($orderId);
    if (!$order || $order->payment_method !== 'payerurl' || $order->is_paid) {
        return; // not a Payerurl order, or already handled
    }

    // Check $event->payload['confirm_rcv_amnt'] against the order total,
    // then update your order status here
}
```

> The webhook route has no middleware by default, so CSRF checks don't apply. If you add the `web` group through `payerurl.route.middleware` in `config/payerurl.php`, exclude `payerurl/notify` from CSRF:
> - Laravel 11 and newer: in `bootstrap/app.php`, call `$middleware->validateCsrfTokens(except: ['payerurl/notify']);`
> - Laravel 10 and older: add `'payerurl/notify'` to the `$except` array in `app/Http/Middleware/VerifyCsrfToken.php`

Optional logging: set `PAYERURL_LOG_NOTIFICATIONS=true` in `.env`.

---

## 📊 Full Payment Flow Diagram

```
Your Laravel App → PayerURL API → Checkout Page → Customer Pays (Binance/Crypto)
                                                            ↓
Your Wallet ← Funds (instant) ← Payment Verified ← Blockchain
                                                            ↓
Your app (POST /payerurl/notify) ← Webhook (order status update)
```

---

## 🔄 API Response

### ✅ Successful Payment Request

```php
[
    'status'      => true,
    'redirectUrl' => 'https://dash.payerurl.com/payment/WP112XXXXX'
]
```

### ❌ Error Response

```php
[
    'status'  => false,
    'message' => 'Something went wrong'
]
```

---

## 🛒 Description

This SDK, powered by [PayerURL](https://payerurl.com), is a **non-custodial** crypto payment gateway that connects your Laravel app directly to your wallets. Payments arrive in your wallet instantly, with no middlemen.

With **XPUB (Extended Public Key)** support, PayerURL can rotate through unlimited receiving addresses. This suits high-volume stores, crypto exchanges, and enterprise merchants.

### ⚙️ How It Works

1. Your app calls `Payerurl::payment()` and redirects the customer to the returned checkout URL.
2. Your fiat price (USD, EUR, GBP, JPY, CAD, AUD and 160+ more) is converted at the **live exchange rate**.
3. The customer picks a cryptocurrency and pays on-chain or with Binance Pay.
4. Once the payment is confirmed, funds are credited **instantly to your wallet**.
5. PayerURL calls the package's webhook, which fires `PaymentNotifySuccess`. Your listener marks the order as paid.

---

### ✨ Key Features

| Feature | Detail |
|---|---|
| 🔑 **XPUB integration** | A unique address is generated for every order, for mass-volume transactions |
| 🔗 **Many crypto networks** | BTC, ETH, USDT (TRC20/ERC20/BEP20), USDC (ERC20/BEP20), TON and Binance Pay |
| 💱 **169+ fiat currencies** | USD, EUR, GBP, JPY, CAD, AUD, INR and more, at real-time rates |
| 🏦 **Non-custodial & trustless** | Funds go straight to your wallet. We never hold your crypto |
| 🆓 **No KYC** | No identity verification on the Basic (free) plan |
| 🚫 **No bank account needed** | Accept crypto with no traditional banking setup |
| 💳 **Buy crypto with card or bank** | Customers can pay with Visa, Mastercard, credit/debit card or bank transfer. It is auto-converted to crypto for you |
| 📈 **Live exchange rate** | Real-time crypto/fiat conversion at checkout |
| 🔔 **Laravel events** | Verified webhooks fire `PaymentNotifySuccess` and `PaymentNotifyCancelled` |
| 📖 **Free & open source** | MIT licensed, no hidden fees on the package itself |

---

## 🖼 Screenshots

![Screenshot 1](https://raw.githubusercontent.com/muhitmonsur/assets/refs/heads/main/screenshot-1.png)
![Screenshot 2](https://raw.githubusercontent.com/muhitmonsur/assets/refs/heads/main/screenshot-2.png)
![Screenshot 4](https://raw.githubusercontent.com/muhitmonsur/assets/refs/heads/main/screenshot-4.png)
![Screenshot 5](https://raw.githubusercontent.com/muhitmonsur/assets/refs/heads/main/screenshot-5.png)
![Screenshot 6](https://raw.githubusercontent.com/muhitmonsur/assets/refs/heads/main/screenshot-6.png)
![Screenshot 7](https://raw.githubusercontent.com/muhitmonsur/assets/refs/heads/main/screenshot-7.png)
![Screenshot 8](https://raw.githubusercontent.com/muhitmonsur/assets/refs/heads/main/screenshot-8.png)

---

## 📬 Support

| Channel | Link |
|---|---|
| 💬 Telegram | [t.me/Payerurl](https://t.me/Payerurl) |
| 🌐 Website | [payerurl.com](https://payerurl.com) |
| 📧 Email | support@payerurl.com |
| 📊 Dashboard | [dash.payerurl.com](https://dash.payerurl.com) |
| 🔴 Live Demo | [laravel.payerurl.com](https://laravel.payerurl.com/) |

---

## 🧾 License

MIT License — free for personal and commercial use.

---

## 🏷️ Keywords

`crypto payment` `bitcoin payment laravel` `binance payment gateway` `usdt payment laravel` `usdc payment laravel` `crypto checkout laravel` `binance qr code laravel`  `binance pay api` `laravel crypto gateway` `best crypto payment gateway` `fiat to crypto payment gateway` `cryptocurrency payment gateway`
