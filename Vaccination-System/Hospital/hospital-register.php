<?php
    include("../admin/connection.php");
    session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Hospital Registration</title>
  <!-- Google Font -->
  <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@500&display=swap" rel="stylesheet">
  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="assets/css/bootstrap.css"/>
  <!-- Font Awesome -->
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
      background: url("hero1.png") no-repeat center center/cover;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .register-box {
      background: rgba(255, 255, 255, 0.1);
      backdrop-filter: blur(12px);
      border: 1px solid rgba(255, 255, 255, 0.3);
      padding: 40px;
      width: 100%;
      max-width: 450px;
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

    input[type="text"],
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
      transition: background-color 0.3s;
    }

    input[type="submit"]:hover {
      background-color: #0077b6;
    }

    .login-link {
      margin-top: 15px;
      text-align: left;
    }

    .login-link a {
      color: #ffffff;
      font-size: 14px;
      text-decoration: underline;
    }

    .alert {
      padding: 12px;
      margin-bottom: 20px;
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
      .register-box {
        padding: 30px 20px;
      }
    }
    .register-box .inp::placeholder{
         color:black;
    }
  </style>
</head>
<body>
  <div class="register-box">
    <h2 style='color:black;'>Hospital Registration Form</h2>
    <form method="post" autocomplete="off">
      <input type="text" style='color:black;' class='inp' placeholder="Enter Your Name" name="name" required>
      <input type="email" style='color:black;' class='inp' placeholder="Enter Email Address" name="email" required>
      <input type="password" style='color:black;' class='inp' placeholder="Enter Password" name="password" required>
      <input type="submit" value="Signup" name="btnregister">
    </form>

    <div class="login-link">
      <a href="login.php" style='color:black;'>Already Registered? Login</a>
    </div>

    <?php
      if (isset($_POST['btnregister'])) {
          $name = $_POST['name'];
          $email = $_POST['email'];
          $password = $_POST['password'];

          $query = "INSERT INTO tbl_hospital(name,email,password) VALUES('$name','$email','$password')";
          $result = mysqli_query($connection, $query);

          if ($result) {
              echo "<script>
                  document.querySelector('.register-box').innerHTML += `<div class='alert alert-success'>Registration Successful! Redirecting to Login...</div>`;
                  setTimeout(() => { window.location.href = 'login.php'; }, 1500);
              </script>";
          } else {
              echo "<script>
                  document.querySelector('.register-box').innerHTML += `<div class='alert alert-danger'>Something went wrong. Please try again.</div>`;
              </script>";
          }
      }
    ?>
  </div>
</body>
</html>
