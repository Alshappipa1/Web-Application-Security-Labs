<?php
// SSRF Mitigation (CWE-918)
// Educational lab. Run on 127.0.0.1 only.

$secureMode = true;
$data = '';
$error = '';

// Server-side allowlist
$allowedWarehouses = [
    'warehouse_A' => 'http://127.0.0.1:9001/index.php'
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $warehouse = $_POST['warehouse'] ?? '';

    // Validate the requested warehouse
    if (!is_string($warehouse) ||
        !isset($allowedWarehouses[$warehouse])) {

        http_response_code(403);
        $error = 'Access denied: Unauthorized warehouse.';

    } else {

        // Retrieve the trusted URL from the server-side allowlist
        $api = $allowedWarehouses[$warehouse];

        $context = stream_context_create([
            'http' => [
                'method' => 'GET',
                'follow_location' => 0,
                'max_redirects' => 0,
                'timeout' => 3
            ]
        ]);

        $response = @file_get_contents(
            $api,
            false,
            $context,
            0,
            65536
        );

        if ($response === false) {

            $error = 'Warehouse unavailable';

        } else {

            $data = $response;
        }
    }
}
?>

<!doctype html>
<html lang="en">

<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Northstar Warehouse</title>

<style>
*{box-sizing:border-box}
body{margin:0;background:#f1f5f9;color:#1e293b;font:16px Arial,sans-serif}
header{background:#0f172a;color:white;padding:25px 5%;font-size:24px;font-weight:bold}
main{max-width:850px;margin:50px auto;padding:20px}
.card{background:white;padding:35px;border-radius:16px;box-shadow:0 8px 25px #0001}
.badge{display:inline-block;background:#dcfce7;color:#166534;padding:8px 15px;border-radius:20px}
button{background:#2563eb;color:white;border:0;padding:16px 30px;border-radius:9px;font-size:17px;cursor:pointer}
button:hover{background:#1d4ed8}
pre{background:#0f172a;color:#86efac;padding:25px;border-radius:10px;overflow:auto}
.error{background:#fee2e2;color:#991b1b;padding:20px;border-radius:8px}
footer{margin-top:40px;text-align:center;color:#64748b}
</style>

</head>

<body>

<header>Northstar Warehouse Management</header>

<main>

<h1>Inventory Dashboard</h1>

<p>Welcome to your warehouse management portal.</p>

<div class="card">

<span class="badge">Educational lab · Secure mode</span>

<h2>Warehouse A</h2>

<p>View available products and inventory information.</p>

<form method="post">

    <button name="warehouse" value="warehouse_A">
        View Warehouse A
    </button>

</form>

<?php if ($data !== ''): ?>

    <h3>Warehouse information</h3>

    <pre><?= htmlspecialchars($data, ENT_QUOTES, 'UTF-8') ?></pre>

<?php endif; ?>

<?php if ($error !== ''): ?>

    <p class="error">
        <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
    </p>

<?php endif; ?>

</div>

<footer>Northstar Warehouse | Educational Lab</footer>

</main>

</body>
</html>
