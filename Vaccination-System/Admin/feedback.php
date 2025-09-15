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
    <title>Feedback List | Vaccination System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- CSS -->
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
        }
        td a {
            padding: 6px 12px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 0.9rem;
            margin: 2px;
            display: inline-block;
        }
        .btn-show {
            background-color: #a3e635;
            color: black;
        }
        .btn-hide {
            background-color: #ef4444;
            color: white;
        }
        .status-visible {
            font-weight: bold;
            color: #38b000;
        }
        .status-hidden {
            font-weight: bold;
            color: #e63946;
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
            <h2 class="title"><i class="fas fa-comments"></i> List of Feedback</h2>
            <table>
                <thead>
                    <tr>
                        <th>Id</th>
                        <th>Patient Name</th>
                        <th>Message</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = "SELECT tbl_feedback.*, tbl_patient.name as pname FROM tbl_feedback 
                              INNER JOIN tbl_patient ON tbl_feedback.p_id = tbl_patient.id";
                    $result = mysqli_query($connection, $query);
                    foreach ($result as $row) {
                        echo "<tr>
                                <td>{$row['id']}</td>
                                <td>{$row['pname']}</td>
                                <td>{$row['message']}</td>
                                <td>";
                        echo ($row['status'] == "hide")
                            ? "<span class='status-hidden'>Hidden</span>"
                            : "<span class='status-visible'>Visible</span>";
                        echo "</td>
                              <td>";
                        if ($row['status'] == "hide") {
                            echo "<a href='show_feedback.php?id={$row['id']}' class='btn-show'>Show</a>";
                        } else {
                            echo "<a href='hide_feedback.php?id={$row['id']}' class='btn-hide'>Hide</a>";
                        }
                        echo "</td></tr>";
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
<!-- FontAwesome for icon -->
<script src="https://kit.fontawesome.com/your-awesome-kit.js" crossorigin="anonymous"></script>
</body>
</html>
