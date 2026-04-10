<?php
include 'config.php';

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = $conn->real_escape_string($_POST['fullname']);
    $email = $conn->real_escape_string($_POST['email']);
    $phone = $conn->real_escape_string($_POST['phone']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    // Check if email already exists
    $check = "SELECT id FROM users WHERE email = '$email'";
    if ($conn->query($check)->num_rows > 0) {
        $error = "Email already registered!";
    } else {
        $sql = "INSERT INTO users (fullname, email, phone, password, role) VALUES ('$fullname', '$email', '$phone', '$password', '$role')";
        if ($conn->query($sql)) {
            $success = "Registration successful! You can now <a href='login.php' style='color:white; text-decoration:underline;'>Login</a>.";
        } else {
            $error = "Error: " . $conn->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | Elite Events</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>

<body class="auth-container" style="height: auto; padding: 4rem 1rem;">

    <div class="auth-card" style="max-width: 500px;">
        <h2 style="margin-bottom: 2rem; text-align: center; color: var(--primary);">Join Elite Events</h2>

        <?php if ($error): ?>
            <div
                style="background: rgba(239, 68, 68, 0.2); border: 1px solid #ef4444; color: #ef4444; padding: 1rem; border-radius: 10px; margin-bottom: 1.5rem; text-align: center;">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div
                style="background: rgba(34, 197, 94, 0.2); border: 1px solid #22c55e; color: #22c55e; padding: 1rem; border-radius: 10px; margin-bottom: 1.5rem; text-align: center;">
                <?php echo $success; ?>
            </div>
        <?php endif; ?>

        <form action="register.php" method="POST">
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="fullname" class="form-control" required placeholder="John Doe">
            </div>
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" class="form-control" required placeholder="name@example.com">
            </div>
            <div class="form-group">
                <label>Phone Number</label>
                <input type="tel" name="phone" class="form-control" placeholder="+1 234 567 890">
            </div>
            <div class="form-group">
                <label>Register As</label>
                <select name="role" class="form-control" style="background: #1e293b;">
                    <option value="user">User (Event Booker)</option>
                    <option value="manager">Event Manager / Vendor</option>
                </select>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required placeholder="••••••••">
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 1rem; padding: 1rem;">Create
                Account</button>
        </form>

        <p style="margin-top: 2rem; text-align: center; color: #94a3b8;">
            Already have an account? <a href="login.php" style="color: var(--primary); text-decoration: none;">Sign
                in</a>
        </p>
        <p style="margin-top: 1rem; text-align: center;">
            <a href="index.php" style="color: #94a3b8; text-decoration: none; font-size: 0.9rem;">← Back to Home</a>
        </p>
    </div>

</body>

</html>