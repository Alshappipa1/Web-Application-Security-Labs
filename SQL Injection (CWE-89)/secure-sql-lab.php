<?php

// =====================================================
// SQL Injection Search Lab
// LOCAL EDUCATIONAL LAB ONLY
// =====================================================


// -----------------------------------------------------
// 1. CREATE / OPEN SQLITE DATABASE
// -----------------------------------------------------

$db = new PDO("sqlite:secure-sqli-lab.db");

$db->setAttribute(
    PDO::ATTR_ERRMODE,
    PDO::ERRMODE_EXCEPTION
);


// -----------------------------------------------------
// 2. CREATE MESSAGES TABLE
// -----------------------------------------------------

$db->exec("
    CREATE TABLE IF NOT EXISTS messages (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        user_id INTEGER NOT NULL,
        title TEXT NOT NULL,
        message TEXT NOT NULL
    )
");


// -----------------------------------------------------
// 3. ADD TEST DATA IF DATABASE IS EMPTY
// -----------------------------------------------------

$count = $db->query(
    "SELECT COUNT(*) FROM messages"
)->fetchColumn();


if ($count == 0) {

    $stmt = $db->prepare("
        INSERT INTO messages
        (user_id, title, message)
        VALUES (?, ?, ?)
    ");


    // Adel = user 1

    $stmt->execute([
        1,
        "adel",
        "Hi, this is Adel"
    ]);

    $stmt->execute([
        1,
        "adel 2",
        "This is Adel's second message"
    ]);


    // Kayan = user 2

    $stmt->execute([
        2,
        "kayan 1",
        "Hi from Kayan"
    ]);

    $stmt->execute([
        2,
        "kayan 2",
        "This is Kayan's second message"
    ]);


    // Other test users

    $stmt->execute([
        4,
        "ali 1",
        "Message from Ali"
    ]);

    $stmt->execute([
        5,
        "moh",
        "Message from Moh"
    ]);
}


// -----------------------------------------------------
// 4. SIMULATED LOGIN
// -----------------------------------------------------

$current_user_id = 1;

$current_username = "Adel";


// -----------------------------------------------------
// 5. READ SEARCH + MODE
// -----------------------------------------------------

$q = $_GET["q"] ?? "";

$mode = $_GET["mode"] ?? "secure";

$results = [];

$sql_display = "";


// -----------------------------------------------------
// 6. RUN SEARCH
// -----------------------------------------------------

if ($q !== "") {

        $sql = "
            SELECT id, user_id, title, message
            FROM messages
            WHERE user_id = ?
            AND title LIKE ?
        ";

        $sql_display = $sql;


        $stmt = $db->prepare($sql);

        $stmt->execute([
            $current_user_id,
            "%" . $q . "%"
        ]);


        $results = $stmt->fetchAll(
            PDO::FETCH_ASSOC
        );
    
}

?>

<!DOCTYPE html>

<html>

<head>

    <meta charset="UTF-8">

    <title>SQL Injection Search Lab</title>

    <style>

        body {
            font-family: Arial, sans-serif;
            max-width: 1100px;
            margin: 40px auto;
            padding: 20px;
        }

        h1 {
            display: inline-block;
            background: #f4511e;
            color: white;
            padding: 5px;
        }

        form {
            margin-top: 30px;
            margin-bottom: 30px;
        }

        input,
        select,
        button {
            padding: 10px;
            font-size: 16px;
        }

        input {
            width: 350px;
        }

        .sql-box {
            background: #eeeeee;
            padding: 18px;
            margin-top: 15px;
            font-family: monospace;
            overflow-wrap: anywhere;
        }

        .error {
            background: #ffe0e0;
            padding: 15px;
            margin-top: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th,
        td {
            border: 1px solid #cccccc;
            padding: 12px;
            text-align: left;
        }

        th {
            background: #fafafa;
        }

    </style>

</head>


<body>


<h1>SQL Injection Search Lab</h1>


<p>

    <strong>Simulated login:</strong>

    <?php echo htmlspecialchars($current_username); ?>

    — user ID

    <?php echo $current_user_id; ?>.

    You should only see messages owned by user

    <?php echo $current_user_id; ?>.

</p>


<form method="GET">

    <label>

        Query mode:

        <select name="mode">
            <option
                value="secure"
                <?php
                if ($mode === "secure") {
                    echo "selected";
                }
                ?>
            >
                Secure
            </option>

        </select>

    </label>


    <br><br>


    <label>

        Search titles:

        <input
            type="text"
            name="q"
            value="<?php
                echo htmlspecialchars(
                    $q,
                    ENT_QUOTES,
                    "UTF-8"
                );
            ?>"
        >

    </label>


    <button type="submit">
        Search
    </button>

</form>


<?php if ($q !== ""): ?>


    <h2>SQL executed</h2>


    <div class="sql-box">

        <?php
        echo htmlspecialchars(
            $sql_display,
            ENT_QUOTES,
            "UTF-8"
        );
        ?>

    </div>


    <?php if (isset($error)): ?>

        <div class="error">

            <strong>SQL Error:</strong>

            <?php
            echo htmlspecialchars(
                $error,
                ENT_QUOTES,
                "UTF-8"
            );
            ?>

        </div>

    <?php else: ?>


        <h2>
            Results:
            <?php echo count($results); ?>
        </h2>


        <table>

            <tr>

                <th>ID</th>

                <th>Owner user ID</th>

                <th>Title</th>

                <th>Message</th>

            </tr>


            <?php foreach ($results as $row): ?>

                <tr>

                    <td>
                        <?php
                        echo htmlspecialchars(
                            $row["id"]
                        );
                        ?>
                    </td>


                    <td>
                        <?php
                        echo htmlspecialchars(
                            $row["user_id"]
                        );
                        ?>
                    </td>


                    <td>
                        <?php
                        echo htmlspecialchars(
                            $row["title"]
                        );
                        ?>
                    </td>


                    <td>
                        <?php
                        echo htmlspecialchars(
                            $row["message"]
                        );
                        ?>
                    </td>

                </tr>

            <?php endforeach; ?>

        </table>


    <?php endif; ?>


<?php endif; ?>


</body>

</html>
