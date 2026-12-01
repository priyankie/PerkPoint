# Assumptions and decisions

1. **Direct online checkout is the proof of purchase.** The customer buys on the factory website, so the order and server-confirmed payment status prove the purchase. No QR code or printed package code is needed in this chosen flow.
2. **Payment is simulated for the college demonstration.** A real payment provider requires merchant credentials and verified webhooks. The demo's success/failure controls let an evaluator test both outcomes without real money.
3. **Reward rule:** 10 points per ₹100 of successful order value, using `FLOOR` to award whole points. This is an assumed business rule because the brief does not specify a rate.
4. **Points are awarded only after successful payment.** Pending/failed/cancelled orders do not earn points.
5. **Refund means full-order refund.** A paid order can be cancelled/refunded once. Its points are reversed and inventory is restored. Partial refunds are not included.
6. **Points cannot be redeemed in this version.** This avoids negative wallet edge cases when an already-spent reward is refunded. Redemption can be added with a separate points reservation/ledger workflow.
7. **The customer can cancel a paid order in this demo.** The factory admin can also refund a paid order. Real businesses may restrict cancellation after dispatch.
8. **Factory owner is represented by one seeded admin account** for a simple live demo. A production app should provide secure admin invitation and role management.
9. **Sample products and stock are fictional.** They exist only to make the demo immediately testable.
10. **Shipping, taxes, discounts, returns logistics, OTP and notifications are out of scope.** The points calculation uses the order subtotal stored at checkout.
11. **Stock is reserved by decrementing at order creation.** Failed payment restores stock. A successful order keeps stock reduced; a refund restores it.
12. **Fraud controls:** server-side user identity, server-calculated totals, prepared SQL, stock row locks, transaction boundaries, unique payment reference, unique order/type points ledger entry, and order-state validation. This prevents the same order from earning/reversing points twice in the normal application flow. It is not a claim of complete protection against compromised admin accounts or production payment fraud.
