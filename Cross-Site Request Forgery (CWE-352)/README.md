
# Cross-Site Request Forgery (CSRF — CWE-352)

## Secure Version

### 1. Objective

Demonstrate how CSRF tokens protect authenticated password-change requests in a local PHP educational application.

### 2. Run the Server

Open a terminal in the lab directory. PHP with PDO SQLite support is required.

```bash
php -S 127.0.0.1:8000
```

Open the following address in your browser:

```text
http://127.0.0.1:8000/account.php
```

### 3. Create an Account

Create an account as Adel using a fictional practice password. Log in with the same credentials.

### 4. Change Your Password

The username is automatically populated from the authenticated session and displayed as read-only. Enter a new practice password and click **Change Password**.

The expected result is a successful password change when the request contains a valid CSRF token. Log out and sign in with the new password to verify the change.

## Vulnerable Version – Results

The vulnerable version does not validate a CSRF token
before processing password-change requests.

As a result, an authenticated user's password may be
changed without their knowledge or consent.

This demonstrates the security impact of Cross-Site
Request Forgery (CSRF — CWE-352).

![CSRF Vulnerability Results](./images/vulnerable-result.png)

### 5. How We Fixed the Vulnerability

The original password-change handler checked the login session but did not validate a CSRF token. The fix consists of three steps.

#### A. Generate a CSRF Token

In `account.php`, generate a random token and store it in the session:

```php
$_SESSION['csrf_token'] ??= bin2hex(random_bytes(32));
```

#### B. Include the Token in the Form

```php
<input type="hidden" name="csrf_token"
       value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
```

#### C. Validate the Token on the Server

The receiving endpoint, `change-password.php`, must validate the token before updating the database:

```php
if (
    !isset($_SESSION['csrf_token']) ||
    !isset($_POST['csrf_token']) ||
    !is_string($_POST['csrf_token']) ||
    !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
) {
    http_response_code(403);
    exit('Invalid CSRF token.');
}
```

The server must identify the account using the authenticated session rather than trusting a submitted username. The read-only username field is a usability improvement, not a security control.

### 6. Expected Results

| Request | Expected result |
|---|---|
| Valid CSRF token | Password change permitted |
| Missing CSRF token | HTTP 403 Forbidden |
| Invalid CSRF token | HTTP 403 Forbidden |

### 7. Screenshots

Add screenshots of the local lab using fictional data only.

**Secure password-change form:**

![Secure password-change form](./images/secure-form.png)

**CSRF protection result:**

![CSRF protection result](./images/secure-result.png)

### 8. Limitations

This is a local educational lab, not a production-ready authentication system. The updated `change-password.php` must contain the token validation shown above. Its final implementation and runtime behavior have not been verified. Production applications should also require current-password verification, regenerate session IDs after login, and use HTTPS with secure session cookies.
