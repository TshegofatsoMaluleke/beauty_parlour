<?php

session_start();

require_once "config.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: login.php");
    exit();
}

$email = trim($_POST["email"] ?? "");
$password = $_POST["password"] ?? "";
$remember = isset($_POST["remember"]);

/*
|--------------------------------------------------------------------------
| Validate missing fields
|--------------------------------------------------------------------------
*/

if (empty($email) || empty($password)) {

    header("Location: login.php?error=" .
        urlencode("Please enter both your email and password."));
    exit();
}

/*
|--------------------------------------------------------------------------
| Find user
|--------------------------------------------------------------------------
*/

$sql = "SELECT id, name, email, password FROM users WHERE email = ?";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    header("Location: login.php?error=" .
        urlencode("A database error occurred. Please try again."));
    exit();
}

$stmt->bind_param("s", $email);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows === 1) {

    $user = $result->fetch_assoc();

    /*
    |--------------------------------------------------------------------------
    | Verify hashed password
    |--------------------------------------------------------------------------
    */

    if (password_verify($password, $user["password"])) {

        // Regenerate session ID for security
        session_regenerate_id(true);

        $_SESSION["user_id"] = $user["id"];
        $_SESSION["user_name"] = $user["name"];
        $_SESSION["user_email"] = $user["email"];

        /*
        |--------------------------------------------------------------------------
        | Remember Me cookie
        |--------------------------------------------------------------------------
        */

        if ($remember) {

            setcookie(
                "remember_email",
                $email,
                time() + (7 * 24 * 60 * 60),
                "/",
                "",
                false,
                true
            );

        } else {

            setcookie(
                "remember_email",
                "",
                time() - 3600,
                "/"
            );
        }

        header("Location: dashboard.php");
        exit();

    } else {

        header("Location: login.php?error=" .
            urlencode("Incorrect email or password."));
        exit();
    }

} else {

    header("Location: login.php?error=" .
        urlencode("Incorrect email or password."));
    exit();
}

$stmt->close();
$conn->close();

?>
