# Server-Side Request Forgery Mitigation (CWE-918)
![Server-Side Request Forgery Banner](./Server-Side%20Request%20Forgery.png)

## Overview

This project demonstrates SSRF analysis and mitigation in a simulated Northstar Warehouse Management application using PHP.

The objective is to allow access to Warehouse A while preventing unauthorized server-side access to restricted internal services.

## Start

Extract the project into a folder and open four terminals.

**Terminal 1 — Northstar Website**

```bash
cd website && php -S 127.0.0.1:8000
```

**Terminal 2 — Warehouse A**

```bash
cd warehouse_A && php -S 127.0.0.1:9001
```

**Terminal 3 — Warehouse B**

```bash
cd warehouse_B && php -S 127.0.0.1:9002
```

**Terminal 4 — Warehouse C**

```bash
cd warehouse_C && php -S 127.0.0.1:9003
```

Open `http://127.0.0.1:8000` in a browser and click **View Warehouse A**.

## Vulnerability Analysis

The original implementation accepted user-controlled URLs without validating the destination. This introduced an SSRF vulnerability that allowed unauthorized server-side access to restricted internal services.

## Experimental Results Before Mitigation

The original implementation returned restricted information from Warehouse B.

**Extracted response:**

```json
{
    "warehouse": "B",
    "access": "Restricted",
    "supplier": "Global Electronics",
    "contract": "DEMO-2026",
    "contract_value": 85000
}
```

The results demonstrate unauthorized disclosure of simulated confidential business information, including supplier details, contract information, and financial data.

## Mitigation

The SSRF vulnerability is addressed using:

- **Server-side allowlisting:** Restricts requests to approved destinations.
- **Predefined warehouse identifiers:** Replaces user-controlled URLs.
- **Input validation:** Rejects unauthorized warehouse identifiers.
- **Disabled HTTP redirects:** Prevents redirection to unapproved destinations.
- **Request timeout and response size limits:** Limits resource consumption.

The application no longer accepts user-controlled destination URLs.

## Results Comparison

| Security test | Before mitigation | After mitigation (expected) |
|---|---|---|
| Warehouse A | Accessible by design | Accessible |
| Warehouse B | Unauthorized access observed | Blocked |
| Warehouse C | Unauthorized access observed | Blocked |
| Unapproved destinations | Potentially accessible | Blocked |

## Technologies

PHP, HTTP, HTML, CSS, and Linux.

## Repository Scope

Only the mitigated implementation and experimental results are published. Vulnerable source code, exploitation commands, and attack scripts are intentionally excluded.
