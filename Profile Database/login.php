<?php
require_once "db.php";
// session_start();

$salt = 'XyZzy12*_';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $pass = trim($_POST['pass']);

    if (empty($email) || empty($pass)) {
        $_SESSION['error'] = "Both fields must be filled out";
        header("Location: login.php");
        exit();
    }

    if (strpos($email, '@') === false) {
        $_SESSION['error'] = "Email address must contain @";
        header("Location: login.php");
        exit();
    }

    $check = hash('md5', $salt . $pass);
    $stmt = $pdo->prepare("SELECT user_id, name FROM users WHERE email = :em AND password = :pw");
    $stmt->execute([':em' => $email, ':pw' => $check]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($row !== false) {
        $_SESSION['name'] = $row['name'];
        $_SESSION['user_id'] = $row['user_id'];
        header("Location: index.php");
        exit();
    } else {
        $_SESSION['error'] = "Incorrect email or password";
        header("Location: login.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Your Name - Login</title>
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
    <h2 class="text-center mb-4"><i class="fas fa-sign-in-alt form-icon"></i>Login</h2>
    <?php
    if (isset($_SESSION['error'])) {
        echo '<div class="alert alert-danger">' . htmlentities($_SESSION['error']) . '</div>';
        unset($_SESSION['error']);
    }
    ?>
    <form method="post">
        <label><i class="fas fa-envelope form-icon"></i>Email</label>
        <input type="text" name="email" id="id_email" class="form-control" placeholder="Enter your email">

        <label><i class="fas fa-lock form-icon"></i>Password</label>
        <input type="password" name="pass" id="id_1723" class="form-control" placeholder="Enter your password">

        <button type="submit" onclick="return doValidate();" class="btn btn-primary w-100">
            <i class="fas fa-sign-in-alt"></i> Log In
        </button>
    </form>
    <p class="mt-3 text-center">
        Don't have an account? <a href="register.php">Register here</a>
    </p>
</div>

<script>
function doValidate() {
    const email = document.getElementById('id_email').value.trim();
    const pw = document.getElementById('id_1723').value.trim();

    if (email === "" || pw === "") {
        alert("Both fields must be filled out");
        return false;
    }

    if (!email.includes('@')) {
        alert("Email address must contain @");
        return false;
    }

    return true;
}
</script>
</body>
</html>