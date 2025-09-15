<?php
    include("connection.php");
    session_start();
    if(!isset($_SESSION['admin_session']))
    {
        echo "<script>window.location.href='login.php'</script>";
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hospital Details | Vaccination System</title>
    <link rel="stylesheet" href="assets/css/index.css">
    <style>
        .mainContent {
            padding: 30px;
        }
        .card {
            background-color: #ffffff;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            padding: 25px 30px;
            transition: all 0.3s ease;
            width: 90%;
            margin: auto;
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 25px rgba(0, 123, 255, 0.2);
        }
        .card h2 {
            color: #1d3557;
            font-size: 28px;
            margin-bottom: 20px;
            border-bottom: 2px solid #1d3557;
            padding-bottom: 10px;
        }
        .card img {
            width: 100%;
            max-width: 400px;
            height: auto;
            border-radius: 8px;
            margin-bottom: 20px;
            border: 3px solid #1d3557;
        }
        .card ul {
            list-style: none;
            padding: 0;
            font-size: 18px;
        }
        .card ul li {
            margin: 12px 0;
            padding: 10px 15px;
            border-left: 4px solid #1d3557;
            background-color: #f8f9fa;
            border-radius: 6px;
        }
        .topbar .user img {
            border: 2px solid #1d3557;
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
                    <a href='profile.php'><img src="assets/imgs/customer01.jpg" alt="User"></a>
                </div>
            </div>

            <div class="mainContent">
                <div class="card">
                    <?php
                        $query = "SELECT tbl_hospital.*, tbl_city.name as 'cname' FROM tbl_hospital INNER JOIN tbl_city on tbl_hospital.cid=tbl_city.id WHERE tbl_hospital.id=$_GET[id]";
                        $result = mysqli_query($connection,$query);
                        $row = mysqli_fetch_assoc($result);
                    ?>
                    <h2>Hospital Details</h2>
                    <img src="<?php echo $row['image'];?>" alt="Hospital Image">
                    <ul>
                        <li><strong>Hospital ID:</strong> <?php echo $row['id']?></li>
                        <li><strong>Name:</strong> <?php echo $row['name']?></li>
                        <li><strong>Contact:</strong> <?php echo $row['contact']?></li>
                        <li><strong>City:</strong> <?php echo $row['cname']?></li>
                        <li><strong>Email:</strong> <?php echo $row['email']?></li>
                        <li><strong>Password:</strong> <?php echo $row['password']?></li>
                        <li><strong>Address:</strong> <?php echo $row['address']?></li>
                        <li><strong>Status:</strong> <?php echo $row['status']?></li>
                    </ul>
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
