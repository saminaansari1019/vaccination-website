<?php
    include("../admin/connection.php");
    session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Patient Register</title>

  <!-- Orbitron Font -->
  <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@500&display=swap" rel="stylesheet">
  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="assets/css/bootstrap.css">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="assets/css/font-awesome.min.css">

  <style>
    body {
      margin: 0;
      padding: 0;
      height: 100vh;
      background: url("images/hero1.png") no-repeat center center/cover;
      font-family: 'Orbitron', sans-serif;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .form {
      background: rgba(255, 255, 255, 0.1);
      backdrop-filter: blur(10px);
      padding: 40px;
      width: 100%;
      max-width: 500px;
      border-radius: 15px;
      color: white;
      box-shadow: 0 0 20px rgba(0,0,0,0.3);
    }

    .form h2 {
      text-align: center;
      margin-bottom: 30px;
    }

    input[type="text"],
    input[type="email"],
    input[type="password"] {
      width: 100%;
      padding: 12px;
      margin-bottom: 20px;
      border: none;
      border-radius: 8px;
      background: rgba(255, 255, 255, 0.2);
      color: #fff;
    }

    input[type="submit"] {
      width: 100%;
      background-color: #00b4d8;
      color: white;
      border: none;
      padding: 12px;
      font-size: 16px;
      border-radius: 8px;
      cursor: pointer;
      transition: 0.3s ease;
    }

    input[type="submit"]:hover {
      background-color: #0077b6;
    }

    input::placeholder {
      color: #eee;
    }

    .text {
      margin-top: 15px;
      text-align: left;
    }

    .text a {
      color: #90e0ef;
      text-decoration: none;
    }

    .text a:hover {
      text-decoration: underline;
    }

    .alert-box {
      background: rgba(255, 255, 255, 0.15);
      color: #fff;
      padding: 15px;
      margin-top: 20px;
      border: 1px solid rgba(255, 255, 255, 0.2);
      border-radius: 8px;
      text-align: center;
    }
    .inp::placeholder{
         color:black;
    }
  </style>
</head>
<body>

  <section class="main">
    <div class="form">
      <h2 style='color:black;'>Patient Registration Form</h2>
      <form method="post" autocomplete="off">
        <input type="text" style='color:black;' class='inp' placeholder="Enter Your Name" name="name" required>
        <input type="email" style='color:black;' class='inp' placeholder="Enter Email Address" name="email" required>
        <input type="password" style='color:black;' class='inp' placeholder="Enter Password" name="password" required>
        <input type="submit" value="Signup" name="btnregister">
      </form>
      <div class="text">
        <a href="login.php" style='color:black;'>Already Registered? Login</a>
      </div>

      <?php
        if(isset($_POST['btnregister'])) {
            $name = $_POST['name'];
            $email = $_POST['email'];
            $password = $_POST['password'];

            $query = "INSERT INTO tbl_patient(name,email,password) VALUES('$name','$email','$password')";
            $result = mysqli_query($connection,$query);

            if($result) {
                echo "
                <div class='alert-box'>🎉 Registration Successful! Redirecting to login...</div>
                <script>
                    setTimeout(function() {
                        window.location.href = 'login.php';
                    }, 1500);
                </script>";
            } else {
                echo "
                <div class='alert-box'>❌ Error while registering. Try again!</div>";
            }
        }
      ?>
    </div>
  </section>

</body>
</html>
