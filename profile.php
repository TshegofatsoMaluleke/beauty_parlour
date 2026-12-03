<?php

session_start();

require_once "config.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION["user_id"];

$message = "";
$error = "";

/*
|--------------------------------------------------------------------------
| Process profile update
|--------------------------------------------------------------------------
*/

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");

    if (empty($name) || empty($email)) {

        $error = "Name and email are required.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "Please enter a valid email address.";

    } else {

        $sql = "UPDATE users
                SET name = ?, email = ?, phone = ?
                WHERE id = ?";

        $stmt = $conn->prepare($sql);

        if ($stmt) {

            $stmt->bind_param(
                "sssi",
                $name,
                $email,
                $phone,
                $user_id
            );

            if ($stmt->execute()) {

                $_SESSION["user_name"] = $name;
                $_SESSION["user_email"] = $email;

                $message = "Profile updated successfully.";

            } else {

                $error = "Unable to update your profile.";
            }

            $stmt->close();

        } else {

            $error = "Database error. Please try again.";
        }
    }
}

/*
|--------------------------------------------------------------------------
| Retrieve current profile
|--------------------------------------------------------------------------
*/

$sql = "SELECT name, email, phone
        FROM users
        WHERE id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result();
$user = $result->fetch_assoc();

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Update Profile</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

    <h1>Update My Profile</h1>

    <?php if ($message): ?>
        <div class="success">
            <?= htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="error">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <form method="POST">

        <label>Full Name</label>

        <input
            type="text"
            name="name"
            value="<?= htmlspecialchars($user["name"]) ?>"
        >

        <label>Email Address</label>

        <input
            type="email"
            name="email"
            value="<?= htmlspecialchars($user["email"]) ?>"
        >

        <label>Phone Number</label>

        <input
            type="text"
            name="phone"
            value="<?= htmlspecialchars($user["phone"] ?? "") ?>"
        >

        <button type="submit">
            Update Profile
        </button>

    </form>

    <p>
        <a href="dashboard.php">Back to Appointments</a>
    </p>

</div>

</body>
</html>

<?php
$stmt->close();
$conn->close();
?>
