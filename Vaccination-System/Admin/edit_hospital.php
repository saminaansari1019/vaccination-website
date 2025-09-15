<?php
    include("connection.php");
    session_start();
    if(!isset($_SESSION['admin_session'])) {
        echo "<script>window.location.href='login.php'</script>";
    }

    $query = "SELECT * FROM tbl_hospital WHERE id={$_GET['id']}";
    $result = mysqli_query($connection, $query);
    $row = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Edit Hospital | Vaccination System</title>
    <link rel="stylesheet" href="assets/css/index.css" />
    <style>
        .mainContent {
            padding: 30px;
        }

        .header {
            background-color: #1d3557;
            color: #fff;
            padding: 15px 25px;
            font-size: 28px;
            font-weight: bold;
            border-radius: 8px;
            margin-bottom: 25px;
            box-shadow: 0px 3px 8px rgba(0, 0, 0, 0.1);
        }

        .formContainer {
            display: flex;
            justify-content: space-between;
            gap: 30px;
            flex-wrap: wrap;
        }

        .leftSide, .rightSide {
            flex: 1;
            min-width: 320px;
        }

        .leftSide form input,
        .leftSide form select {
            width: 100%;
            padding: 15px;
            border-radius: 6px;
            border: 1px solid #ccc;
            margin-bottom: 15px;
            font-size: 16px;
            background-color: #f0f4f8;
        }

        .leftSide form input[type="submit"] {
            background-color: #1d3557;
            color: #fff;
            border: none;
            cursor: pointer;
            transition: 0.3s ease;
        }

        .leftSide form input[type="submit"]:hover {
            background-color: #457b9d;
        }

        .rightSide .image {
            width: 100%;
            height: 300px;
            border: 2px solid #1d3557;
            margin-bottom: 15px;
            overflow: hidden;
            border-radius: 6px;
        }

        .rightSide .image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .rightSide form input[type="file"],
        .rightSide form input[type="submit"] {
            width: 100%;
            padding: 12px 15px;
            margin-bottom: 12px;
            font-size: 16px;
            border-radius: 6px;
        }

        .rightSide form input[type="submit"] {
            background-color: #1d3557;
            color: white;
            border: none;
            cursor: pointer;
        }

        .rightSide form input[type="submit"]:hover {
            background-color: #457b9d;
        }
    </style>
</head>
<body>
    <div class="container">
        <?php include("navigation.php"); ?>

        <div class="main">
            <div class="topbar">
                <div class="toggle">
                    <ion-icon name="menu-outline"></ion-icon>
                </div>
                <div class="user">
                    <a href="profile.php"><img src="assets/imgs/customer01.jpg" alt=""></a>
                </div>
            </div>

            <div class="mainContent">
                <div class="header">Edit / Update Hospital</div>
                <div class="formContainer">
                    <div class="leftSide">
                        <form method="post" autocomplete="off">
                            <input type="text" name="name" placeholder="Hospital Name" value="<?php echo $row['name']; ?>" required>
                            <input type="number" name="phone" placeholder="Hospital Phone" value="<?php echo $row['contact']; ?>" required>
                            <select name="city" required>
                                <option hidden>Select Any City</option>
                                <?php 
                                    $query = "SELECT * FROM tbl_city";
                                    $result = mysqli_query($connection,$query);
                                    foreach ($result as $row1) {
                                        echo "<option value='{$row1['id']}'";
                                        if ($row['cid'] == $row1['id']) echo " selected";
                                        echo ">{$row1['name']}</option>";
                                    }
                                ?>
                            </select>
                            <input type="email" name="email" placeholder="Hospital Email" value="<?php echo $row['email']; ?>" required>
                            <input type="password" name="password" placeholder="Hospital Password" value="<?php echo $row['password']; ?>" required>
                            <input type="text" name="address" placeholder="Hospital Address" value="<?php echo $row['address']; ?>" required>
                            <input type="submit" name="btnadd" value="Update Hospital">
                        </form>
                        <?php
                            if (isset($_POST['btnadd'])) {
                                $name = $_POST['name'];
                                $phone = $_POST['phone'];
                                $city = $_POST['city'];
                                $email = $_POST['email'];
                                $password = $_POST['password'];
                                $address = $_POST['address'];

                                $query = "UPDATE tbl_hospital SET name='$name', contact='$phone', cid='$city', email='$email', password='$password', address='$address' WHERE id={$_GET['id']}";
                                if (mysqli_query($connection, $query)) {
                                    echo "<script>alert('Hospital Updated Successfully'); window.location.href='hospital.php';</script>";
                                }
                            }
                        ?>
                    </div>
                    <div class="rightSide">
                        <div class="image">
                            <img src="<?php echo $row['image']; ?>" alt="Hospital Image">
                        </div>
                        <form method="post" enctype="multipart/form-data">
                            <input type="file" name="image" required>
                            <input type="submit" name="btnupload" value="Upload Image">
                        </form>
                        <?php
                            if (isset($_POST['btnupload'])) {
                                $imageName = $_FILES['image']['name'];
                                $tmpName = $_FILES['image']['tmp_name'];
                                $path = "assets/imgs/hospital-images/$imageName";
                                move_uploaded_file($tmpName, $path);

                                $query = "UPDATE tbl_hospital SET image='$path' WHERE id={$_GET['id']}";
                                if (mysqli_query($connection, $query)) {
                                    echo "<script>alert('Image Updated Successfully'); window.location.href='hospital.php';</script>";
                                }
                            }
                        ?>
                    </div>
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
