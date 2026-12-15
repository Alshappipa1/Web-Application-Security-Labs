# Web Application Security Labs — OWASP & CWE

![Web Application Security Labs Banner](./Web%20Application%20Security%20Labs%20Banner.png)
## Overview

A collection of hands-on web application security labs covering common vulnerabilities aligned with selected OWASP Top 10 risks and MITRE CWE classifications.

> [!CAUTION]
> **Vulnerable source code and attack scripts are intentionally not included in this repository.**
>
> The purpose of this lab is to understand the vulnerability, its security impact, and appropriate mitigation techniques. Only the secure implementation and demonstration results are provided for educational purposes.
## Security Labs

| ID | Vulnerability | CWE |
|---|---|---|
| 01 | [SQL Injection](./SQL%20Injection%20%28CWE-89%29/) | [CWE-89](https://cwe.mitre.org/data/definitions/89.html) |
| 02 | [Cross-Site Scripting (XSS)](./Cross-Site%20Scripting%20%28CWE-79%29/) | [CWE-79](https://cwe.mitre.org/data/definitions/79.html) |
| 03 | [Cross-Site Request Forgery (CSRF)](./Cross-Site%20Request%20Forgery%20%28CWE-352%29/) | [CWE-352](https://cwe.mitre.org/data/definitions/352.html) |
| 04 | [Insecure Direct Object References (IDOR)](./Insecure%20Direct%20Object%20References%20%28CWE-639%29/) | [CWE-639](https://cwe.mitre.org/data/definitions/639.html) |
| 05 | [Insecure File Upload](./Insecure%20File%20Upload%20%28CWE-434%29/) | [CWE-434](https://cwe.mitre.org/data/definitions/434.html) |
| 06 | [Session Management Security](./Session%20Management%20Security/) | Multiple CWEs |
| 07 | [Race Conditions](./Race%20Conditions%20%28CWE-362%29/) | [CWE-362](https://cwe.mitre.org/data/definitions/362.html) |
| 08 | [Server-Side Request Forgery (SSRF)](./Server-Side%20Request%20Forgery%20%28CWE-918%29/) | [CWE-918](https://cwe.mitre.org/data/definitions/918.html) |
| 09 | [Path Traversal](./Path%20Traversal%20%28CWE-22%29/) | [CWE-22](https://cwe.mitre.org/data/definitions/22.html) |

## Technologies and Tools

- PHP
- SQLite
- Ubuntu Linux
- VirtualBox
- cURL
- HTML and CSS

## References

- [OWASP Top 10](https://owasp.org/www-project-top-ten/)
- [OWASP Web Security Testing Guide](https://owasp.org/www-project-web-security-testing-guide/)
- [MITRE CWE](https://cwe.mitre.org/)

## Educational Use

This repository is intended for cybersecurity education, academic teaching, and defensive security training.

All experiments are conducted in controlled local environments using synthetic data and fictional user accounts.

Each lab focuses on a specific vulnerability and its mitigation. Other security vulnerabilities may still exist, as these applications are not intended for production deployment.

## Author

**Adel Hussain Alshappip**
