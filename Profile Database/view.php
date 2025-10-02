<?php
require_once "db.php";
$stmt = $pdo->prepare("SELECT * FROM Profile WHERE profile_id = :pid");
$stmt->execute([':pid' => $_GET['profile_id']]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$row) {
    die("Profile not found");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Your Name - View Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #c3ecb2, #7ddaff);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .card {
            background-color: #ffffff;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
            padding: 2rem;
            max-width: 500px;
            width: 100%;
        }
        .card h3 {
            text-align: center;
            margin-bottom: 1.5rem;
            color: #333;
        }
        .profile-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 1rem;
            font-size: 1rem;
        }
        .label {
            font-weight: 600;
            color: #444;
        }
        .value {
            color: #555;
            text-align: right;
        }
        .btn-back {
            display: block;
            margin: 2rem auto 0;
            text-align: center;
        }
    </style>
</head>
<body>
<div class="card">
    <h3><i class="fas fa-id-card"></i> Profile Details</h3>

    <div class="profile-item">
        <div class="label"><i class="fas fa-user"></i> Name:</div>
        <div class="value"><?= htmlentities($row['first_name'] . ' ' . $row['last_name']) ?></div>
    </div>

    <div class="profile-item">
        <div class="label"><i class="fas fa-envelope"></i> Email:</div>
        <div class="value"><?= htmlentities($row['email']) ?></div>
    </div>

    <div class="profile-item">
        <div class="label"><i class="fas fa-briefcase"></i> Headline:</div>
        <div class="value"><?= htmlentities($row['headline']) ?></div>
    </div>

    <div class="profile-item">
        <div class="label"><i class="fas fa-align-left"></i> Summary:</div>
        <div class="value"><?= htmlentities($row['summary']) ?></div>
    </div>

    <div class="btn-back text-center">
        <a href="index.php" class="btn btn-outline-primary">
            <i class="fas fa-arrow-left"></i> Back to List
        </a>
    </div>
</div>
</body>
</html>