<?php
require_once "db.php";
if (!isset($_SESSION['user_id'])) {
    die("Not logged in");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Trim and validate input
    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $email = trim($_POST['email']);
    $headline = trim($_POST['headline']);
    $summary = trim($_POST['summary']);

    // Validation
    if (empty($first_name) || empty($last_name) || empty($email) || empty($headline) || empty($summary)) {
        $_SESSION['error'] = "All fields are required";
        header("Location: add.php");
        exit();
    }

    if (strpos($email, '@') === false) {
        $_SESSION['error'] = "Email address must contain @";
        header("Location: add.php");
        exit();
    }

    // Insert into database
    $stmt = $pdo->prepare('INSERT INTO Profile (user_id, first_name, last_name, email, headline, summary)
        VALUES (:uid, :fn, :ln, :em, :he, :su)');
    $stmt->execute([
        ':uid' => $_SESSION['user_id'],
        ':fn' => htmlentities($first_name),
        ':ln' => htmlentities($last_name),
        ':em' => htmlentities($email),
        ':he' => htmlentities($headline),
        ':su' => htmlentities($summary)
    ]);
    $_SESSION['success'] = "Profile added";
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head><title>Your Name - Add Profile</title></head>
<body>
<h1>Add Profile</h1>
<?php
if (isset($_SESSION['error'])) {
    echo '<p style="color:red">' . htmlentities($_SESSION['error']) . '</p>';
    unset($_SESSION['error']);
}
?>
<form method="post" onsubmit="return validateForm();">
    First Name: <input type="text" name="first_name" id="first_name"><br/>
    Last Name: <input type="text" name="last_name" id="last_name"><br/>
    Email: <input type="text" name="email" id="email"><br/>
    Headline: <input type="text" name="headline" id="headline"><br/>
    Summary:<br/>
    <textarea name="summary" id="summary" rows="6" cols="40"></textarea><br/>
    <input type="submit" value="Add">
</form>
<script>
function validateForm() {
    const fields = ['first_name', 'last_name', 'email', 'headline', 'summary'];
    for (let field of fields) {
        if (document.getElementById(field).value.trim() === '') {
            alert("All fields must be filled out.");
            return false;
        }
    }
    const email = document.getElementById('email').value.trim();
    if (!email.includes('@')) {
        alert("Email address must contain @");
        return false;
    }
    return true;
}
</script>
</body>
</html>