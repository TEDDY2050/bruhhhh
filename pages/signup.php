<?php

require "db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name  = trim($_POST["name"]);
    $email = filter_var(trim($_POST["email"]), FILTER_SANITIZE_EMAIL);
    $password = $_POST["password"];
    $role = "user"; // Always user

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $msg = "Invalid email!";
    } elseif (strlen($password) < 6) {
        $msg = "Password must be at least 6 characters!";
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);

        try {
            $stmt = $conn->prepare("INSERT INTO users (name, email, password_hash, role) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $name, $email, $hash, $role);
            $stmt->execute();

            $msg = "Signup successful! <a href='login.php'>Login</a>";
        } catch (Exception $e) {
            $msg = "Error: Email already exists!";
        }
    }
}
?>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sign Up - GameHub</title>
    <link rel="stylesheet" href="/Gamehub/assets/css/base.css">
    <link rel="stylesheet" href="/Gamehub/assets/css/layout.css">
    <link rel="stylesheet" href="/Gamehub/assets/css/components.css">
    <link rel="stylesheet" href="/Gamehub/assets/css/auth.css">
</head>
<?php include __DIR__ . '/partials/header.php'; ?>
<main class="container auth-container">
  <section class="auth-card enhanced-login-card">
    <h1><span style="font-size:1.5em;">🎮</span> Sign Up</h1>
    <?php if (isset($msg)): ?>
      <div style="margin-bottom:1em;color:#eebbc3;text-align:center;"><?= $msg ?></div>
    <?php endif; ?>
    <form method="POST" class="enhanced-login-form">
      <div class="input-group">
        <label for="name"><span class="input-icon">👤</span> Full Name</label>
        <input type="text" name="name" id="name" placeholder="Full name" required>
      </div>
      <div class="input-group">
        <label for="email"><span class="input-icon">📧</span> Email</label>
        <input type="email" name="email" id="email" placeholder="Email" required>
      </div>
      <div class="input-group">
        <label for="password"><span class="input-icon">🔒</span> Password</label>
        <input type="password" name="password" id="password" placeholder="Password" required>
      </div>
      <button type="submit" class="enhanced-btn">Sign Up</button>
      <div style="text-align:center;margin-top:1em;">
        <a href="login.php" style="color:#b8c1ec;text-decoration:underline;font-size:1em;">Already have an account? Login</a>
      </div>
    </form>
  </section>
</main>
<style>
.enhanced-login-card {
  background: #232946;
  border-radius: 18px;
  box-shadow: 0 6px 32px rgba(44,62,80,0.18);
  padding: 2.5rem 2rem 2rem 2rem;
  max-width: 370px;
  margin: 2.5rem auto;
  color: #fff;
  transition: box-shadow 0.2s;
}
.enhanced-login-card:hover {
  box-shadow: 0 12px 40px rgba(44,62,80,0.28);
}
.enhanced-login-form .input-group {
  margin-bottom: 1.5rem;
}
.input-group label {
  display: block;
  margin-bottom: 0.5rem;
  font-weight: 500;
  letter-spacing: 0.02em;
}
.input-icon {
  margin-right: 0.4em;
  font-size: 1.1em;
  vertical-align: middle;
}
.enhanced-login-form input[type="email"],
.enhanced-login-form input[type="password"],
.enhanced-login-form input[type="text"] {
  width: 100%;
  padding: 0.7em 1em;
  border: none;
  border-radius: 8px;
  background: #eebbc3;
  color: #232946;
  font-size: 1em;
  transition: background 0.2s, box-shadow 0.2s;
  box-shadow: 0 2px 8px rgba(44,62,80,0.06);
}
.enhanced-login-form input:focus {
  outline: none;
  background: #fff;
  box-shadow: 0 0 0 2px #eebbc3;
}
.enhanced-btn {
  width: 100%;
  padding: 0.8em 0;
  background: linear-gradient(90deg, #eebbc3 60%, #b8c1ec 100%);
  color: #232946;
  border: none;
  border-radius: 8px;
  font-size: 1.1em;
  font-weight: bold;
  cursor: pointer;
  box-shadow: 0 2px 8px rgba(44,62,80,0.10);
  transition: background 0.2s, color 0.2s, box-shadow 0.2s;
}
.enhanced-btn:hover {
  background: linear-gradient(90deg, #b8c1ec 60%, #eebbc3 100%);
  color: #232946;
  box-shadow: 0 4px 16px rgba(44,62,80,0.18);
}
</style>
<?php include __DIR__ . '/partials/footer.php'; ?>