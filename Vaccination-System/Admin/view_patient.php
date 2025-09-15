<?php
    include("connection.php");
    session_start();
    if (!isset($_SESSION['admin_session'])) {
        echo "<script>window.location.href='login.php'</script>";
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Patient Details | Vaccination System</title>
    <link rel="stylesheet" href="assets/css/index.css" />

    <style>
      

        .mainContent {
            padding: 30px;
            background-color: var(--white);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            border-radius: 12px;
            margin: 30px;
        }

        .mainContent .title {
            font-size: 35px;
            color: var(--blue-dark);
            margin-bottom: 30px;
            text-align: center;
        }

        .patient-details {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .patient-details img {
            height: 280px;
            width: 280px;
            object-fit: cover;
            border: 4px solid var(--blue);
            border-radius: 12px;
            margin-bottom: 30px;
        }

        .details-table {
            width: 100%;
            max-width: 700px;
            border-collapse: collapse;
            background-color: var(--blue-light);
            border-radius: 8px;
            overflow: hidden;
        }

        .details-table th, .details-table td {
            padding: 14px 20px;
            text-align: left;
            font-size: 17px;
            color: var(--black1);
        }

        .details-table th {
            width: 40%;
            background-color: var(--blue);
            color: white;
        }

        .details-table tr:nth-child(even) {
            background-color: var(--gray);
        }

        @media (max-width: 768px) {
            .mainContent {
                margin: 15px;
                padding: 20px;
            }

            .patient-details img {
                height: 200px;
                width: 200px;
            }

            .details-table th, .details-table td {
                font-size: 15px;
                padding: 12px;
            }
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
                    <a href='profile.php'><img src="assets/imgs/customer01.jpg" alt=""></a>
                </div>
            </div>

            <div class="mainContent">
                <h2 class="title">Patient Details</h2>
                <?php
                    $query = "SELECT tbl_patient.*, tbl_city.name AS 'cname' 
                              FROM tbl_patient 
                              INNER JOIN tbl_city ON tbl_patient.cid = tbl_city.id 
                              WHERE tbl_patient.id = $_GET[id]";
                    $result = mysqli_query($connection, $query);
                    $row = mysqli_fetch_assoc($result);
                ?>
                <div class="patient-details">
                    <img src="<?php echo $row['image']; ?>" alt="Patient Image">
                    <table class="details-table">
                        <tr>
                            <th>Patient ID</th>
                            <td><?php echo $row['id']; ?></td>
                        </tr>
                        <tr>
                            <th>Name</th>
                            <td><?php echo $row['name']; ?></td>
                        </tr>
                        <tr>
                            <th>Contact</th>
                            <td><?php echo $row['contact']; ?></td>
                        </tr>
                        <tr>
                            <th>City</th>
                            <td><?php echo $row['cname']; ?></td>
                        </tr>
                        <tr>
                            <th>Email</th>
                            <td><?php echo $row['email']; ?></td>
                        </tr>
                        <tr>
                            <th>Password</th>
                            <td><?php echo $row['password']; ?></td>
                        </tr>
                        <tr>
                            <th>Address</th>
                            <td><?php echo $row['address']; ?></td>
                        </tr>
                        <tr>
                            <th>Gender</th>
                            <td><?php echo $row['gender']; ?></td>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <td><?php echo $row['status']; ?></td>
                        </tr>
                    </table>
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
