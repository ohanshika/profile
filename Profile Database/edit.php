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
    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $email = trim($_POST['email']);
    $headline = trim($_POST['headline']);
    $summary = trim($_POST['summary']);

    // Validation
    if (empty($first_name) || empty($last_name) || empty($email) || empty($headline) || empty($summary)) {
        $_SESSION['error'] = "All fields are required";
        header("Location: edit.php?profile_id=" . $_POST['profile_id']);
        exit();
    }

    if (strpos($email, '@') === false) {
        $_SESSION['error'] = "Email address must contain @";
        header("Location: edit.php?profile_id=" . $_POST['profile_id']);
        exit();
    }

    // Update profile
    $stmt = $pdo->prepare("UPDATE Profile SET first_name = :fn, last_name = :ln, email = :em, headline = :he, summary = :su WHERE profile_id = :pid");
    $stmt->execute([
        ':fn' => htmlentities($first_name),
        ':ln' => htmlentities($last_name),
        ':em' => htmlentities($email),
        ':he' => htmlentities($headline),
        ':su' => htmlentities($summary),
        ':pid' => $profile_id
    ]);
    $_SESSION['success'] = "Profile updated";
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head><title>Your Name - Edit Profile</title></head>
<body>
<h1>Edit Profile</h1>
<?php
if (isset($_SESSION['error'])) {
    echo '<p style="color:red">' . htmlentities($_SESSION['error']) . '</p>';
    unset($_SESSION['error']);
}
?>
<form method="post" onsubmit="return validateForm();">
    <input type="hidden" name="profile_id" value="<?= $profile_id ?>">
    First Name: <input type="text" name="first_name" id="first_name" value="<?= htmlentities($row['first_name']) ?>"><br/>
    Last Name: <input type="text" name="last_name" id="last_name" value="<?= htmlentities($row['last_name']) ?>"><br/>
    Email: <input type="text" name="email" id="email" value="<?= htmlentities($row['email']) ?>"><br/>
    Headline: <input type="text" name="headline" id="headline" value="<?= htmlentities($row['headline']) ?>"><br/>
    Summary:<br/>
    <textarea name="summary" id="summary" rows="6" cols="40"><?= htmlentities($row['summary']) ?></textarea><br/>
    <input type="submit" value="Save">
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