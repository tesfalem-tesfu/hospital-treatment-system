<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$role = $_SESSION['role'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Welcome to Dashboard</h1>
        <p>Role: <?php echo ucfirst($role); ?></p>
        <a href="logout.php">Logout</a>
        <hr>
        <?php if ($role == 'admin' || $role == 'doctor'): ?>
            <a href="add_patient.php">Add Patient</a> |
            <a href="view_patients.php">View Patients</a>
        <?php endif; ?>
        <?php if ($role == 'doctor'): ?>
            | <a href="add_treatment.php">Add Treatment</a>
        <?php endif; ?>
        <?php if ($role == 'patient'): ?>
            <a href="view_treatments.php?patient_id=<?php echo $_SESSION['user_id']; ?>">View My Treatments</a>
        <?php endif; ?>
    </div>
</body>
</html>