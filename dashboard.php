<?php

session_start();

require_once "config.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php?error=" . urlencode("Please log in first."));
    exit();
}

$user_id = $_SESSION["user_id"];

$sql = "SELECT id, appointment_date, appointment_time, service, status
        FROM appointments
        WHERE user_id = ?
        ORDER BY appointment_date, appointment_time";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Appointments</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container wide">

    <h1>Welcome, <?= htmlspecialchars($_SESSION["user_name"]) ?></h1>

    <nav>
        <a href="dashboard.php">View Appointments</a>
        <a href="profile.php">Update Profile</a>
        <a href="logout.php">Logout</a>
    </nav>

    <h2>My Appointments</h2>

    <?php if ($result->num_rows > 0): ?>

        <table>

            <tr>
                <th>Date</th>
                <th>Time</th>
                <th>Service</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>

            <?php while ($appointment = $result->fetch_assoc()): ?>

                <tr>

                    <td>
                        <?= htmlspecialchars($appointment["appointment_date"]) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($appointment["appointment_time"]) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($appointment["service"]) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($appointment["status"]) ?>
                    </td>

                    <td>

                        <?php if ($appointment["status"] === "Booked"): ?>

                            <a class="button"
                               href="update_appointment.php?id=<?= $appointment["id"] ?>">
                                Update
                            </a>

                            <a class="button danger"
                               href="cancel_appointment.php?id=<?= $appointment["id"] ?>"
                               onclick="return confirm('Are you sure you want to cancel this appointment?');">
                                Cancel
                            </a>

                        <?php else: ?>

                            <span>Cancelled</span>

                        <?php endif; ?>

                    </td>

                </tr>

            <?php endwhile; ?>

        </table>

    <?php else: ?>

        <p>You currently have no appointments.</p>

    <?php endif; ?>

</div>

</body>
</html>

<?php
$stmt->close();
$conn->close();
?>
