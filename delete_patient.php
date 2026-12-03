<?php
session_start();
include 'db.php';

// Check whether user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Only allow deletion through POST
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['id'])) {

    $id = (int) $_POST['id'];

    $sql = "DELETE FROM patients WHERE id = ? AND user_id = ?";
    $stmt = $conn->prepare($sql);

    $stmt->bind_param("ii", $id, $user_id);

    if ($stmt->execute() && $stmt->affected_rows > 0) {
        header("Location: view_patients.php?message=deleted");
        exit();
    } else {
        echo "Patient record not found or could not be deleted.";
    }

    $stmt->close();

} else {
    echo "Invalid request.";
}

$conn->close();
?>