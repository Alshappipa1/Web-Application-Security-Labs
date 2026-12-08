<?php
// Race Condition Mitigation (CWE-362)
// Educational lab. Run on 127.0.0.1 only.

$db = new PDO('sqlite:' . __DIR__ . '/race.db');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$db->setAttribute(PDO::ATTR_TIMEOUT, 10);

$db->exec('CREATE TABLE IF NOT EXISTS accounts (
    id INTEGER PRIMARY KEY,
    balance INTEGER NOT NULL
)');

$db->exec('CREATE TABLE IF NOT EXISTS coupons (
    code TEXT PRIMARY KEY,
    used INTEGER NOT NULL DEFAULT 0
)');

$db->exec('INSERT OR IGNORE INTO accounts VALUES (1, 100)');
$db->exec("INSERT OR IGNORE INTO coupons VALUES ('adel10', 0)");

$message = '';
$messageColor = 'green';
$transactionStarted = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    try {

        // RESET EVERYTHING
        if (isset($_POST['reset'])) {

            $db->exec('BEGIN IMMEDIATE');
            $transactionStarted = true;

            $db->exec(
                'UPDATE accounts SET balance = 100 WHERE id = 1'
            );

            $db->exec(
                "UPDATE coupons SET used = 0 WHERE code = 'adel10'"
            );

            $db->exec('COMMIT');
            $transactionStarted = false;

            $message = 'Everything reset successfully!';

        } elseif (isset($_POST['redeem'])) {

            $input = $_POST['coupon'] ?? '';
            $code = is_string($input) ? trim($input) : '';

            if ($code !== 'adel10') {

                $message = 'Invalid coupon code!';
                $messageColor = 'red';

            } else {

                // STEP 1: Begin transaction
                $db->exec('BEGIN IMMEDIATE');
                $transactionStarted = true;

                // STEP 2: Atomically claim the unused coupon
                $stmt = $db->prepare(
                    'UPDATE coupons
                     SET used = 1
                     WHERE code = :code AND used = 0'
                );

                $stmt->execute(['code' => $code]);

                // STEP 3: Verify successful coupon claim
                if ($stmt->rowCount() === 1) {

                    // STEP 4: Deduct $10
                    $stmt = $db->prepare(
                        'UPDATE accounts
                         SET balance = balance - 10
                         WHERE id = 1 AND balance >= 10'
                    );

                    $stmt->execute();

                    if ($stmt->rowCount() !== 1) {
                        throw new RuntimeException('Deduction failed.');
                    }

                    // STEP 5: Commit both changes
                    $db->exec('COMMIT');
                    $transactionStarted = false;

                    $message = 'Successfully deducted $10';

                } else {

                    $db->exec('ROLLBACK');
                    $transactionStarted = false;

                    $message = 'Coupon already used!';
                    $messageColor = 'red';
                }
            }
        }

    } catch (Throwable $e) {

        // Roll back incomplete transactions
        if ($transactionStarted) {
            $db->exec('ROLLBACK');
        }

        error_log($e->getMessage());

        $message = 'Transaction failed!';
        $messageColor = 'red';
    }
}

$balance = (int)$db->query(
    'SELECT balance FROM accounts WHERE id = 1'
)->fetchColumn();

$used = (int)$db->query(
    "SELECT used FROM coupons WHERE code = 'adel10'"
)->fetchColumn();

?>

<!doctype html>
<html lang="en">
<head>

<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Race Condition Banking Lab</title>

<style>
body{font-family:Arial,sans-serif;background:#f3f6fa;margin:0;display:grid;place-items:center;min-height:100vh;color:#172b4d}
.card{background:white;border-radius:18px;padding:32px;max-width:410px;width:calc(100% - 56px);box-shadow:0 12px 35px #1e33521c;text-align:center}
h1{font-size:24px;margin-bottom:24px}
.label{color:#65758a}
.balance{font-size:52px;font-weight:bold;margin:10px 0 24px}
input,button{box-sizing:border-box;width:100%;padding:13px;border-radius:9px;font-size:16px;margin:7px 0}
input{border:1px solid #ccd5e0}
button{border:0;background:#1769d2;color:white;font-weight:bold;cursor:pointer}
button.reset{background:#e9edf3;color:#283d56;margin-top:20px}
.msg{padding:12px;border-radius:8px;margin-bottom:14px}
.msg.green{background:#d4edda;color:#155724;border:1px solid #c3e6cb;font-weight:bold}
.msg.red{background:#f8d7da;color:#721c24;border:1px solid #f5c6cb;font-weight:bold}
.status{font-size:14px;margin-top:10px;font-weight:bold}
.available{color:#198754}
.used{color:#dc3545}
</style>

</head>

<body>

<main class="card">

<h1>Race Condition Banking Lab</h1>

<p class="label">Current Balance</p>

<div class="balance">$<?= $balance ?></div>

<?php if ($message !== ''): ?>

<div class="msg <?= $messageColor ?>">
    <?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?>
</div>

<?php endif; ?>

<form method="post">

    <input
        name="coupon"
        placeholder="Enter coupon code"
        required
        autocomplete="off"
    >

    <button name="redeem" value="1">
        Redeem $10
    </button>

</form>

<div class="status">

    Coupon status:

    <?php if ($used): ?>

        <span class="used">● Used</span>

    <?php else: ?>

        <span class="available">● Available</span>

    <?php endif; ?>

</div>

<form method="post">

    <button class="reset" name="reset" value="1">
        Reset Everything
    </button>

</form>

</main>

</body>
</html>
