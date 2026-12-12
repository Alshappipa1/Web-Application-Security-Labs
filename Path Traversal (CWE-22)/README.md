
# Path Traversal – CWE-22

## Overview

This project demonstrates a Path Traversal vulnerability in a PHP
application that allows users to view and download bank statements.

Users should only access files inside `storage/statements/2026/`.

## 1. Run the Application

Start the PHP server:

```bash
php -S 127.0.0.1:8000
```

Open in your browser:

```text
http://127.0.0.1:8000/index.php
```

## 2. Normal Request

Download an authorized bank statement:

```bash
curl -s -X POST -d "file=checking-11.txt&action=download" http://127.0.0.1:8000/index.php
```

## 3. Vulnerability

The vulnerability is located in `index.php`.

The original implementation filtered directory traversal characters
but failed to verify that the resolved path remained inside the
authorized directory.

This allowed unauthorized access to sensitive information stored
outside the permitted directory.

## 4. Actual Attack Result

During local security testing, a successful Path Traversal attack
retrieved the following information from a file outside the
authorized directory:

```text
My name is Adel
I have two kids, Kayan and Rayan.
I love sports and Real Madrid.
I also love traveling.
```

This result demonstrates that the vulnerability can expose private
information and restricted files.

## 5. Security Fix

- Resolve the requested file path using `realpath()`.
- Verify that the resolved path remains inside the authorized directory.
- Reject unauthorized file requests.

## Disclaimer

This project is intended for educational purposes and authorized
local security testing only.

The goal is to demonstrate how Path Traversal vulnerabilities
occur, their security impact, and how to prevent them.
