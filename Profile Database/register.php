<?php
require_once "db.php";
// session_start();

$salt = 'XyZzy12*_';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $pass = trim($_POST['password']);

    if (empty($name) || empty($email) || empty($pass)) {
        $_SESSION['error'] = "All fields are required";
        header("Location: register.php");
        exit();
    }

    if (strpos($email, '@') === false) {
        $_SESSION['error'] = "Email address must contain @";
        header("Location: register.php");
        exit();
    }

    $stmt = $pdo->prepare("SELECT user_id FROM users WHERE email = :em");
    $stmt->execute([':em' => $email]);
    if ($stmt->fetch()) {
        $_SESSION['error'] = "Email already registered";
        header("Location: register.php");
        exit();
    }

    $hashed = hash('md5', $salt . $pass);
    $stmt = $pdo->prepare("INSERT INTO users (name, email, password) VALUES (:nm, :em, :pw)");
    $stmt->execute([':nm' => $name, ':em' => $email, ':pw' => $hashed]);

    $_SESSION['success'] = "Registration successful. Please log in.";
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Your Name - Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background: linear-gradient(to right, #74ebd5, #ACB6E5);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .card {
            width: 100%;
            max-width: 400px;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.2);
            background-color: #fff;
        }
        .form-control {
            margin-bottom: 1rem;
        }
        .form-icon {
            margin-right: 8px;
            color: #007bff;
        }
    </style>
</head>
<body>
<div class="card">
    <h2 class="text-center mb-4"><i class="fas fa-user-plus form-icon"></i>Register</h2>
    <?php
    if (isset($_SESSION['error'])) {
        echo '<div class="alert alert-danger">' . htmlentities($_SESSION['error']) . '</div>';
        unset($_SESSION['error']);
    }
    ?>
    <form method="post">
        <label><i class="fas fa-user form-icon"></i>Name</label>
        <input type="text" name="name" class="form-control" placeholder="Enter your name">

        <label><i class="fas fa-envelope form-icon"></i>Email</label>
        <input type="text" name="email" class="form-control" placeholder="Enter your email">

        <label><i class="fas fa-lock form-icon"></i>Password</label>
        <input type="password" name="password" class="form-control" placeholder="Create a password">

        <button type="submit" class="btn btn-primary w-100"><i class="fas fa-user-plus"></i> Register</button>
    </form>
    <p class="mt-3 text-center">
        Already have an account? <a href="login.php">Log in</a>
    </p>
</div>
</body>
</html>