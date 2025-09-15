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
    <meta charset="UTF-8">
    <title>Covid Test List | Vaccination System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/index.css">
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
            text-transform: uppercase;
        }

        tbody tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        tbody tr:hover {
            background-color: #edf2f7;
        }

        .badge {
            padding: 6px 12px;
            border-radius: 6px;
            font-weight: 600;
            text-transform: capitalize;
            display: inline-block;
        }

        .badge.positive {
            background-color: #22c55e;
            color: white;
        }

        .badge.negative {
            background-color: #ef4444;
            color: white;
        }

        .badge.pending {
            background-color: #fbbf24;
            color: #000;
        }
    </style>
</head>
<body>
    <div class="container">
        <?php include("navigation.php"); ?>

        <div class="main">
            <div class="topbar">
                <div class="toggle"><ion-icon name="menu-outline"></ion-icon></div>
                <div class="user"><a href='profile.php'><img src="assets/imgs/customer01.jpg" alt=""></a></div>
            </div>

            <div class="mainContent">
                <h2 class="title">Covid Test Results</h2>

                <table>
                    <thead>
                        <tr>
                            <th>Test ID</th>
                            <th>Patient Name</th>
                            <th>Hospital Name</th>
                            <th>Result</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            $query = "SELECT 
                                        tbl_test.id,
                                        tbl_patient.name AS pname,
                                        tbl_hospital.name AS hname,
                                        tbl_test.result 
                                      FROM tbl_test 
                                      INNER JOIN tbl_patient ON tbl_test.p_id = tbl_patient.id 
                                      INNER JOIN tbl_hospital ON tbl_test.h_id = tbl_hospital.id";

                            $result = mysqli_query($connection, $query);

                            foreach ($result as $row) {
                                $resultText = strtolower($row['result']);
                                $badgeClass = 'pending'; // default
                                if ($resultText === 'positive') $badgeClass = 'positive';
                                elseif ($resultText === 'negative') $badgeClass = 'negative';

                                echo "<tr>
                                        <td>{$row['id']}</td>
                                        <td>{$row['pname']}</td>
                                        <td>{$row['hname']}</td>
                                        <td><span class='badge {$badgeClass}'>{$row['result']}</span></td>
                                      </tr>";
                            }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- JS -->
    <script src="assets/js/main.js"></script>
    <!-- Icons -->
    <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>
</body>
</html>
