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
    <title>Admin Appointments | Vaccination System</title>
    <link rel="stylesheet" href="assets/css/index.css" />
    <style>
        .mainContent {
            padding: 30px;
        }
        .mainContent .title {
            font-size: 32px;
            margin-bottom: 20px;
            color: var(--blue-dark);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background-color: var(--white);
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
        }
        th, td {
            padding: 12px 15px;
            border: 1px solid #ccc;
            text-align: center;
        }
        th {
            background-color: var(--blue);
            color: white;
        }
        td a {
            padding: 6px 12px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 0.9rem;
            margin: 2px;
            display: inline-block;
        }
        .btnactivate {
            background-color: var(--blue-light);
            color: var(--black1);
        }
        .btndeactivate {
            background-color: red;
            color: white;
        }
        td a:hover {
            opacity: 0.85;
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
                <h2 class="title">List of All Appointments</h2>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Patient Name</th>
                            <th>Hospital Name</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Vaccine</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query = "SELECT 
                                    tbl_patient.name as 'pname', 
                                    tbl_hospital.name as 'hname', 
                                    tbl_vaccine.name as 'vname', 
                                    tbl_appointment.* 
                                  FROM tbl_appointment 
                                  INNER JOIN tbl_patient ON tbl_appointment.p_id = tbl_patient.id 
                                  INNER JOIN tbl_hospital ON tbl_appointment.h_id = tbl_hospital.id 
                                  INNER JOIN tbl_vaccine ON tbl_appointment.v_id = tbl_vaccine.id";

                        $result = mysqli_query($connection, $query);
                        foreach ($result as $row) {
                            echo "<tr>
                                    <td>{$row['id']}</td>
                                    <td>{$row['pname']}</td>
                                    <td>{$row['hname']}</td>
                                    <td>{$row['date']}</td>
                                    <td>{$row['time']}</td>
                                    <td>{$row['vname']}</td>
                                    <td>{$row['status']}</td>
                                  </tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="assets/js/main.js"></script>
    <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>
</body>
</html>
