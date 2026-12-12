<?php

session_start();

require "db-idor.php";


/* Must be logged in */

if (!isset($_SESSION["user_id"])) {

    header(
        "Location: login.php"
    );

    exit;
}


/* Get ONLY this user's messages */

$stmt = $db->prepare(
    "SELECT *
     FROM messages
     WHERE user_id = ?
     ORDER BY id ASC"
);

$stmt->execute([
    $_SESSION["user_id"]
]);

$messages = $stmt->fetchAll(
    PDO::FETCH_ASSOC
);

?>

<!DOCTYPE html>
<html>
<body>

<h1>
    Welcome
    <?php
    echo htmlspecialchars(
        $_SESSION["username"]
    );
    ?>
</h1>

<p>
    Your User ID:
    <?php
    echo (int) $_SESSION["user_id"];
    ?>
</p>


<hr>


<h2>My Private Messages</h2>


<?php

if (count($messages) === 0) {

    echo "<p>No messages yet.</p>";
}

?>


<?php foreach ($messages as $msg): ?>

    <p>

        Message ID:

        <?php
        echo (int) $msg["id"];
        ?>

        -

        <a href="view-message.php?id=<?php echo (int) $msg["id"]; ?>">

            <?php
            echo htmlspecialchars(
                $msg["title"]
            );
            ?>

        </a>

    </p>

<?php endforeach; ?>


<hr>


<a href="create-message.php">
    Create Private Message
</a>

<br><br>

<a href="logout.php">
    Logout
</a>

</body>
</html>
