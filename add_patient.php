<?php
session_start();
include 'db.php';

// Ensure the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $patient_number = trim($_POST['patient_number']);
    $full_name = trim($_POST['full_name']);
    $date_of_birth = $_POST['date_of_birth'];
    $gender = $_POST['gender'];
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);
    $blood_group = $_POST['blood_group'];
    $allergies = trim($_POST['allergies']);
    $diagnosis = trim($_POST['diagnosis']);
    $treatment = trim($_POST['treatment']);
    $record_date = $_POST['record_date'];

    $sql = "INSERT INTO patients
    (user_id, patient_number, full_name, date_of_birth, gender, phone, address, blood_group, allergies, diagnosis, treatment, record_date)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "isssssssssss",
        $_SESSION['user_id'],
        $patient_number,
        $full_name,
        $date_of_birth,
        $gender,
        $phone,
        $address,
        $blood_group,
        $allergies,
        $diagnosis,
        $treatment,
        $record_date
    );

    if ($stmt->execute()) {
        $message = "Patient record added successfully!";
    } else {
        $message = "Error: " . $stmt->error;
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Patient Record</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container form-container">

    <h2>Add New Patient</h2>

    <p><?php echo htmlspecialchars($message); ?></p>

    <form method="POST">

        <label>Patient Number:</label><br>
        <input type="text" name="patient_number" required>
        <br><br>

        <label>Full Name:</label><br>
        <input type="text" name="full_name" required>
        <br><br>

        <label>Date of Birth:</label><br>
        <input type="date" name="date_of_birth" required>
        <br><br>

        <label>Gender:</label><br>
        <select name="gender" required>
            <option value="">Select Gender</option>
            <option value="Male">Male</option>
            <option value="Female">Female</option>
            <option value="Other">Other</option>
        </select>
        <br><br>

        <label>Phone:</label><br>
        <input type="text" name="phone">
        <br><br>

        <label>Address:</label><br>
        <input type="text" name="address">
        <br><br>

        <label>Blood Group:</label><br>
        <select name="blood_group">
            <option value="">Select Blood Group</option>
            <option value="A+">A+</option>
            <option value="A-">A-</option>
            <option value="B+">B+</option>
            <option value="B-">B-</option>
            <option value="AB+">AB+</option>
            <option value="AB-">AB-</option>
            <option value="O+">O+</option>
            <option value="O-">O-</option>
        </select>
        <br><br>

        <label>Allergies:</label><br>
        <textarea name="allergies"></textarea>
        <br><br>

        <label>Diagnosis:</label><br>
        <textarea name="diagnosis" required></textarea>
        <br><br>

        <label>Treatment:</label><br>
        <textarea name="treatment"></textarea>
        <br><br>

        <label>Record Date:</label><br>
        <input type="date" name="record_date" required>
        <br><br>

        <button type="submit">Save Patient Record</button>

    </form>
</div>

</body>
</html>