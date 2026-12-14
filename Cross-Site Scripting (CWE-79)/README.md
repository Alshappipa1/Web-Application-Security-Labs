# Stored Cross-Site Scripting (XSS) --- Secure Lab

**CWE-79: Cross-Site Scripting**

## 1. Run the Server

Start the PHP server from the project directory:

``` bash
php -S 127.0.0.1:8000
```

Open `http://127.0.0.1:8000/secure-xss-lab.php` in your browser.

## 2. Create Adel's Account

Create an account as Adel using a fictional secret code. Sign in and post the following message:

``` html
Hello! This is Adel Alshappip.
<b>HTML encoding test</b>
```

The HTML tags should appear as plain text.

## 3. Create Kayan's Account

Create an account as Kayan with a fictional secret code. Sign in and post:

``` text
Hello! This is Kayan.
```

## 4. Create Rayan's Account

Create an account as Rayan with a fictional secret code. Sign in and post:

``` text
Hello from Rayan!
```

## 5. Security Fix

User-generated content is encoded before being displayed:

``` php
echo h($message['body']);
```

The `h()` function uses `htmlspecialchars()` with `ENT_QUOTES | ENT_SUBSTITUTE` and UTF-8 encoding.

The Content Security Policy provides an additional layer of protection:

``` text
script-src 'none';
```

## 6. Vulnerable Version – Results

When logged in as Adel, we can see the other users'
fictional secret codes in Adel's private inbox.

This demonstrates how a Stored XSS vulnerability can
compromise the confidentiality of private user data.

![Stored XSS Results](./images/vulnerable-result.png)

## 7. Expected Results

-   HTML tags are displayed as plain text.
-   User-submitted JavaScript is not executed.
-   Private secret codes remain private during this test.

This lab is intended for local educational use with fictional information only. The expected results have not been verified through runtime testing.
