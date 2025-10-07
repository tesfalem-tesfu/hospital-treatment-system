<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id']) || ($_SESSION['role'] != 'admin' && $_SESSION['role'] != 'doctor')) {
    header('Location: index.php');
    exit;
}

// Delete patient
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM patients WHERE id = ?");
    $stmt->execute([$id]);
    header('Location: view_patients.php');
    exit;
}

$stmt = $pdo->query("SELECT p.*, u.username FROM patients p JOIN users u ON p.user_id = u.id");
$patients = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Patients</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Patients List</h2>
        <table>
            <tr><th>ID</th><th>Username</th><th>Name</th><th>Age</th><th>Gender</th><th>Phone</th><th>Actions</th></tr>
            <?php foreach ($patients as $p): ?>
                <tr>
                    <td><?php echo $p['id']; ?></td>
                    <td><?php echo $p['username']; ?></td>
                    <td><?php echo $p['full_name']; ?></td>
                    <td><?php echo $p['age']; ?></td>
                    <td><?php echo $p['gender']; ?></td>
                    <td><?php echo $p['phone']; ?></td>
                    <td>
                        <a href="edit_patient.php?id=<?php echo $p['id']; ?>">Edit</a> |
                        <a href="view_patients.php?delete=<?php echo $p['id']; ?>" onclick="return confirm('Are you sure?');">Delete</a> |
                        <a href="view_treatments.php?patient_id=<?php echo $p['id']; ?>">Treatments</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
        <a href="dashboard.php">Back to Dashboard</a>
    </div>
</body>
</html>