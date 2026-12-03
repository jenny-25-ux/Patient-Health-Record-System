<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$search = "";
$result = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $search = trim($_POST['search']);

    $sql = "SELECT * FROM patients
            WHERE user_id = ?
            AND (full_name LIKE ? OR patient_number LIKE ?)";

    $stmt = $conn->prepare($sql);

    $search_term = "%" . $search . "%";

    $stmt->bind_param(
        "iss",
        $_SESSION['user_id'],
        $search_term,
        $search_term
    );

    $stmt->execute();
    $result = $stmt->get_result();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Search Patient</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h2>Search Patient Records</h2>

    <form method="POST">

        <label>Enter Patient Name or Patient Number:</label><br>

        <input type="text" name="search"
               value="<?php echo htmlspecialchars($search); ?>"
               required>

        <button type="submit">Search</button>

    </form>

    <br>

    <?php if ($result !== null): ?>

        <h3>Search Results</h3>

        <?php if ($result->num_rows > 0): ?>

            <table border="1" cellpadding="10">

                <tr>
                    <th>Patient Number</th>
                    <th>Full Name</th>
                    <th>Gender</th>
                    <th>Diagnosis</th>
                    <th>Phone</th>
                </tr>

                <?php while ($patient = $result->fetch_assoc()): ?>

                    <tr>
                        <td><?php echo htmlspecialchars($patient['patient_number']); ?></td>
                        <td><?php echo htmlspecialchars($patient['full_name']); ?></td>
                        <td><?php echo htmlspecialchars($patient['gender']); ?></td>
                        <td><?php echo htmlspecialchars($patient['diagnosis']); ?></td>
                        <td><?php echo htmlspecialchars($patient['phone'] ?? ''); ?></td>
                    </tr>

                <?php endwhile; ?>

            </table>

        <?php else: ?>

            <p>No matching patient found.</p>

        <?php endif; ?>

    <?php endif; ?>

    <br>
    <a href="view_patients.php">Back to Patient Records</a>

</body>
</html>

<?php
if (isset($stmt)) {
    $stmt->close();
}
?>