<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id']) || ($_SESSION['role'] != 'admin' && $_SESSION['role'] != 'doctor')) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_POST['user_id'];  // Assuming patient is already registered as user
    $full_name = $_POST['full_name'];
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $address = $_POST['address'];
    $phone = $_POST['phone'];

    $stmt = $pdo->prepare("INSERT INTO patients (user_id, full_name, age, gender, address, phone) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$user_id, $full_name, $age, $gender, $address, $phone]);
    header('Location: view_patients.php');
    exit;
}

// Fetch registered patients (users with role 'patient')
$stmt = $pdo->prepare("SELECT id, username FROM users WHERE role = 'patient'");
$stmt->execute();
$patients = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Patient</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Add Patient</h2>
        <form method="POST">
            <select name="user_id" required>
                <option value="">Select Patient User</option>
                <?php foreach ($patients as $p): ?>
                    <option value="<?php echo $p['id']; ?>"><?php echo $p['username']; ?></option>
                <?php endforeach; ?>
            </select>
            <input type="text" name="full_name" placeholder="Full Name" required>
            <input type="number" name="age" placeholder="Age" required>
            <select name="gender" required>
                <option value="male">Male</option>
                <option value="female">Female</option>
                <option value="other">Other</option>
            </select>
            <textarea name="address" placeholder="Address"></textarea>
            <input type="text" name="phone" placeholder="Phone">
            <button type="submit">Add Patient</button>
        </form>
        <a href="dashboard.php">Back to Dashboard</a>
    </div>
</body>
</html>