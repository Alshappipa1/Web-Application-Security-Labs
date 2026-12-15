<?php

session_start();
require "db.php";

$message = "";


/* =========================
   CREATE ACCOUNT
   ========================= */

if (isset($_POST["register"])) {

    $username = trim($_POST["username"]);
    $password = $_POST["password"];

    if ($username === "" || $password === "") {

        $message = "Username and password are required.";

    } else {

        $hash = password_hash(
            $password,
            PASSWORD_DEFAULT
        );

        try {

            $stmt = $db->prepare(
                "INSERT INTO users (username, password)
                 VALUES (?, ?)"
            );

            $stmt->execute([
                $username,
                $hash
            ]);

            $message = "Account created successfully.";

        } catch (PDOException $e) {

            $message = "Username already exists.";
        }
    }
}


/* =========================
   LOGIN
   ========================= */

if (isset($_POST["login"])) {

    $username = trim($_POST["username"]);
    $password = $_POST["password"];

    $stmt = $db->prepare(
        "SELECT * FROM users
         WHERE username = ?"
    );

    $stmt->execute([$username]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (
        $user &&
        password_verify(
            $password,
            $user["password"]
        )
    ) {

        $_SESSION["user_id"] = $user["id"];
        $_SESSION["username"] = $user["username"];

        header("Location: account.php");
        exit;

    } else {

        $message = "Wrong username or password.";
    }
}


/* =========================
   NORMAL PASSWORD CHANGE
   ========================= */

if (
    isset($_SESSION["user_id"]) &&
    isset($_POST["change_password"])
) {


    $new_password = $_POST["new_password"];

    if ($new_password !== "") {

        $hash = password_hash(
            $new_password,
            PASSWORD_DEFAULT
        );

        $stmt = $db->prepare(
            "UPDATE users
             SET password = ?
             WHERE id = ?"
        );

        $stmt->execute([
            $hash,
            $_SESSION["user_id"]
        ]);

        $message = "Password changed successfully.";

        // IMPORTANT:
        // We DO NOT destroy the session here.
        // User stays logged in.

    } else {

        $message = "Enter a new password.";
    }
}

?>

<!DOCTYPE html>
<html>

<body>

<?php


/* =========================
   USER IS LOGGED IN
   ========================= */

if (isset($_SESSION["user_id"])) {
$_SESSION["csrf_token"] ??= bin2hex(random_bytes(32));
?>

<h1>
    Welcome
    <?php
    echo htmlspecialchars(
        $_SESSION["username"],
        ENT_QUOTES,
        "UTF-8"
    );
    ?>
</h1>


<?php

if ($message !== "") {

    echo "<p><strong>" .
         htmlspecialchars(
             $message,
             ENT_QUOTES,
             "UTF-8"
         ) .
         "</strong></p>";
}

?>


<h2>Change My Password</h2>

<form action="change-password.php" method="POST">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
    Username:
    <input type="text" name="username"
           value="<?= htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8') ?>"
           readonly>

    <br><br>

    New Password:
    <input type="password" name="new_password">

    <br><br>

    <button type="submit">
        Change Password
    </button>

</form>


<br>

<a href="logout.php">
    Logout
</a>





<?php

}


/* =========================
   USER IS NOT LOGGED IN
   ========================= */

else {

?>

<h1>Account Page</h1>


<?php

if ($message !== "") {

    echo "<p><strong>" .
         htmlspecialchars(
             $message,
             ENT_QUOTES,
             "UTF-8"
         ) .
         "</strong></p>";
}

?>


<h2>Create Account</h2>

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

    <button
        type="submit"
        name="register"
    >
        Create Account
    </button>

</form>


<hr>


<h2>Login</h2>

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

    <button
        type="submit"
        name="login"
    >
        Login
    </button>

</form>


<?php

}

?>

</body>
</html>
