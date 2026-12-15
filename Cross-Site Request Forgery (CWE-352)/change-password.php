<?php

session_start();
require "db.php";


/* =========================
   1. CHECK LOGIN SESSION
   ========================= */

if (
    !isset($_SESSION["user_id"]) ||
    !isset($_SESSION["username"])
) {

    echo "<h2>Password NOT changed</h2>";
    echo "<p>You must be logged in first.</p>";
    echo "<a href='account.php'>Go to Login</a>";

    exit;
}


/* =========================
   2. CHECK FORM DATA
   ========================= */

if (
    !isset($_POST["username"]) ||
    !isset($_POST["new_password"])
) {

    echo "Username and password are required.";
    exit;
}


$username = trim($_POST["username"]);
$new_password = $_POST["new_password"];


/* =========================
   3. CHECK USERNAME
   ========================= */

if ($username !== $_SESSION["username"]) {

    echo "<h2>Password NOT changed</h2>";
    echo "<p>Username does not match the logged-in user.</p>";

    exit;
}


/* =========================
   4. CHECK PASSWORD
   ========================= */

if ($new_password === "") {

    echo "Password cannot be empty.";
    exit;
}


/* =========================
   5. HASH NEW PASSWORD
   ========================= */
   
   
if (
    !isset($_SESSION["csrf_token"]) ||
    !isset($_POST["csrf_token"]) ||
    !is_string($_POST["csrf_token"]) ||
    !hash_equals(
        $_SESSION["csrf_token"],
        $_POST["csrf_token"]
    )
) {
    http_response_code(403);
    exit("Invalid CSRF token.");
}

$hash = password_hash(
    $new_password,
    PASSWORD_DEFAULT
);


/* =========================
   6. GET USER FROM SESSION
   ========================= */

$user_id = $_SESSION["user_id"];


/* =========================
   7. UPDATE DATABASE
   ========================= */

$stmt = $db->prepare(
    "UPDATE users
     SET password = ?
     WHERE id = ?"
);

$stmt->execute([
    $hash,
    $user_id
]);


echo "<h2>Password changed successfully!</h2>";

echo "<p>User: " .
     htmlspecialchars(
         $_SESSION["username"],
         ENT_QUOTES,
         "UTF-8"
     ) .
     "</p>";

echo "<a href='account.php'>Back to Account</a>";

?>
