<?php

session_start();

require_once "config.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION["user_id"];

if (!isset($_GET["id"]) && !isset($_POST["id"])) {
    header("Location: dashboard.php");
    exit();
}

$appointment_id = isset($_POST["id"])
    ? (int) $_POST["id"]
    : (int) $_GET["id"];

/*
|--------------------------------------------------------------------------
| Process update
|--------------------------------------------------------------------------
*/

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $date = trim($_POST["appointment_date"] ?? "");
    $time = trim($_POST["appointment_time"] ?? "");
    $service = trim($_POST["service"] ?? "");

    if (empty($date) || empty($time) || empty($service)) {

        $error = "Please complete all appointment fields.";

    } else {

        $sql = "UPDATE appointments
                SET appointment_date = ?,
                    appointment_time = ?,
                    service = ?
                WHERE id = ?
                AND user_id = ?
                AND status = 'Booked'";

        $stmt = $conn->prepare($sql);

        if ($stmt) {

            $stmt->bind_param(
                "sssii",
                $date,
                $time,
                $service,
                $appointment_id,
                $user_id
            );

            if ($stmt->execute() && $stmt->affected_rows >= 0) {

                header("Location: dashboard.php?message=" .
                    urlencode("Appointment updated successfully."));
                exit();

            } else {

                $error = "The appointment could not be updated.";
            }

            $stmt->close();

        } else {

            $error = "Database error. Please try again.";
        }
    }
}

/*
|--------------------------------------------------------------------------
| Get appointment
|--------------------------------------------------------------------------
*/

$sql = "SELECT id, appointment_date, appointment_time, service
        FROM appointments
        WHERE id = ?
        AND user_id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $appointment_id, $user_id);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    die("Appointment not found.");
}

$appointment = $result->fetch_assoc();

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Update Appointment</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

    <h1>Update Appointment</h1>

    <?php if (isset($error)): ?>
        <div class="error">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <form method="POST">

        <input
            type="hidden"
            name="id"
            value="<?= $appointment["id"] ?>"
        >

        <label>Appointment Date</label>

        <input
            type="date"
            name="appointment_date"
            value="<?= htmlspecialchars($appointment["appointment_date"]) ?>"
        >

        <label>Appointment Time</label>

        <input
            type="time"
            name="appointment_time"
            value="<?= htmlspecialchars($appointment["appointment_time"]) ?>"
        >

        <label>Service</label>

        <select name="service">

            <option value="Hair Styling"
                <?= $appointment["service"] === "Hair Styling" ? "selected" : "" ?>>
                Hair Styling
            </option>

            <option value="Manicure"
                <?= $appointment["service"] === "Manicure" ? "selected" : "" ?>>
                Manicure
            </option>

            <option value="Pedicure"
                <?= $appointment["service"] === "Pedicure" ? "selected" : "" ?>>
                Pedicure
            </option>

            <option value="Facial"
                <?= $appointment["service"] === "Facial" ? "selected" : "" ?>>
                Facial
            </option>

        </select>

        <button type="submit">Update Appointment</button>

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
