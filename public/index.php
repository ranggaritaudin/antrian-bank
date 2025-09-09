<?php
$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';
?>
<!DOCTYPE html>
<html lang="id">
<head>
   <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Index Page</title>
  <link rel="stylesheet" href="style.css">
  <meta charset="UTF-8">
  <title>Admin Antrian</title>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      display: flex;
    }
    .sidebar {
      width: 180px;
      background-color: #2c3e50;
      color: white;
      height: 120vh;
      padding: 10px;
    }
    .sidebar .user {
      display: flex;
      align-items: center;
      margin: 15px 0;
      padding: 10px;
      background: #34495e;
      border-radius: 5px;
    }
    .sidebar .user span {
      margin-left: 10px;
      font-size: 14px;
    }
    .sidebar input {
      width: 80%;
      padding: 5px;
      border: none;
      border-radius: 3px;
    }
    .sidebar ul {
      list-style: none;
      padding: 0;
    }
    .sidebar ul li {
      margin: 8px 0;
    }
    .sidebar ul li a {
      text-decoration: none;
      color: white;
      display: block;
      padding: 8px 12px;
      border-radius: 4px;
    }
    .sidebar ul li a.active, 
    .sidebar ul li a:hover {
      background: #2980b9;
    }
    .content {
      flex: 1;
      padding: 10px;
      background: #dcd6d6;
      min-height: 80vh;
    }
  </style>
</head>
<body>
  <!-- Sidebar -->
  <div class="sidebar">
    <h2>Admin Antrian</h2>
    <div class="user">
      <span>👤</span>
      <span>Yoga Dwi Saputra</span>
    </div>
    <div>
      <input type="text" placeholder="Search">
    </div>
    <ul>
      <li><a href="?page=dashboard" class="<?= ($page=='dashboard')?'active':'' ?>">Dashboard</a></li>
      <li><a href="?page=pegawai" class="<?= ($page=='pegawai')?'active':'' ?>">Data Pegawai</a></li>
      <li><a href="?page=daftar" class="<?= ($page=='daftar')?'active':'' ?>">Locked</a></li>
      <li><a href="?page=panggilan" class="<?= ($page=='panggilan')?'active':'' ?>">Panggilan Antrian</a></li>
    </ul>
  </div>
  <!-- Konten -->
  <div class="content">
    <?php
      if ($page == 'dashboard') {
      } elseif ($page == 'pegawai') {
        include "pegawai.php";
      }
    ?>
    <?php
      if ($page == 'index') {
      } elseif ($page == 'dashboard') {
        include "dashboard.php";
      }
    ?>
  </div>
</body>
</html>
