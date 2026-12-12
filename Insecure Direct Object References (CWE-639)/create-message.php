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


$message = "";


if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $title = trim(
        $_POST["title"]
    );

    $content = trim(
        $_POST["message"]
    );


    if (
        $title === "" ||
        $content === ""
    ) {

        $message =
            "Title and message are required.";

    } else {

        /*
        IMPORTANT:

        We do NOT let the form choose user_id.

        user_id comes from the logged-in session.
        */

        $stmt = $db->prepare(
            "INSERT INTO messages
             (user_id, title, message)

             VALUES (?, ?, ?)"
        );

        $stmt->execute([

            $_SESSION["user_id"],

            $title,

            $content
        ]);


        header(
            "Location: dashboard.php"
        );

        exit;
    }
}

?>

<!DOCTYPE html>
<html>
<body>

<h1>Create Private Message</h1>

<p>
Logged in as:

<strong>
<?php
echo htmlspecialchars(
    $_SESSION["username"]
);
?>
</strong>
</p>


<p>
<?php
echo htmlspecialchars($message);
?>
</p>


<form method="POST">

    Title:

    <input
        type="text"
        name="title"
    >

    <br><br>


    Private Message:

    <textarea
        name="message"
        rows="5"
        cols="40"
    ></textarea>

    <br><br>


    <button type="submit">
        Save Message
    </button>

</form>


<br>

<a href="dashboard.php">
    Back to Dashboard
</a>

</body>
</html>
