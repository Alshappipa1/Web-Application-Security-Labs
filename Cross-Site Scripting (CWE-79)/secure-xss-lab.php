<?php
// LOCAL EDUCATIONAL LAB — use fictional secrets and passwords.

session_start([
    'cookie_httponly' => true,
    'cookie_samesite' => 'Lax',
    'use_strict_mode' => true
]);

// Security headers for this local application.
header("Content-Security-Policy: default-src 'none'; style-src 'unsafe-inline'; script-src 'none'; form-action 'self'; base-uri 'none'; frame-ancestors 'none'");
header('X-Content-Type-Options: nosniff');
header('Cache-Control: no-store');

// Store the database outside the served website folder.
$db = new PDO(
    'sqlite:' . sys_get_temp_dir() . '/adel-xss-practice.sqlite'
);
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$db->exec('PRAGMA busy_timeout = 5000');

$db->exec("
    CREATE TABLE IF NOT EXISTS users (
        id INTEGER PRIMARY KEY,
        username TEXT UNIQUE NOT NULL,
        password TEXT NOT NULL,
        secret TEXT NOT NULL
    );

    CREATE TABLE IF NOT EXISTS messages (
        id INTEGER PRIMARY KEY,
        author_id INTEGER NOT NULL,
        body TEXT NOT NULL
    );

    CREATE TABLE IF NOT EXISTS inbox (
        id INTEGER PRIMARY KEY,
        recipient_id INTEGER NOT NULL,
        sender_id INTEGER NOT NULL,
        body TEXT NOT NULL
    );
");

function query($sql, $values = [])
{
    global $db;
    $statement = $db->prepare($sql);
    $statement->execute($values);
    return $statement;
}

function h($value)
{
    return htmlspecialchars(
        (string)$value,
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}

function posted($key)
{
    $value = $_POST[$key] ?? '';
    return is_string($value) ? $value : '';
}

function home()
{
    header('Location: secure-xss-lab.php');
    exit;
}

$_SESSION['csrf'] ??= bin2hex(random_bytes(32));
$csrf = $_SESSION['csrf'];

$user = query(
    'SELECT * FROM users WHERE id = ?',
    [$_SESSION['user_id'] ?? 0]
)->fetch(PDO::FETCH_ASSOC);

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($csrf, posted('csrf'))) {
        http_response_code(403);
        exit('Invalid form token. Reload the page and try again.');
    }

    $action = posted('action');

    if ($action === 'register') {
        $username = strtolower(trim(posted('username')));
        $password = posted('password');
        $secret = trim(posted('secret'));

        if (!preg_match('/^[a-z0-9_]{3,20}$/', $username)) {
            $error = 'Username: use 3–20 letters, numbers, or underscores.';
        } elseif (strlen($password) < 8) {
            $error = 'Use a practice password with at least 8 characters.';
        } elseif ($secret === '' || strlen($secret) > 200) {
            $error = 'Enter a fictional secret of 1–200 characters.';
        } elseif (query(
            'SELECT id FROM users WHERE username = ?',
            [$username]
        )->fetchColumn()) {
            $error = 'That username exists. Sign in instead.';
        } else {
            query(
                'INSERT INTO users (username, password, secret)
                 VALUES (?, ?, ?)',
                [
                    $username,
                    password_hash($password, PASSWORD_DEFAULT),
                    $secret
                ]
            );

            session_regenerate_id(true);
            $_SESSION['user_id'] = (int)$db->lastInsertId();
            home();
        }
    } elseif ($action === 'login') {
        $username = strtolower(trim(posted('username')));

        $account = query(
            'SELECT * FROM users WHERE username = ?',
            [$username]
        )->fetch(PDO::FETCH_ASSOC);

        if ($account &&
            password_verify(posted('password'), $account['password'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int)$account['id'];
            home();
        }

        $error = 'Incorrect username or password.';
    } elseif (!$user) {
        http_response_code(401);
        exit('Sign in first.');
    } elseif ($action === 'logout') {
        $_SESSION = [];
        session_regenerate_id(true);
        home();
    } elseif ($action === 'post') {
        $body = trim(posted('body'));

        if ($body === '' || strlen($body) > 10000) {
            $error = 'Enter a message of 1–10,000 characters.';
        } else {
            query(
                'INSERT INTO messages (author_id, body) VALUES (?, ?)',
                [$user['id'], $body]
            );
            home();
        }
    } elseif ($action === 'delete_message') {
        // A user can delete only their own messages.
        query(
            'DELETE FROM messages WHERE id = ? AND author_id = ?',
            [(int)posted('message_id'), $user['id']]
        );
        home();
    } elseif ($action === 'clear_inbox') {
        query(
            'DELETE FROM inbox WHERE recipient_id = ?',
            [$user['id']]
        );
        home();
    } elseif ($action === 'send') {
        // Receives text supplied by the browser.
        // Does not retrieve another user's secret.
        $recipient = query(
            'SELECT id FROM users WHERE username = ?',
            [strtolower(trim(posted('to')))]
        )->fetchColumn();

        $body = posted('body');

        if (!$recipient || $body === '' || strlen($body) > 2000) {
            http_response_code(400);
            exit('Invalid recipient or message.');
        }

        query(
            'INSERT INTO inbox (recipient_id, sender_id, body)
             VALUES (?, ?, ?)',
            [$recipient, $user['id'], $body]
        );

        header('Content-Type: text/plain; charset=UTF-8');
        exit('Delivered');
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Secret Club — XSS Lab</title>
    <style>
        * { box-sizing: border-box; }

        body {
            max-width: 900px;
            margin: 30px auto;
            padding: 0 20px 40px;
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #203047;
            background: #f5f7fb;
        }

        section {
            padding: 22px;
            margin: 20px 0;
            background: white;
            border: 1px solid #d4dce6;
            border-radius: 12px;
        }

        article {
            padding: 14px;
            margin: 12px 0;
            border: 1px solid #d4dce6;
            border-radius: 8px;
            overflow-wrap: anywhere;
        }

        input, textarea {
            display: block;
            width: 100%;
            padding: 11px;
            margin: 6px 0 14px;
            border: 1px solid #aab8c8;
            border-radius: 6px;
            font: inherit;
        }

        textarea { font-family: monospace; }

        button {
            padding: 10px 16px;
            border: none;
            border-radius: 6px;
            background: #215fbd;
            color: white;
            cursor: pointer;
        }

        .secondary { background: #596579; }
        .private { background: #eaf3ff; }
        .error { color: #b22222; }
        .muted { color: #596579; }
        #secret { font-size: 24px; }
        summary { cursor: pointer; font-weight: bold; }
    </style>
</head>
<body>

<h1>Secret Club</h1>
<p>Local practice lab — use fictional information only.</p>

<p>
    Shared-message protection:
    <strong>ON</strong>
    <br>
    Session cookies: <strong>HttpOnly enabled</strong>
</p>

<?php if ($error): ?>
    <p class="error"><?= h($error) ?></p>
<?php endif; ?>

<?php if (!$user): ?>

    <section>
        <h2>Create an account</h2>

        <form method="POST" action="secure-xss-lab.php">
            <input type="hidden" name="csrf" value="<?= h($csrf) ?>">
            <input type="hidden" name="action" value="register">

            <label>Username</label>
            <input name="username" placeholder="USERNAME"
                   autocomplete="username" required>

            <label>Practice password</label>
            <input name="password" type="password" minlength="8"
                   autocomplete="new-password" required>

            <label>Your fictional secret code</label>
            <input name="secret" placeholder="Choose your own code"
                   maxlength="200" required>

            <button>Create account</button>
        </form>
    </section>

    <section>
        <h2>Sign in</h2>

        <form method="POST" action="secure-xss-lab.php">
            <input type="hidden" name="csrf" value="<?= h($csrf) ?>">
            <input type="hidden" name="action" value="login">

            <label>Username</label>
            <input name="username" autocomplete="username" required>

            <label>Password</label>
            <input name="password" type="password"
                   autocomplete="current-password" required>

            <button>Sign in</button>
        </form>
    </section>

<?php else: ?>

    <h2>Signed in as <?= h($user['username']) ?></h2>

    <form method="POST" action="secure-xss-lab.php">
        <input type="hidden" name="csrf" value="<?= h($csrf) ?>">
        <input type="hidden" name="action" value="logout">
        <button class="secondary">Sign out</button>
    </form>

    <section class="private">
        <h2>Your private secret</h2>
        <p id="secret"><?= h($user['secret']) ?></p>
        <p>The server loads this from your signed-in account.</p>
    </section>

    <section>
        <h2>Your private inbox</h2>
        <p class="muted">Refresh to see newly received messages.</p>

        <?php
        $items = query(
            'SELECT inbox.body, users.username
             FROM inbox
             JOIN users ON users.id = inbox.sender_id
             WHERE inbox.recipient_id = ?
             ORDER BY inbox.id DESC',
            [$user['id']]
        )->fetchAll(PDO::FETCH_ASSOC);
        ?>

        <?php if (!$items): ?>
            <p>No messages yet.</p>
        <?php endif; ?>

        <?php foreach ($items as $item): ?>
            <article>
                <strong>From <?= h($item['username']) ?></strong>
                <p><?= h($item['body']) ?></p>
            </article>
        <?php endforeach; ?>

        <form method="POST" action="secure-xss-lab.php">
            <input type="hidden" name="csrf" value="<?= h($csrf) ?>">
            <input type="hidden" name="action" value="clear_inbox">
            <button class="secondary">Clear my inbox</button>
        </form>
    </section>

    <section>
        <h2>Post a shared message</h2>
        <p>All signed-in users will see messages posted here.</p>

        <form method="POST" action="secure-xss-lab.php">
            <input type="hidden" name="csrf" value="<?= h($csrf) ?>">
            <input type="hidden" name="action" value="post">

            <textarea name="body" rows="6" maxlength="10000"
                      placeholder="Write a message..." required></textarea>

            <button>Post message</button>
        </form>
    </section>

    <section>
        <h2>Shared message board</h2>

        <?php
        $messages = query(
            'SELECT messages.id, messages.author_id,
                    messages.body, users.username
             FROM messages
             JOIN users ON users.id = messages.author_id
             ORDER BY messages.id DESC'
        )->fetchAll(PDO::FETCH_ASSOC);
        ?>

        <?php if (!$messages): ?>
            <p>No shared messages yet.</p>
        <?php endif; ?>

        <?php foreach ($messages as $message): ?>
            <article>
                <strong><?= h($message['username']) ?> wrote:</strong>

                <div>
                    <?php
                    // Always encode user-generated content.
                    echo h($message['body']);
                    ?>
                </div>

                <?php if ((int)$message['author_id'] === (int)$user['id']): ?>
                    <form method="POST" action="secure-xss-lab.php">
                        <input type="hidden" name="csrf"
                               value="<?= h($csrf) ?>">
                        <input type="hidden" name="action"
                               value="delete_message">
                        <input type="hidden" name="message_id"
                               value="<?= (int)$message['id'] ?>">
                        <button class="secondary">Delete my message</button>
                    </form>
                <?php endif; ?>
            </article>
        <?php endforeach; ?>
    </section>

<?php endif; ?>

</body>
</html>
