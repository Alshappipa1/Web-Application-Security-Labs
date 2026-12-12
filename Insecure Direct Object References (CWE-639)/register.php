<?php

require "db-idor.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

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

            $message = "Account created successfully!";

        } catch (PDOException $e) {

            $message = "Username already exists.";
        }
    }
}

?>

<!DOCTYPE html>
<html>
<body>

<h1>Create Account</h1>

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
        Create Account
    </button>

</form>

<br>

<a href="login.php">
    Login
</a>

</body>
</html>
