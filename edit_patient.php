<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id']) || ($_SESSION['role'] != 'admin' && $_SESSION['role'] != 'doctor')) {
    header('Location: index.php');
    exit;
}

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM patients WHERE id = ?");
$stmt->execute([$id]);
$patient = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = $_POST['full_name'];
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $address = $_POST['address'];
    $phone = $_POST['phone'];

    $updateStmt = $pdo->prepare("UPDATE patients SET full_name = ?, age = ?, gender = ?, address = ?, phone = ? WHERE id = ?");
    $updateStmt->execute([$full_name, $age, $gender, $address, $phone, $id]);
    header('Location: view_patients.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Patient</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Edit Patient</h2>
        <form method="POST">
            <input type="text" name="full_name" value="<?php echo $patient['full_name']; ?>" required>
            <input type="number" name="age" value="<?php echo $patient['age']; ?>" required>
            <select name="gender" required>
                <option value="male" <?php if ($patient['gender'] == 'male') echo 'selected'; ?>>Male</option>
                <option value="female" <?php if ($patient['gender'] == 'female') echo 'selected'; ?>>Female</option>
                <option value="other" <?php if ($patient['gender'] == 'other') echo 'selected'; ?>>Other</option>
            </select>
            <textarea name="address"><?php echo $patient['address']; ?></textarea>
            <input type="text" name="phone" value="<?php echo $patient['phone']; ?>">
            <button type="submit">Update</button>
        </form>
        <a href="view_patients.php">Back</a>
    </div>
</body>
</html>