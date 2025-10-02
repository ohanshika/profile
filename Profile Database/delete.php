<?php
require_once "db.php";
if (!isset($_SESSION['user_id'])) {
    die("Not logged in");
}

$profile_id = $_GET['profile_id'] ?? null;
if (!$profile_id) {
    die("Missing profile ID");
}

// Check ownership
$stmt = $pdo->prepare("SELECT * FROM Profile WHERE profile_id = :pid AND user_id = :uid");
$stmt->execute([':pid' => $profile_id, ':uid' => $_SESSION['user_id']]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$row) {
    die("Access denied");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $stmt = $pdo->prepare("DELETE FROM Profile WHERE profile_id = :pid");
    $stmt->execute([':pid' => $profile_id]);
    $_SESSION['success'] = "Profile deleted";
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head><title>Your Name - Delete Profile</title></head>
<body>
<h1>Confirm Delete</h1>
<p>Are you sure you want to delete <?= htmlentities($row['first_name'] . ' ' . $row['last_name']) ?>?</p>
<form method="post">
    <input type="submit" value="Delete">
    <a href="index.php">Cancel</a>
</form>
</body>
</html>