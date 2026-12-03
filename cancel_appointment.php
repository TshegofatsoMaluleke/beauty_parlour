<?php

session_start();

require_once "config.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET["id"]) || !is_numeric($_GET["id"])) {
    header("Location: dashboard.php?error=" .
        urlencode("Invalid appointment."));
    exit();
}

$appointment_id = (int) $_GET["id"];
$user_id = $_SESSION["user_id"];

/*
|--------------------------------------------------------------------------
| Cancel only the logged-in client's appointment
|--------------------------------------------------------------------------
*/

$sql = "UPDATE appointments
        SET status = 'Cancelled'
        WHERE id = ?
        AND user_id = ?
        AND status = 'Booked'";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    header("Location: dashboard.php?error=" .
        urlencode("Unable to process the cancellation."));
    exit();
}

$stmt->bind_param("ii", $appointment_id, $user_id);
$stmt->execute();

if ($stmt->affected_rows > 0) {

    header("Location: dashboard.php?message=" .
        urlencode("Appointment cancelled successfully."));

} else {

    header("Location: dashboard.php?error=" .
        urlencode("Appointment could not be cancelled."));
}

$stmt->close();
$conn->close();

exit();

?>
