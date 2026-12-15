
# IDOR – Insecure Direct Object Reference
![IDOR Banner](./IDOR%20Vulnerability%20Dashboard%20Alert-8.png)

## Overview

This educational project demonstrates how Insecure Direct Object
Reference (IDOR) vulnerabilities occur in web applications and how
to prevent them using server-side authorization.

The application is developed using PHP and SQLite. It allows users to:

- Register a new account.
- Log in to their account.
- Create personal messages.
- View their own messages.
- Log out of their account.

## 1. Run the Application

Open the project directory and start the PHP server:

```bash
php -S 127.0.0.1:8000
```

Open the registration page in your browser:

```text
http://127.0.0.1:8000/register.php
```

## 2. Understanding the Vulnerability

Before implementing the security fix, the application verified
the requested message ID without verifying message ownership.

This allowed unauthorized access to messages belonging to
other users.

The vulnerability was located in `view-message.php`.

The main problem was missing object-level authorization,
not missing authentication or SQL injection protection.

## 3. Prepare and Test the Application

- Register two test accounts.
- Create different messages under each account.
- Verify that each user can access their own messages.
- Verify that messages belonging to other users are protected.

Expected results after implementing the security fix:

| Test | Expected Result |
|------|-----------------|
| View own message | Access granted |
| View another user's message | Message not found |
| View nonexistent message | Message not found |
| Access without logging in | Redirect to login |

## 4. Secure Implementation

The vulnerable query in `view-message.php` was replaced with
a secure query that verifies both the message ID and its ownership.

The main security fix is:

```sql
AND user_id = ?
```

### Secure Code

```php
$stmt = $db->prepare(
    "SELECT *
     FROM messages
     WHERE id = ?
       AND user_id = ?"
);

$stmt->execute([
    $message_id,
    $user_id
]);
```

The authenticated user's ID is obtained from the server-side session:

```php
$user_id = (int) $_SESSION["user_id"];
```

This ensures that users can only access messages they own.

## 5. Technologies Used

- PHP
- SQLite
- PDO
- HTML

## Disclaimer

This project is intended for educational purposes and authorized
local security testing only.

The original vulnerable code is not included in this repository.
The goal of this project is to explain how IDOR vulnerabilities
occur and demonstrate how to prevent them through proper
server-side authorization.
