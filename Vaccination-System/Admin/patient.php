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
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Vaccination System</title>

  <!-- Theme Styles -->
  <link rel="stylesheet" href="assets/css/index.css" />
  <style>
    .mainContent {
      padding: 30px;
    }

    .mainContent .title {
      font-size: 35px;
      color: var(--blue-dark);
      margin-bottom: 20px;
    }

    .mainContent table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
      background-color: #fff;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    }

    .mainContent th,
    .mainContent td {
      border: 1px solid #ddd;
      padding: 12px;
      text-align: center;
      font-size: 16px;
    }

    .mainContent th {
      background-color: var(--blue);
      color: #fff;
    }

    .mainContent td a {
      padding: 6px 12px;
      text-decoration: none;
      background-color: var(--blue-accent);
      color: white;
      border-radius: 6px;
      transition: background 0.3s ease;
      display: inline-block;
    }

    .mainContent td a:hover {
      background-color: var(--blue-dark);
    }

    .mainContent .btn {
      display: inline-block;
      margin-top: 15px;
      padding: 10px 20px;
      background-color: var(--blue);
      color: #fff;
      text-decoration: none;
      border-radius: 8px;
      font-weight: 500;
      transition: 0.3s;
    }

    .mainContent .btn:hover {
      background-color: var(--blue-accent);
    }
  </style>
</head>
<body>
  <div class="container">
    <?php include("navigation.php"); ?>

    <!-- Main Section -->
    <div class="main">
      <div class="topbar">
        <div class="toggle">
          <ion-icon name="menu-outline"></ion-icon>
        </div>
        <div class="user">
          <a href="profile.php"><img src="assets/imgs/customer01.jpg" alt="Profile" /></a>
        </div>
      </div>

      <!-- Page Content -->
      <div class="mainContent">
        <h2 class="title">List of Patients</h2>

        <a href="add_new_patient.php" class="btn">Create New Patient</a>

        <table>
          <thead>
            <tr>
              <th>Id</th>
              <th>Name</th>
              <th>Phone Number</th>
              <th>City</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php
              $query = "SELECT tbl_patient.*, tbl_city.name as 'cname' FROM tbl_patient INNER JOIN tbl_city ON tbl_patient.cid = tbl_city.id";
              $result = mysqli_query($connection, $query);
              foreach ($result as $row) {
                echo "<tr>
                        <td>{$row['id']}</td>
                        <td>{$row['name']}</td>
                        <td>{$row['contact']}</td>
                        <td>{$row['cname']}</td>
                        <td>
                          <a href='edit_patient.php?id={$row['id']}'>Edit</a>&nbsp;
                          <a href='view_patient.php?id={$row['id']}'>View</a>
                        </td>
                      </tr>";
              }
            ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- Scripts -->
  <script src="assets/js/main.js"></script>
  <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
  <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>
</body>
</html>
