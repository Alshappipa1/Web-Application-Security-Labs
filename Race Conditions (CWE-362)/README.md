# Race Condition Mitigation (CWE-362)
![Race Conditions Banner](./Race%20Conditions.png)

## Overview

This project demonstrates a race condition in a simulated banking application using PHP and SQLite. The objective is to prevent multiple balance deductions when a single-use coupon is processed concurrently.

## Start

1. Download and extract the project into a folder.
2. Open a terminal in the project folder.
3. Start the PHP server:

```bash
PHP_CLI_SERVER_WORKERS=4 php -S 127.0.0.1:8000
```

4. Open `http://127.0.0.1:8000/secure_index.php` in a browser.
5. Use the following application parameters:

   - Coupon: `adel10`
   - Initial balance: $100
   - Deduction amount: $10

## Experimental Results Before Mitigation

The original vulnerable implementation was evaluated using 20 concurrent requests in a controlled local environment.

```text
==================================
   RACE CONDITION DEDUCTION TEST
==================================
===== TEST 1 =====
Requests sent:    20
Deductions made:  5
Final balance:    $50
Coupon used:      1

********************************
  RACE CONDITION DETECTED!
  Expected balance: $90
  Actual balance:   $50
  Extra deductions: 4
********************************
```

The application deducted $50 instead of $10, resulting in an unauthorized additional deduction of $40.

## Mitigation

The race condition is addressed using:

- `BEGIN IMMEDIATE`: Prevents concurrent SQLite write transactions.
- `WHERE used = 0`: Ensures the coupon is redeemed only once.
- `rowCount()`: Verifies successful coupon redemption before deducting the balance.
- `COMMIT`: Saves both operations atomically.
- `ROLLBACK`: Reverses incomplete transactions.

Coupon redemption and balance deduction are performed within a single atomic database transaction.

## Results Comparison

| Metric | Vulnerable (observed) | Secure (expected) |
|---|---:|---:|
| Concurrent requests | 20 | 20 |
| Deductions | 5 | 1 |
| Final balance | $50 | $90 |
| Extra deductions | 4 | 0 |
| Financial discrepancy | $40 | $0 |

## Technologies

PHP, SQLite, PDO, HTML, CSS, and Linux.

## Repository Scope

Only the mitigated implementation and experimental results are published. Vulnerable source code and exploitation scripts are intentionally excluded.
