<?php
session_start();
include 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT * FROM patients WHERE user_id = ? ORDER BY record_date DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Patient Records</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h2>Patient Records</h2>

    <?php if ($result->num_rows > 0): ?>

        <table border="1" cellpadding="10">
            <tr>
                <th>Patient Number</th>
                <th>Full Name</th>
                <th>Date of Birth</th>
                <th>Gender</th>
                <th>Phone</th>
                <th>Diagnosis</th>
                <th>Treatment</th>
                <th>Record Date</th>
                <th>Actions</th>
            </tr>

            <?php while ($patient = $result->fetch_assoc()): ?>

                <tr>
                    <td><?php echo htmlspecialchars($patient['patient_number']); ?></td>
                    <td><?php echo htmlspecialchars($patient['full_name']); ?></td>
                    <td><?php echo htmlspecialchars($patient['date_of_birth']); ?></td>
                    <td><?php echo htmlspecialchars($patient['gender']); ?></td>
                    <td><?php echo htmlspecialchars($patient['phone'] ?? ''); ?></td>
                    <td><?php echo htmlspecialchars($patient['diagnosis']); ?></td>
                    <td><?php echo htmlspecialchars($patient['treatment'] ?? ''); ?></td>
                    <td><?php echo htmlspecialchars($patient['record_date']); ?></td>
                    <td> <a href="edit_patient.php?id=<?php echo $patient['id']; ?>">Edit</a><br>
                    <li>
                      <form method="POST" action="delete_patient.php"
                          style="display:inline;"
                          onsubmit="return confirm('Are you sure you want to delete this patient record?');">

                         <input type="hidden" name="id"
                          value="<?php echo $patient['id']; ?>">
                          <br>

                         <button type="submit">Delete</button>

                     </form>
                    </li>
                 </td>
                </tr>

            <?php endwhile; ?>

        </table>

    <?php else: ?>

        <p>No patient records found.</p>

    <?php endif; ?>

    <br>
    <a href="add_patient.php">Add Another Patient</a>

</body>
</html>

<?php
$stmt->close();
$conn->close();
?>