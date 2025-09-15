<?php
    include("connection.php");
    session_start();
    if(!isset($_SESSION['admin_session'])) {
        echo "<script>window.location.href='login.php'</script>";
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register Patient | Vaccination System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Styles -->
    <link rel="stylesheet" href="assets/css/index.css">
    <style>
        .mainContent {
            padding: 30px 40px;
        }

        .form-card {
            background-color: #f9fbfd;
            border: 1px solid #cce3f2;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
        }

        .form-card:hover {
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.12);
            border-color: #90caf9;
        }

        h2 {
            color: #1d3557;
            border-bottom: 2px solid #457b9d;
            padding-bottom: 10px;
            margin-bottom: 30px;
            font-size: 28px;
        }

        form input,
        form select {
            width: 100%;
            padding: 14px 18px;
            margin: 12px 0;
            border: 1px solid #ddd;
            border-radius: 8px;
            background: #f1f7fc;
            font-size: 16px;
        }

        input[type="submit"] {
            background-color: #1d3557;
            color: white;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        input[type="submit"]:hover {
            background-color: #457b9d;
        }

        .alert {
            padding: 10px 20px;
            margin-top: 20px;
            border-radius: 6px;
            font-weight: bold;
        }

        .alert-success {
            background-color: #d4edda;
            color: #155724;
        }

        .alert-error {
            background-color: #f8d7da;
            color: #721c24;
        }
    </style>
</head>
<body>

<!-- Navigation -->
<div class="container">
    <?php include("navigation.php"); ?>

    <div class="main">
        <!-- Topbar -->
        <div class="topbar">
            <div class="toggle">
                <ion-icon name="menu-outline"></ion-icon>
            </div>
            <div class="user">
                <a href='profile.php'><img src="assets/imgs/customer01.jpg" alt=""></a>
            </div>
        </div>

        <!-- Content -->
        <div class="mainContent">
            <div class="form-card">
                <h2>Register a New Patient</h2>
                <form method="post" enctype="multipart/form-data" autocomplete="off">
                    <input type="text" name="name" placeholder="Enter Patient Name" required>
                    <input type="number" name="phone" placeholder="Enter Patient Number" required>
                    <select name="city" required>
                        <option hidden>Select Any City</option>
                        <?php 
                            $query = "SELECT * FROM tbl_city";
                            $result = mysqli_query($connection, $query);
                            foreach($result as $row) {
                                echo "<option value='{$row['id']}'>{$row['name']}</option>";
                            }
                        ?>
                    </select>
                    <input type="email" name="email" placeholder="Enter Patient Email" required>
                    <input type="password" name="password" placeholder="Enter Patient Password" required>
                    <input type="text" name="address" placeholder="Enter Patient Address" required>
                    <select name="gender" required>
                        <option hidden>Select Any Gender</option>
                        <option value="male">Male</option>
                        <option value="female">Female</option>
                    </select>
                    <select name="status" required>
                        <option hidden>Select Any Status</option>
                        <option value="activate">Activate</option>
                        <option value="deactivate">Deactivate</option>
                    </select>
                    <input type="file" name="image" required>
                    <input type="submit" value="Add New Patient" name="btnadd">
                </form>

                <?php
                    if(isset($_POST['btnadd'])) {
                        $name = $_POST['name'];
                        $phone = $_POST['phone'];
                        $city = $_POST['city'];
                        $email = $_POST['email'];
                        $password = $_POST['password'];
                        $address = $_POST['address'];
                        $gender = $_POST['gender'];
                        $status = $_POST['status'];
                        $imageName = $_FILES['image']['name'];
                        $tmpName = $_FILES['image']['tmp_name'];
                        $path = "assets/imgs/patient-images/$imageName";

                        if(move_uploaded_file($tmpName, $path)) {
                            $query = "INSERT INTO tbl_patient(name,contact,cid,email,password,address,gender,status,image) 
                                      VALUES('$name','$phone','$city','$email','$password','$address','$gender','$status','$path')";
                            $result = mysqli_query($connection, $query);
                            if($result) {
                                echo "<div class='alert alert-success'>New Patient Added Successfully.</div>";
                                echo "<script>setTimeout(() => window.location.href='patient.php', 1500);</script>";
                            } else {
                                echo "<div class='alert alert-error'>Failed to add patient. Try again.</div>";
                            }
                        } else {
                            echo "<div class='alert alert-error'>Image upload failed.</div>";
                        }
                    }
                ?>
            </div>
        </div>
    </div>
</div>

<!-- Scripts -->
<script src="assets/js/main.js"></script>
<script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>
</body>
</html>
