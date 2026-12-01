# Manual test plan

Run these tests after installing the project in XAMPP. The developer should fill the Result column with Pass/Fail and actual observations after running them in their own local environment.

| ID | Test | Steps | Expected result | Result |
|---|---|---|---|---|
| T01 | Installer | Run `install.php` with MySQL running | Database, tables, sample products and admin are created | Not run in recipient environment |
| T02 | Customer registration | Register with valid name/email/password | Account created and logged in | Not run in recipient environment |
| T03 | Duplicate email | Register the same email again | Friendly error; no duplicate account | Not run in recipient environment |
| T04 | Successful payment | Add ₹1,299 item(s), checkout success | Order paid; 129 points credited (assuming ₹1,299 total) | Not run in recipient environment |
| T05 | Failed payment | Checkout and choose failed payment | Order cancelled; zero points; stock restored | Not run in recipient environment |
| T06 | Refund | Refund a paid order | Status refunded; earned points deducted; stock restored | Not run in recipient environment |
| T07 | Duplicate refund | Submit refund for the same order again | Rejected because order is no longer paid; no second stock restore or deduction | Not run in recipient environment |
| T08 | Customer isolation | Log in as another customer and try to cancel someone else's order ID | Access denied / order not found | Not run in recipient environment |
| T09 | Admin access | Open `admin.php` as a customer | Access denied | Not run in recipient environment |
| T10 | Product creation | Add a valid product in admin | Product appears in inventory and storefront | Not run in recipient environment |
| T11 | Stock limit | Attempt to buy more than available stock | Checkout blocked; no paid order or points | Not run in recipient environment |
| T12 | CSRF check | Submit a state-changing form without a valid token | Request rejected | Not run in recipient environment |

## Calculation check
Points = `FLOOR(order total / 100 * 10)`. Examples: ₹99 → 9 points; ₹100 → 10 points; ₹1,299 → 129 points.
