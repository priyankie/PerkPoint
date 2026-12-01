# Architecture

## Stack choice
- **Core PHP 8 + PDO:** simple to run on XAMPP, no framework installation required, suitable for demonstrating server-side logic.
- **MySQL / InnoDB:** relational storage, foreign keys, transactions and row-level locking for stock/order operations.
- **HTML + CSS + JavaScript:** responsive storefront, dashboard and small interaction animations.

## Main flow
```mermaid
flowchart TD
 A[Customer registers / logs in] --> B[Browse products]
 B --> C[Cart]
 C --> D[Checkout]
 D --> E{Demo payment result}
 E -->|Success| F[Mark order paid]
 F --> G[Calculate points on server]
 G --> H[Write points ledger + update wallet]
 H --> I[Customer sees updated balance]
 E -->|Failure| J[Mark order cancelled]
 J --> K[Restore stock; award no points]
 I --> L{Refund later?}
 L -->|Yes| M[Lock and validate paid order]
 M --> N[Reverse points once + restore stock]
 N --> O[Mark order refunded]
```

## Data model
- `users`: customer/admin identity, hashed password, current points balance.
- `products`: product catalogue, price and available stock.
- `orders`: customer, total, status, payment reference and points awarded.
- `order_items`: immutable purchase snapshot of product name, quantity and unit price.
- `points_transactions`: append-only earn/reversal/adjustment ledger. `UNIQUE(order_id,type)` prevents a second earn or reversal row for the same order.

Relationships: one user has many orders; one order has many order_items; one user has many points_transactions; an order can have an earned and a reversed points transaction.

## Important business logic
1. Browser never submits the payable total or points amount as trusted values. PHP reloads prices from MySQL and calculates both.
2. Checkout begins an InnoDB transaction, locks product stock rows, validates stock, creates order/items and decrements inventory.
3. On success, the order is marked paid, a unique demo payment reference is stored, points are calculated on the server, and the wallet plus ledger are updated before commit.
4. On failure, order is marked cancelled and stock is restored before commit; no points are issued.
5. Refund locks the order row and permits only `paid` status. It restores stock, writes one negative ledger row, reduces the wallet and marks the order refunded in one transaction.

## Fraud and code reuse
There is no reusable coupon or QR token in the selected direct-purchase model. The customer's authenticated account and unique order/payment record establish the purchase. The database ledger constraint and order status checks prevent repeated point credit or reversal for the same order. A live gateway must use signed, server-verified webhooks and idempotency keys; the demo's payment buttons are not a live payment security mechanism.
