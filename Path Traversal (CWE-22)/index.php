<?php

$input1 = realpath(__DIR__ . '/storage/statements/2026/');
$error = '';
$content = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $label = $_POST['file'] ?? '';

    // Allow only the intended statement filenames
    $allowed = ['checking-10.txt', 'checking-11.txt'];

    if ($input1 !== false &&
        is_string($label) &&
        in_array($label, $allowed, true)) {

        $input = $input1 . DIRECTORY_SEPARATOR . $label;

        $filtered = realpath($input);

        // Verify that the file remains inside the allowed directory
        if ($filtered !== false &&
            strpos($filtered, $input1 . DIRECTORY_SEPARATOR) === 0 &&
            is_file($filtered) &&
            is_readable($filtered)) {

            // Download the file
            if (($_POST['action'] ?? '') === 'download') {

                header('Content-Type: application/octet-stream');
                header('Content-Disposition: attachment; filename="' . $label . '"');

                readfile($filtered);
                exit;
            }

            // Read the file for displaying
            $content = file_get_contents($filtered);

            if ($content === false) {

                $content = null;
                $error = 'Unable to read file.';
            }

        } else {

            $error = 'File not found or access denied.';
        }

    } else {

        $error = 'File not found or access denied.';
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <title>Northstar Credit Union</title>

    <style>

        body {
            font-family: Arial, sans-serif;
            background: #eef2f7;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }

        .container {
            background: white;
            padding: 40px;
            width: 420px;
            border-radius: 12px;
            box-shadow: 0 5px 25px #00000015;
        }

        h2 {
            color: #17365d;
            margin-top: 0;
        }

        input {
            width: 100%;
            padding: 12px;
            margin: 15px 0;
            border: 1px solid #ccc;
            border-radius: 6px;
            box-sizing: border-box;
        }

        button {
            width: 100%;
            padding: 13px;
            background: #17365d;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
        }

        button:hover {
            background: #254e80;
        }

        .error {
            color: #b91c1c;
            background: #fee2e2;
            padding: 12px;
            border-radius: 6px;
        }

        .hint {
            color: #666;
            font-size: 14px;
        }

        pre {
            background: #eef2f7;
            padding: 15px;
            border-radius: 6px;
            white-space: pre-wrap;
            overflow-wrap: anywhere;
        }

    </style>

</head>

<body>

<div class="container">

    <h2>Northstar Credit Union</h2>

    <h3>Download Your Statement</h3>

    <p>Enter your statement file name below.</p>

    <form method="POST">

        <input
            type="text"
            name="file"
            placeholder="checking-11.txt"
            required
        >

        <button type="submit" name="action" value="view">
            View and Download Statement
        </button>

    </form>

    <p class="hint">
        Available statements: November and October 2026
    </p>

    <?php if ($error !== ''): ?>

        <p class="error">
            <?= htmlspecialchars($error) ?>
        </p>

    <?php endif; ?>


    <?php if ($content !== null): ?>

        <h3>Statement Contents</h3>

        <pre><?= htmlspecialchars($content) ?></pre>

        <!-- Automatic download request -->

        <form id="downloadForm"
              method="POST"
              target="downloadFrame">

            <input type="hidden"
                   name="file"
                   value="<?= htmlspecialchars($label, ENT_QUOTES) ?>">

            <input type="hidden"
                   name="action"
                   value="download">

        </form>

        <iframe name="downloadFrame" hidden></iframe>

        <script>
            document.getElementById("downloadForm").submit();
        </script>

    <?php endif; ?>

</div>

</body>

</html>
