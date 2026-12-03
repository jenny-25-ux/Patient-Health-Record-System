<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if (!isset($_GET['id'])) {
    die("Patient ID not provided.");
}

$id = (int) $_GET['id'];

// Retrieve the selected patient's record
$sql = "SELECT * FROM patients WHERE id = ? AND user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $id, $user_id);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    die("Patient record not found.");
}

$patient = $result->fetch_assoc();
$stmt->close();

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $full_name = trim($_POST['full_name']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);
    $diagnosis = trim($_POST['diagnosis']);
    $treatment = trim($_POST['treatment']);
    $allergies = trim($_POST['allergies']);

    $sql = "UPDATE patients
            SET full_name = ?, phone = ?, address = ?,
                diagnosis = ?, treatment = ?, allergies = ?
            WHERE id = ? AND user_id = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "ssssssii",
        $full_name,
        $phone,
        $address,
        $diagnosis,
        $treatment,
        $allergies,
        $id,
        $user_id
    );

    if ($stmt->execute()) {
        header("Location: view_patients.php");
        exit();
    } else {
        $message = "Error updating patient record.";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Patient Record</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h2>Edit Patient Record</h2>

    <p><?php echo htmlspecialchars($message); ?></p>

    <form method="POST">

        <label>Full Name:</label><br>
        <input type="text" name="full_name"
        value="<?php echo htmlspecialchars($patient['full_name']); ?>" required>
        <br><br>

        <label>Phone:</label><br>
        <input type="text" name="phone"
        value="<?php echo htmlspecialchars($patient['phone'] ?? ''); ?>">
        <br><br>

        <label>Address:</label><br>
        <input type="text" name="address"
        value="<?php echo htmlspecialchars($patient['address'] ?? ''); ?>">
        <br><br>

        <label>Diagnosis:</label><br>
        <textarea name="diagnosis" required><?php echo htmlspecialchars($patient['diagnosis']); ?></textarea>
        <br><br>

        <label>Treatment:</label><br>
        <textarea name="treatment"><?php echo htmlspecialchars($patient['treatment'] ?? ''); ?></textarea>
        <br><br>

        <label>Allergies:</label><br>
        <textarea name="allergies"><?php echo htmlspecialchars($patient['allergies'] ?? ''); ?></textarea>
        <br><br>

        <button type="submit">Update Patient Record</button>

    </form>

    <br>
    <a href="view_patients.php">Back to Patient Records</a>

</body>
</html>