<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'doctor') {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $patient_id = $_POST['patient_id'];
    $doctor_id = $_SESSION['user_id'];
    $diagnosis = $_POST['diagnosis'];
    $prescription = $_POST['prescription'];
    $treatment_date = $_POST['treatment_date'];
    $notes = $_POST['notes'];

    $stmt = $pdo->prepare("INSERT INTO treatments (patient_id, doctor_id, diagnosis, prescription, treatment_date, notes) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$patient_id, $doctor_id, $diagnosis, $prescription, $treatment_date, $notes]);
    header('Location: view_patients.php');
    exit;
}

// Fetch patients
$stmt = $pdo->query("SELECT id, full_name FROM patients");
$patients = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Treatment</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Add Treatment</h2>
        <form method="POST">
            <select name="patient_id" required>
                <option value="">Select Patient</option>
                <?php foreach ($patients as $p): ?>
                    <option value="<?php echo $p['id']; ?>"><?php echo $p['full_name']; ?></option>
                <?php endforeach; ?>
            </select>
            <textarea name="diagnosis" placeholder="Diagnosis" required></textarea>
            <textarea name="prescription" placeholder="Prescription"></textarea>
            <input type="date" name="treatment_date" required>
            <textarea name="notes" placeholder="Notes"></textarea>
            <button type="submit">Add Treatment</button>
        </form>
        <a href="dashboard.php">Back to Dashboard</a>
    </div>
</body>
</html>