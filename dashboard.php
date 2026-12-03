<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$full_name = $_SESSION['full_name'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Patient Health Record Dashboard</title>
    <link rel="stylesheet" href="style.css">

</head>
<body>
 <div class="container">

    <h1>Patient Health Record Management System</h1>

    <h2>Welcome, <?php echo htmlspecialchars($full_name); ?>!</h2>

    <p>Manage patient information easily and efficiently.</p>

    <hr>

    <h3>Dashboard Menu</h3>
<div class="card">
    <h3>Patient Management</h3>

    <p><a href="add_patient.php">Add New Patient</a></p>

    <p><a href="view_patients.php">View Patient Records</a></p>

    <p><a href="search_patient.php">Search Patient</a></p>
</div>

<div class="card">
    <h3>Account Management</h3>

    <p><a href="logout.php">Logout</a></p>
 </div>

</body>
</html>