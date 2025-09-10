<?php ?>
<!-- <!doctype html>
<html lang="en">

<body>


<script>
async function handleLogin(e){
  e.preventDefault();
  const form=e.target;
  const data=new FormData(form);
  try{
    const res=await fetch(form.action,{method:'POST',body:data});
    const json=await res.json();
    if(json.ok){
      if(json.role==='admin') window.location.href='/Gamehub/pages/admin.php';
      else window.location.href='/Gamehub/';
    } else {
      alert(json.error||'Login failed');
    }
  }catch(err){alert('Network error: '+err)}
  return false;
}
</script>
</body>
</html> -->
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - GameHub</title>
    <link rel="stylesheet" href="/Gamehub/assets/css/base.css">
    <link rel="stylesheet" href="/Gamehub/assets/css/layout.css">
    <link rel="stylesheet" href="/Gamehub/assets/css/components.css">
    <link rel="stylesheet" href="/Gamehub/assets/css/auth.css">
</head>
<?php

session_start();
require "db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = filter_var(trim($_POST["email"]), FILTER_SANITIZE_EMAIL);
    $password = $_POST["password"];

    $stmt = $conn->prepare("SELECT id, name, password_hash, role FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($id, $name, $hash, $role);
        $stmt->fetch();

        if (password_verify($password, $hash)) {
            // store PHP session
            $_SESSION["user_id"] = $id;
            $_SESSION["name"] = $name;
            $_SESSION["role"] = $role;

            // insert into user_sessions (login_time defaults to now)
            $log = $conn->prepare("INSERT INTO user_sessions (user_id) VALUES (?)");
            $log->bind_param("i", $id);
            $log->execute();

            if ($role === "admin") {
                header("Location: admin.php");
            } else {
                header("Location: users.php");
            }
            exit;
        } else {
            echo "Invalid password!";
        }
    } else {
        echo "No account found!";
    }
}
?>


<?php include __DIR__ . '/partials/header.php'; ?>
<main class="container auth-container">
  <section class="auth-card enhanced-login-card">
    <h1><span style="font-size:1.5em;">🎮</span> Login</h1>
    <form method="POST" class="enhanced-login-form">
      <div class="input-group">
        <label for="email"><span class="input-icon">📧</span> Email</label>
        <input type="email" name="email" id="email" placeholder="Enter your email" required>
      </div>
      <div class="input-group">
        <label for="password"><span class="input-icon">🔒</span> Password</label>
        <input type="password" name="password" id="password" placeholder="Enter your password" required>
      </div>
      <button type="submit" class="enhanced-btn">Login</button>
      <a href="signup.php" style="color:#b8c1ec;text-decoration:underline;font-size:1em;">Don't have an account? Sign up</a>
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
.enhanced-login-form input[type="password"] {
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