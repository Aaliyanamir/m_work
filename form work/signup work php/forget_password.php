<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $new_pass = password_hash($_POST['new_password'], PASSWORD_DEFAULT);

    $stmt = $mysqli->prepare("UPDATE users SET password_hash=? WHERE email=?");
    $stmt->bind_param("ss", $new_pass, $email);
    if ($stmt->execute() && $stmt->affected_rows > 0) {
        echo "<script>alert('✅ Password updated successfully!');window.location='login.php';</script>";
    } else {
        echo "<script>alert('❌ Email not found!');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Forgot Password</title>
  <style>
    /* ===== Login / Signup Form Styling ===== */
.form-container {
  width: 380px;
  margin: 80px auto;
  background: #fff;
  border-radius: 12px;
  box-shadow: 0 0 15px rgba(0,0,0,0.2);
  padding: 30px 40px;
  text-align: center;
  animation: fadeIn 0.7s ease;
}

.form-container h2 {
  margin-bottom: 15px;
  color: #333;
}

.form-container input {
  width: 100%;
  padding: 10px;
  margin: 8px 0;
  border-radius: 6px;
  border: 1px solid #ccc;
}

.form-container button {
  width: 100%;
  background: #5563DE;
  color: white;
  border: none;
  padding: 10px;
  border-radius: 6px;
  cursor: pointer;
  transition: 0.3s;
}

.form-container button:hover {
  background: #3945c2;
}

@keyframes fadeIn {
  from { opacity: 0; transform: translateY(-15px); }
  to { opacity: 1; transform: translateY(0); }
}

  </style>

</head>
<body>
<div class="form-container">
    <h2>Forgot Password</h2>
    <form method="POST">
        <input type="email" name="email" placeholder="Enter your registered email" required><br>
        <input type="password" name="new_password" placeholder="Enter new password" required><br>
        <button type="submit">Reset Password</button>
    </form>
    <p><a href="login.php">Back to Login</a></p>
</div>
</body>
</html>
