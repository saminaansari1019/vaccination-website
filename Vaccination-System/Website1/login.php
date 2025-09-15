<?php
  include("../admin/connection.php");
  session_start();
  $loginSuccess = false;
  $loginError = false;

  if (isset($_POST['btnlogin'])) {
      $email = $_POST['email'];
      $password = $_POST['password'];
      $query = "SELECT * FROM tbl_patient WHERE email='$email' AND password='$password'";
      $result = mysqli_query($connection, $query);

      if (mysqli_num_rows($result) > 0) {
          $row = mysqli_fetch_assoc($result);
          $_SESSION['patient_session'] = $row['id'];
          $_SESSION['patient_name'] = $row['name'];
          $loginSuccess = true;
      } else {
          $loginError = true;
      }
  }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Patient Login</title>
  <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@500&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/bootstrap.css"/>
  <link rel="stylesheet" href="assets/css/font-awesome.min.css"/>
  <style>
    * {
      box-sizing: border-box;
      font-family: 'Orbitron', sans-serif;
    }
    body {
      margin: 0;
      padding: 0;
      height: 100vh;
      background: url("images/hero1.png") no-repeat center center/cover;
      display: flex;
      justify-content: center;
      align-items: center;
    }
    .login-box {
      background: rgba(255, 255, 255, 0.1);
      backdrop-filter: blur(12px);
      border: 1px solid rgba(255, 255, 255, 0.3);
      padding: 40px;
      width: 100%;
      max-width: 420px;
      border-radius: 15px;
      box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
      color: #fff;
    }
    h2 {
      text-align: center;
      margin-bottom: 25px;
      font-weight: 700;
      color: #ffffff;
    }
    input[type="email"],
    input[type="password"] {
      width: 100%;
      padding: 12px 15px;
      margin-bottom: 15px;
      background: rgba(255, 255, 255, 0.2);
      border: none;
      border-radius: 8px;
      color: #fff;
      transition: 0.3s;
    }
    input::placeholder {
      color: #ddd;
    }
    input:focus {
      outline: none;
      background: rgba(255, 255, 255, 0.3);
    }
    input[type="submit"] {
      width: 100%;
      padding: 12px;
      background-color: #00b4d8;
      border: none;
      border-radius: 8px;
      color: #fff;
      font-weight: bold;
      cursor: pointer;
      transition: 0.3s;
    }
    input[type="submit"]:hover {
      background-color: #0077b6;
    }
    .signup-link {
      margin-top: 15px;
      text-align: left;
    }
    .signup-link a {
      color: #ffffff;
      font-size: 14px;
      text-decoration: underline;
    }
    .alert {
      padding: 12px;
      margin-top: 15px;
      border-radius: 10px;
      text-align: center;
      font-weight: 600;
      animation: fadeIn 0.5s ease-in-out;
    }
    .alert-success {
      background-color: rgba(25, 135, 84, 0.85);
      color: #fff;
    }
    .alert-danger {
      background-color: rgba(220, 53, 69, 0.85);
      color: #fff;
    }
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(-10px); }
      to { opacity: 1; transform: translateY(0); }
    }
    @media (max-width: 500px) {
      .login-box {
        padding: 30px 20px;
      }
    }
    .login-box .inp::placeholder{
         color:black;
    }
  </style>
</head>
<body>
  <div class="login-box">
    <h2 style='color:black;'>Patient Login</h2>
    <form method="post" autocomplete="off">
      <input type="email" style='color:black;' class='inp' placeholder="Enter Email Address" name="email" required>
      <input type="password" style='color:black;' class='inp'  placeholder="Enter Password" name="password" required>
      <input type="submit" value="Login" name="btnlogin">
    </form>
    <div class="signup-link">
      <a href="user-register.php" style='color:black;'>Don't Have an Account? Signup</a>
    </div>

    <?php if ($loginSuccess): ?>
      <div class='alert alert-success'>Login Successful! Redirecting...</div>
      <script>
        setTimeout(() => {
          window.location.href = 'index.php';
        }, 1500);
      </script>
    <?php elseif ($loginError): ?>
      <div class='alert alert-danger'>Incorrect Email or Password</div>
    <?php endif; ?>
  </div>
</body>
</html>
