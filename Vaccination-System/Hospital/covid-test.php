<?php
    include("../Admin/connection.php");
    session_start();
    if(!isset($_SESSION['hospital_session']))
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
    <title>Vaccination System</title>
    <!-- ======= Styles ====== -->
    <link rel="stylesheet" href="assets/css/index.css">
    <style>
        .mainContent {
            padding: 30px;
        }
        .mainContent .title {
            font-size: 30px;
            color: var(--blue);
            margin-bottom: 20px;
            font-weight: bold;
        }
        .mainContent table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
            overflow: hidden;
        }
        .mainContent table th,
        .mainContent table td {
            padding: 12px;
            border: 1px solid #ccc;
            text-align: center;
            font-size: 16px;
        }
        .mainContent table th {
            background-color: var(--blue-dark);
            color: white;
        }
        .mainContent table tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        .mainContent .btnactivate {
            background-color: var(--blue);
            color: #fff;
            padding: 6px 12px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
            transition: background 0.3s ease;
        }
        .mainContent .btnactivate:hover {
            background-color: var(--blue-dark);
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
                    <a href='profile.php'><img src="assets/imgs/customer01.jpg" alt=""></a>
                </div>
            </div>

            <!-- ======================= Table ================== -->
            <div class="mainContent">
                <h2 class="title">List of Covid Test</h2>
                <table>
                    <thead>
                        <tr>
                            <th>Id</th>
                            <th>Patient Name</th>
                            <th>Result</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            $query = "SELECT tbl_patient.name as 'pname', tbl_hospital.name as 'hname',tbl_test.* FROM tbl_test INNER JOIN tbl_patient ON tbl_test.p_id = tbl_patient.id INNER JOIN tbl_hospital ON tbl_test.h_id=tbl_hospital.id WHERE h_id=$_SESSION[hospital_session]";
                            $result = mysqli_query($connection,$query);
                            foreach($result as $row) {
                                echo "<tr>
                                        <td>{$row['id']}</td>
                                        <td>{$row['pname']}</td>
                                        <td>{$row['result']}</td>
                                        <td><a onclick='print()' class='btnactivate'>Create Report</a></td>
                                    </tr>";
                            }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- =========== Scripts =========  -->
    <script src="assets/js/main.js"></script>
    <!-- ====== ionicons ======= -->
    <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>
</body>
</html>
