# Server-Side Request Forgery Mitigation (CWE-918)

## Overview

This project demonstrates SSRF analysis and mitigation in a simulated warehouse management application using PHP.

The application is intended to retrieve inventory information from Warehouse A while preventing unauthorized server-side access to other internal services.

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

The original implementation accepted user-controlled URLs without validating the requested destination. This introduced an SSRF vulnerability that could allow unauthorized access to internal warehouse services.

## Results Comparison

| Internal service | Vulnerable (potential behavior) | Secure (expected) |
|---|---|---|
| Warehouse A | Accessible | Accessible |
| Warehouse B | Accessible | Blocked |
| Warehouse C | Accessible | Blocked |
| Unapproved destinations | Potentially accessible | Blocked |

## Mitigation

The SSRF vulnerability is addressed using:

- Server-side destination allowlisting.
- Predefined warehouse identifiers.
- Server-side input validation.
- Disabled HTTP redirects.
- Request timeout and response size limits.

The application no longer accepts user-controlled destination URLs. All server-side requests are restricted to predefined, trusted destinations.

## Technologies

PHP, HTTP, HTML, CSS, and Linux.

## Repository Scope

Only the mitigated implementation and security analysis are published. Vulnerable source code and exploitation instructions are intentionally excluded.
