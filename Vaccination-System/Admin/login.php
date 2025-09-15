<?php
    include("connection.php");
    session_start();
    $message = "";
    $alertClass = "";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Admin Login</title>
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
      min-height: 100vh;
      background: url("hero1.png") no-repeat center center/cover;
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
      max-width: 400px;
      border-radius: 15px;
      box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.3);
      color: #fff;
    }

    h2 {
      text-align: center;
      margin-bottom: 25px;
      color: #ffffff;
      font-weight: 700;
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
      transition: background-color 0.3s;
    }

    input[type="submit"]:hover {
      background-color: #0077b6;
    }

    .alert {
      padding: 15px;
      margin-bottom: 20px;
      border-radius: 10px;
      text-align: center;
      font-weight: 600;
      animation: fadeIn 0.5s ease-in-out;
    }

    .alert-success {
      background-color: rgba(25, 135, 84, 0.8);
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
    <h2 style='color:black;'>Admin Login</h2>

    <?php if (!empty($message)) : ?>
      <div class="alert <?php echo $alertClass; ?>">
        <?php echo $message; ?>
      </div>
    <?php endif; ?>

    <form method="post" autocomplete="off">
      <input type="email" style='color:black;' class='inp' placeholder="Enter Email Address" name="email" required>
      <input type="password" style='color:black;' class='inp' placeholder="Enter Password" name="password" required>
      <input type="submit" value="Login" name="btnlogin">
    </form>

    <?php
      if (isset($_POST['btnlogin'])) {
          $email = $_POST['email'];
          $password = $_POST['password'];
          $query = "SELECT * FROM tbl_admin WHERE email='$email' AND password='$password'";
          $result = mysqli_query($connection, $query);
          if (mysqli_num_rows($result) > 0) {
              $row = mysqli_fetch_assoc($result);
              $_SESSION['admin_session'] = $row['id'];
              echo "<script>
                  document.querySelector('.login-box').innerHTML += `<div class='alert alert-success'>Login Successful! Redirecting...</div>`;
                  setTimeout(() => { window.location.href='index.php'; }, 1500);
              </script>";
          } else {
              echo "<script>
                  document.querySelector('.login-box').innerHTML += `<div class='alert alert-danger'>Incorrect Email or Password</div>`;
              </script>";
          }
      }
    ?>
  </div>
</body>
</html>
