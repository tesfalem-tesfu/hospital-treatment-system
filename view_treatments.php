<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$patient_id = $_GET['patient_id'];

// Restrict patients to view only their own
if ($_SESSION['role'] == 'patient' && $patient_id != $_SESSION['user_id']) {  // Assuming patient_id in treatments links to patients.id, but for patient role, use user_id
    die("Access denied.");
}

$stmt = $pdo->prepare("SELECT t.*, u.username AS doctor_name FROM treatments t JOIN users u ON t.doctor_id = u.id WHERE patient_id = ?");
$stmt->execute([$patient_id]);
$treatments = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Treatments</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Treatments for Patient ID: <?php echo $patient_id; ?></h2>
        <table>
            <tr><th>ID</th><th>Doctor</th><th>Diagnosis</th><th>Prescription</th><th>Date</th><th>Notes</th></tr>
            <?php foreach ($treatments as $t): ?>
                <tr>
                    <td><?php echo $t['id']; ?></td>
                    <td><?php echo $t['doctor_name']; ?></td>
                    <td><?php echo $t['diagnosis']; ?></td>
                    <td><?php echo $t['prescription']; ?></td>
                    <td><?php echo $t['treatment_date']; ?></td>
                    <td><?php echo $t['notes']; ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
        <a href="dashboard.php">Back to Dashboard</a>
    </div>
</body>
</html>