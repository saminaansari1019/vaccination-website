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
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vaccination System</title>
    <!-- ======= Styles ====== -->
    <link rel="stylesheet" href="assets/css/index.css">
    <style>
        .mainContent {
            padding: 30px 50px;
            background-color: #f8f9fa;
        }

        .header-title {
            background-color: #1d3557;
            color: white;
            padding: 18px 25px;
            border-radius: 8px;
            font-size: 22px;
            margin-bottom: 25px;
            font-weight: bold;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .mainContent form input,
        .mainContent form select {
            width: 100%;
            border: none;
            outline: none;
            padding: 15px 20px;
            border-radius: 6px;
            background-color: #eee;
            margin: 12px 0px;
            font-size: 16px;
            transition: 0.3s;
        }

        .mainContent form input:focus,
        .mainContent form select:focus {
            background-color: #e0f0ff;
            border: 1px solid #1d3557;
        }

        .mainContent form input[type="submit"] {
            background-color: #1d3557;
            color: #fff;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .mainContent form input[type="submit"]:hover {
            background-color: #16324f;
        }
    </style>
</head>
<body>
    <!-- =============== Navigation ================ -->
    <div class="container">
        <?php include("navigation.php"); ?>

        <!-- ========================= Main ==================== -->
        <div class="main">
            <div class="topbar">
                <div class="toggle">
                    <ion-icon name="menu-outline"></ion-icon>
                </div>
                <div class="user">
                    <a href='profile.php'><img src="assets/imgs/customer01.jpg" alt="Profile"></a>
                </div>
            </div>

            <!-- ======================= Hospital Form ================== -->
            <div class="mainContent">
                <div class="header-title">Register a New Hospital</div>
                <form method="post" enctype="multipart/form-data" autocomplete="off">
                    <input type="text" placeholder="Enter Hospital Name" name="name" required>
                    <input type="number" placeholder="Enter Hospital Number" name="phone" required>
                    <select name="city" required>
                        <option hidden>Select Any City</option>
                        <?php 
                            $query = "SELECT * FROM tbl_city";
                            $result = mysqli_query($connection,$query);
                            foreach($result as $row) {
                                echo "<option value='$row[id]'>$row[name]</option>";
                            }
                        ?>
                    </select>
                    <input type="email" placeholder="Enter Hospital Email" name="email" required>
                    <input type="password" placeholder="Enter Hospital Password" name="password" required>
                    <input type="text" placeholder="Enter Hospital Address" name="address" required>
                    <select name="status" required>
                        <option hidden>Select Any Status</option>
                        <option value="activate">Activate</option>
                        <option value="deactivate">Deactivate</option>
                    </select>
                    <input type="file" name="image" required>
                    <input type="submit" value="Add New Hospital" name="btnadd">
                </form>

                <?php
                    if(isset($_POST['btnadd'])) {
                        $name = $_POST['name'];
                        $phone = $_POST['phone'];
                        $city = $_POST['city'];
                        $email = $_POST['email'];
                        $password = $_POST['password'];
                        $address = $_POST['address'];
                        $status = $_POST['status'];

                        $imageName = $_FILES['image']['name'];
                        $tmpName = $_FILES['image']['tmp_name'];
                        $path = "assets/imgs/hospital-images/$imageName";
                        move_uploaded_file($tmpName, $path);

                        $query = "INSERT INTO tbl_hospital(name,contact,cid,email,password,address,status,image) 
                                  VALUES('$name','$phone','$city','$email','$password','$address','$status','$path')";
                        $result = mysqli_query($connection, $query);

                        if($result) {
                            echo "<script>
                                    alert('✅ New Hospital Added');
                                    window.location.href='hospital.php';
                                  </script>";
                        }
                    }
                ?>
            </div>
        </div>
    </div>

    <!-- =========== Scripts =========  -->
    <script src="assets/js/main.js"></script>

    <!-- ====== Ionicons ======= -->
    <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>
</body>
</html>
