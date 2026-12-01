# AI usage log 

1. **Initial design prompt:** “Design a beginner-friendly PHP/MySQL loyalty rewards website for direct online purchases, with automatic points after payment and a factory admin dashboard.” Decision: use Core PHP + PDO + MySQL to keep setup simple on XAMPP.
2. **Business-rule prompt:** “How should refunds affect earned points?” Decision: full refund reverses the original earned points and restores inventory in one database transaction.
3. **Alternative review:** “Could we remove QR codes?” Decision: yes for direct ecommerce purchases; the authenticated paid order becomes the purchase proof. This assumption is documented.
4. **Checkout review:** “Check whether points can be earned when payment fails.” Correction made: the failure branch marks the order cancelled, restores stock and never creates an earned points transaction.
5. **Idempotency review:** “Can a customer submit checkout/refund twice and receive duplicate points?” Correction made: order status validation plus a unique `(order_id,type)` ledger key prevents duplicate earned/reversed rows.
6. **Security review:** “Find unsafe SQL and password handling.” Design uses PDO prepared statements and PHP password hashing/verification; state-changing forms include CSRF tokens.
7. **UI review:** “Make the shop and dashboard more attractive and responsive.” Added product cards, gradient hero, responsive layout, subtle hover/entry animations and mobile navigation wrapping.
8. **Testing review:** “Create test cases for successful payment, failed payment, cancellation and repeated refund.” Added the manual test plan in `tests/MANUAL_TEST_PLAN.md`.

## Two AI limitations/errors --

- **error 1 — treating a browser success message as proof of payment:** a real deployment cannot trust a client-side button or redirect. This project explicitly labels payment as simulated. For a live provider, replace it with server-verified signed webhooks and idempotency handling.
- **error 2 — assuming refund is safe without checking order state:** a naive implementation could restore stock and deduct points more than once. This implementation locks the order, checks that it is still `paid`, records a unique reversal and updates the order state within one transaction. Try repeating the refund to verify it is rejected.
