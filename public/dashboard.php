<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Dashboard</title>
  <!-- Link ke CSS yang dipisahkan -->
  <link rel="stylesheet" href="css/dashboard.css">
</head>
<body>
  <div class="header">
    <h2>Dashboard</h2>
    <div class="breadcrumb">
    </div>
  </div>

  <div class="container">
    <div class="card blue">
      <div class="card-content">
        <h3>150</h3>
        <p>New Orders</p>
      </div>
      <a href="index.php" class="card-footer">More info →</a>
    </div>

    <div class="card green">
      <div class="card-content">
        <h3>53%</h3>
        <p>Bounce Rate</p>
      </div>
      <a href="index.php" class="card-footer">More info →</a>
    </div>

    <div class="card yellow">
      <div class="card-content">
        <h3>44</h3>
        <p>User Registrations</p>
      </div>
      <a href="index.php" class="card-footer">More info →</a>
    </div>

    <div class="card red">
      <div class="card-content">
        <h3>65</h3>
        <p>Unique Visitors</p>
      </div>
      <a href="index.php" class="card-footer">More info →</a>
    </div>
  </div>
</body>
<head>
  <meta charset="UTF-8">
  <title>Dashboard Charts</title>
  <link rel="stylesheet" href="css/dashboard.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
  <div class="container">
    <!-- Card 1: Online Store Visitors -->
    <div class="card">
      <div class="card-header">
        <h3>Online Store Visitors</h3>
        <a href="#">View Report</a>
      </div>
      <div class="card-body">
        <h2>820</h2>
        <p>Visitors Over Time</p>
        <div class="trend positive">↑ 12.5% <span>Since last week</span></div>
        <canvas id="visitorsChart"></canvas>
        <div class="legend">
          <span class="this-week"></span> This Week
          <span class="last-week"></span> Last Week
        </div>
      </div>
    </div>

    <!-- Card 2: Sales -->
    <div class="card">
      <div class="card-header">
        <h3>Sales</h3>
        <a href="#">View Report</a>
      </div>
      <div class="card-body">
        <h2>$18,230.00</h2>
        <p>Sales Over Time</p>
        <div class="trend positive">↑ 33.1% <span>Since last month</span></div>
        <canvas id="salesChart"></canvas>
        <div class="legend">
          <span class="this-year"></span> This year
          <span class="last-year"></span> Last year
        </div>
      </div>
    </div>
  </div>

  <script>
    // Line Chart (Visitors)
    const ctx1 = document.getElementById('visitorsChart').getContext('2d');
    new Chart(ctx1, {
      type: 'line',
      data: {
        labels: ['18th', '20th', '22nd', '24th', '26th', '28th', '30th'],
        datasets: [
          {
            label: 'This Week',
            data: [100, 120, 160, 155, 165, 170, 150],
            borderColor: '#007bff',
            backgroundColor: 'transparent',
            borderWidth: 2,
            tension: 0.3,
            pointBackgroundColor: '#007bff'
          },
          {
            label: 'Last Week',
            data: [70, 85, 80, 82, 90, 88, 105],
            borderColor: '#adb5bd',
            backgroundColor: 'transparent',
            borderWidth: 2,
            tension: 0.3,
            pointBackgroundColor: '#adb5bd'
          }
        ]
      },
      options: {
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true } }
      }
    });

    // Bar Chart (Sales)
    const ctx2 = document.getElementById('salesChart').getContext('2d');
    new Chart(ctx2, {
      type: 'bar',
      data: {
        labels: ['JUN', 'JUL', 'AUG', 'SEP', 'OCT', 'NOV', 'DEC'],
        datasets: [
          {
            label: 'This year',
            data: [1000, 2000, 3000, 2500, 2700, 2400, 2900],
            backgroundColor: '#007bff'
          },
          {
            label: 'Last year',
            data: [600, 1600, 2700, 1900, 1700, 1500, 2000],
            backgroundColor: '#adb5bd'
          }
        ]
      },
      options: {
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true } }
      }
    });
  </script>
</body>
</html>
