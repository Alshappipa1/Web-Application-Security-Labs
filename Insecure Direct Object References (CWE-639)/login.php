<?php

session_start();

require "db-idor.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST["username"]);
    $password = $_POST["password"];


    /* Find user */

    $stmt = $db->prepare(
        "SELECT *
         FROM users
         WHERE username = ?"
    );

    $stmt->execute([
        $username
    ]);

    $user = $stmt->fetch(
        PDO::FETCH_ASSOC
    );


    /* Check password */

    if (
        $user &&
        password_verify(
            $password,
            $user["password"]
        )
    ) {

        /* Login successful */

        session_regenerate_id(true);

        $_SESSION["user_id"] =
            $user["id"];

        $_SESSION["username"] =
            $user["username"];


        header(
            "Location: dashboard.php"
        );

        exit;

    } else {

        $message =
            "Wrong username or password.";
    }
}

?>

<!DOCTYPE html>
<html>
<body>

<h1>Login</h1>

<p>
<?php
echo htmlspecialchars($message);
?>
</p>

<form method="POST">

    Username:

    <input
        type="text"
        name="username"
    >

    <br><br>

    Password:

    <input
        type="password"
        name="password"
    >

    <br><br>

    <button type="submit">
        Login
    </button>

</form>

<br>

<a href="register.php">
    Create Account
</a>

</body>
</html>
