<?php
require_once "db.php";
?>
<!DOCTYPE html>
<html>
<head>
    <title>Your Name - Profile Database</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: #f0f4f8;
            font-family: 'Segoe UI', sans-serif;
        }
        .container {
            margin-top: 50px;
        }
        .table th, .table td {
            vertical-align: middle;
        }
        .btn-sm {
            margin-right: 5px;
        }
        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="top-bar">
        <h2>Resume Registry</h2>
        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="add.php" class="btn btn-success">
                <i class="fas fa-plus"></i> Add New Entry
            </a>
        <?php endif; ?>
    </div>

    <?php
    if (isset($_SESSION['success'])) {
        echo '<div class="alert alert-success">' . htmlentities($_SESSION['success']) . '</div>';
        unset($_SESSION['success']);
    }
    if (isset($_SESSION['name'])) {
        echo '<p class="text-end">Welcome, <strong>' . htmlentities($_SESSION['name']) . '</strong> | <a href="logout.php">Logout</a></p>';
    } else {
        echo '<p class="text-end"><a href="login.php">Log in</a> | <a href="register.php">Register</a></p>';
    }
    ?>

    <table class="table table-bordered table-hover">
        <thead class="table-dark">
            <tr>
                <th>Name</th>
                <th>Headline</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $stmt = $pdo->query("SELECT profile_id, first_name, last_name, headline, user_id FROM Profile");
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            echo "<tr>";
            echo "<td>" . htmlentities($row['first_name'] . ' ' . $row['last_name']) . "</td>";
            echo "<td>" . htmlentities($row['headline']) . "</td>";
            echo "<td>";
            echo '<a href="view.php?profile_id=' . $row['profile_id'] . '" class="btn btn-outline-primary btn-sm"><i class="fas fa-eye"></i> View</a>';
            if (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $row['user_id']) {
                echo '<a href="edit.php?profile_id=' . $row['profile_id'] . '" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i> Edit</a>';
                echo '<a href="delete.php?profile_id=' . $row['profile_id'] . '" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i> Delete</a>';
            }
            echo "</td>";
            echo "</tr>";
        }
        ?>
        </tbody>
    </table>
</div>
</body>
</html>