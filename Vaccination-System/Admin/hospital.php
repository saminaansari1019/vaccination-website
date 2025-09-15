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
    <title>Hospital List | Vaccination System</title>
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
        .mainContent .btn {
            display: inline-block;
            padding: 10px 20px;
            background-color: var(--blue-accent);
            color: #fff;
            border-radius: 8px;
            text-decoration: none;
            margin-bottom: 20px;
            transition: 0.3s ease;
        }
        .mainContent .btn:hover {
            background-color: var(--blue);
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
        .btn-edit {
            background-color: var(--blue-accent);
            color: white;
        }
        .btn-view {
            background-color: var(--blue-light);
            color: var(--black1);
        }
        .btn-activate {
            background-color: #a3e635;
            color: black;
        }
        .btn-deactivate {
            background-color: #ef4444;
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
                <h2 class="title">List of Hospitals</h2>
                <a href="add_new_hospital.php" class="btn">Create New Hospital</a>

                <table>
                    <thead>
                        <tr>
                            <th>Id</th>
                            <th>Name</th>
                            <th>Phone Number</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            $query = "SELECT * FROM tbl_hospital";
                            $result = mysqli_query($connection,$query);
                            foreach($result as $row)
                            {
                                echo "<tr>
                                    <td>{$row['id']}</td>
                                    <td>{$row['name']}</td>
                                    <td>{$row['contact']}</td>
                                    <td>{$row['status']}</td>
                                    <td>
                                        <a href='edit_hospital.php?id={$row['id']}' class='btn-edit'>Edit</a>
                                        <a href='view_hospital.php?id={$row['id']}' class='btn-view'>View</a>";
                                        if($row['status'] == "deactivate") {
                                            echo "<a href='activate_hospital.php?id={$row['id']}' class='btn-activate'>Activate</a>";
                                        } else {
                                            echo "<a href='deactivate_hospital.php?id={$row['id']}' class='btn-deactivate'>Deactivate</a>";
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
</body>
</html>
