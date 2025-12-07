<?php
session_start();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($username === 'admin' && $password === '123') {
        // Credentials are correct, set session variable
        $_SESSION['logged_in'] = true;
        // Redirect to artwork page (make sure filename matches)
        header('Location: artwork.php');
        exit;
    } else {
        $error = "Invalid username or password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<title>Login</title>
<!-- Custom CSS -->
<link rel="stylesheet" href="css/style.css" />
<link rel="stylesheet" href="css/login.css" />
</head>
<body>
        <h1>Hint:</h1>
        <h2>USERNAME: ADMIN | PASSWORD: 123</h2>
<div class="center-container">
  <div class="login-form border shadow bg-light">
    <h3 class="text-center mb-4">Login</h3>
    <?php if ($error): ?>
      <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <form method="POST" action="">
      <div>
        <label for="username">Username</label>
        <input type="text" id="username" name="username" required />
      </div>
      <div>
        <label for="password">Password</label>
        <input type="password" id="password" name="password" required />
      </div>
      <button type="submit">Login</button>
    </form>
  </div>
</div>
</body>
</html>
