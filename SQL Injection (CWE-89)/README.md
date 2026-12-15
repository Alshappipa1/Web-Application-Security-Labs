
# SQL Injection (CWE-89) — Secure Version

![SQL Injection Banner](./images/SQL%20Injection%20Cybersecurity%20Lab%20Banner-1.png)

## 1. Objective

This educational lab demonstrates how prepared statements and parameterized queries prevent SQL injection and restrict search results to the current user's messages.

## 2. Run the Server

Requirements: PHP with PDO SQLite enabled.

Open a terminal in the project directory and start the PHP server:

```bash
php -S 127.0.0.1:8000
```

Open `http://127.0.0.1:8000/secure-sqli-lab.php` in your browser.

The SQLite database is created automatically and populated with fictional test data.

## 3. Simulated Login

The application automatically simulates a login as Adel (user ID 1). Adel should only see messages belonging to user ID 1.

## 4. Test the Search Function

Select **Secure** mode and search for `adel`.

Expected results:

| Owner user ID | Title | Message |
|---|---|---|
| 1 | adel | Hi, this is Adel |
| 1 | adel 2 | This is Adel's second message |

Search for `kayan`. No results should be returned because those messages belong to another user.

## 5. Security Fix

The application uses a parameterized SQL query:

```php
$sql = "
    SELECT id, user_id, title, message
    FROM messages
    WHERE user_id = ?
    AND title LIKE ?
";

$stmt = $db->prepare($sql);

$stmt->execute([
    $current_user_id,
    "%" . $q . "%"
]);
```

The SQL structure and parameter values are handled separately. User input is treated as data rather than SQL instructions. The owner filter restricts results to the simulated current user.

The application also uses `htmlspecialchars()` when displaying search results to help prevent HTML injection.

## 6. Secure Version — Results

Only messages belonging to Adel should appear in the search results. Other users' messages should remain inaccessible through the search function.

<!-- Optional: add your actual screenshot at images/secure-result.png, then uncomment the following line.
![Secure SQL Injection Results](./images/secure-result.png)
-->

## 7. Vulnerable Version – Results

The vulnerable version does not properly separate user
input from SQL instructions.

Although we are logged in as Adel (user ID 1), the SQL
Injection vulnerability can expose messages belonging
to other users.

This demonstrates how SQL Injection (CWE-89) can
compromise data confidentiality and access control.

![SQL Injection Results](./images/vulnerable-result.png)

## 7. Limitations

This is a local educational lab, not a production application. Authentication is simulated, and the SQLite database should be stored outside the publicly served directory in a real deployment. The expected results are based on source-code review and have not been verified by running the application.
