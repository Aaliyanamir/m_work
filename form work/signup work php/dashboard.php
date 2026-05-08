<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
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
    <h2>Welcome, <?php echo $_SESSION['user']; ?> 👋</h2>
    <p>You are successfully logged in.</p>
    <a href="logout.php"><button>Logout</button></a>
</div>
</body>
</html>
