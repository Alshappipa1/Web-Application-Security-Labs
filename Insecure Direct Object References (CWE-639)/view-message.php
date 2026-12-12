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


/* Need message ID */

if (!isset($_GET["id"])) {

    exit("Message ID missing.");
}


$message_id = (int) $_GET["id"];
$user_id = (int) $_SESSION["user_id"];



    
$stmt = $db->prepare(
    "SELECT *
     FROM messages
     WHERE id = ?
    "
);

$stmt->execute([
    $message_id
]);


   
    



/* Secure query: check message ID and ownership */
/*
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

*/
$msg = $stmt->fetch(
    PDO::FETCH_ASSOC
);


if (!$msg) {

    exit("Message not found.");
}

?>

<!DOCTYPE html>
<html>
<body>


<h1>
<?php
echo htmlspecialchars(
    $msg["title"]
);
?>
</h1>


<p>

<?php
echo htmlspecialchars(
    $msg["message"]
);
?>

</p>


<hr>


<h3>Debug Information</h3>


<p>
Logged-in Username:

<strong>
<?php
echo htmlspecialchars(
    $_SESSION["username"]
);
?>
</strong>
</p>


<p>
Logged-in User ID:

<strong>
<?php
echo (int) $_SESSION["user_id"];
?>
</strong>
</p>


<p>
Requested Message ID:

<strong>
<?php
echo (int) $message_id;
?>
</strong>
</p>


<p>
Message Owner User ID:

<strong>
<?php
echo (int) $msg["user_id"];
?>
</strong>
</p>


<br>


<a href="dashboard.php">
    Back to Dashboard
</a>


</body>
</html>
