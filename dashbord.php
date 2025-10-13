<?php
include "index.php";

// Connect to vaccination_db
$conn_vaccine = new mysqli("localhost", "root", "", "vaccination_db");
if ($conn_vaccine->connect_error) {
    die("Vaccination DB connection failed: " . $conn_vaccine->connect_error);
}

// Connect to covid_reports
$conn_covid = new mysqli("localhost", "root", "", "covid_reports");
if ($conn_covid->connect_error) {
    die("COVID reports DB connection failed: " . $conn_covid->connect_error);
}

// Fetch vaccination data
$result_reg = $conn_vaccine->query("SELECT COUNT(*) AS total FROM covin_reg");
$regCount = $result_reg->fetch_assoc()['total'];

$result_dose = $conn_vaccine->query("SELECT Vaccinations_dose, COUNT(*) AS count FROM covin_reg GROUP BY Vaccinations_dose");
$dose_counts = [];
while ($row = $result_dose->fetch_assoc()) {
    $dose_counts[$row['Vaccinations_dose']] = $row['count'];
}
$first_dose = $dose_counts['first'] ?? 0;
$second_dose = $dose_counts['second'] ?? 0;
$booster_dose = $dose_counts['Other'] ?? 0;

$result_partial = $conn_vaccine->query("SELECT COUNT(*) AS total FROM covin_reg WHERE age BETWEEN 12 AND 18");
$partiallyCount = $result_partial->fetch_assoc()['total'];

$result_full = $conn_vaccine->query("SELECT COUNT(*) AS total FROM covin_reg WHERE age >= 18");
$fullCount = $result_full->fetch_assoc()['total'];

// Fetch COVID report totals
$result_total_cases = $conn_covid->query("SELECT COUNT(*) AS total_cases FROM total_cases");
$covidTotalCases = $result_total_cases->fetch_assoc()['total_cases'] ?? 0;

$result_total_recoveries = $conn_covid->query("SELECT COUNT(*) AS total_recoveries FROM total_recoveries");
$covidTotalRecoveries = $result_total_recoveries->fetch_assoc()['total_recoveries'] ?? 0;

$result_total_deaths = $conn_covid->query("SELECT COUNT(*) AS total_deaths FROM total_deaths");
$covidTotalDeaths = $result_total_deaths->fetch_assoc()['total_deaths'] ?? 0;


$host = 'localhost';
$db = 'admin_panel';
$user = 'root'; // your db username
$pass = '';     // your db password

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch user data
$result = $conn->query("SELECT name, age, status FROM users");

// Close connections
$conn_vaccine->close();
$conn_covid->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Vaccination & COVID-19 Dashboard</title>
<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<!-- Leaflet CDN -->
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

<link rel="stylesheet" href="dashbord.css">
</head>
<body>

<header>
  <h1>COVID-19 Reports & Updates</h1>
</header>

<section>
  <h2>Vaccination Dashboard</h2>
  <div class="dashboard">
    <!-- Registrations -->
    <div class="card registrations">
      <h3>Registrations</h3>
      <div class="count"><?php echo $regCount; ?></div>
    </div>
    <!-- Vaccinations Dose -->
    <div class="card dose">
      <h3>Vaccinations Dose</h3>
      <div class="count">
        <div>First: <?php echo $first_dose; ?></div>
        <div>Second: <?php echo $second_dose; ?></div>
        <div>Booster: <?php echo $booster_dose; ?></div>
      </div>
    </div>
    <!-- Age 12-18 Vaccinated -->
    <div class="card age-group">
      <h3>12-18 Vaccinated</h3>
      <div class="count"><?php echo $partiallyCount; ?></div>
    </div>
    <!-- Age 18+ Vaccinated -->
    <div class="card age-group">
      <h3>18+ Vaccinated</h3>
      <div class="count"><?php echo $fullCount; ?></div>
    </div>
  </div>

  <h2>COVID-19 Reports</h2>
  <div class="summary-cards">
    <div class="summary-card">
      <h3>Total Cases</h3>
      <p><?php echo $covidTotalCases; ?></p>
    </div>
    <div class="summary-card">
      <h3>Total Recoveries</h3>
      <p><?php echo $covidTotalRecoveries; ?></p>
    </div>
    <div class="summary-card">
      <h3>Total Deaths</h3>
      <p><?php echo $covidTotalDeaths; ?></p>
    </div>
  </div>
</section>





<div class="table-container">
<h2>Vaccination Details</h2>
<table>
    <thead>
        <tr>
            <th>Name</th>
            <th>Age</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td><?= htmlspecialchars($row['age']) ?></td>
            <td><?= htmlspecialchars($row['status']) ?></td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>
</div>

<section>
  <h2>What's New / Updates (Visualized)</h2>
  <div class="charts-maps">
    <!-- Updates per Month Line Chart -->
    <div class="chart-box">
      <div class="box-title">Updates per Month</div>
      <canvas id="updatesLineChart"></canvas>
    </div>
    <!-- Updates by Region Pie Chart -->
    <div class="chart-box">
      <div class="box-title">Updates by Region</div>
      <canvas id="regionPieChart"></canvas>
    </div>
    <!-- Map of Regions with Updates -->
    <div class="map-box">
      <div class="box-title">Recent Updates Regions</div>
      <div id="updateRegionMap"></div>
    </div>
  </div>
</section>

<script>
  // Data for Updates per Month
  const updatesPerMonth = {
    labels: ['July 2023', 'August 2023', 'September 2023', 'October 2023'],
    data: [1, 1, 1, 1]
  };

  // Data for Updates by Region
  const regionData = {
    labels: ['Gujarat', 'Maharashtra', 'Delhi', 'Karnataka'],
    data: [2, 1, 1, 1]
  };

  // Initialize Line Chart
  const ctxLine = document.getElementById('updatesLineChart').getContext('2d');
  const updatesLineChart = new Chart(ctxLine, {
    type: 'line',
    data: {
      labels: updatesPerMonth.labels,
      datasets: [{
        label: 'Updates',
        data: updatesPerMonth.data,
        fill: true,
        backgroundColor: 'rgba(52, 152, 219, 0.2)',
        borderColor: '#3498db',
        tension: 0.4,
        pointBackgroundColor: '#2980b9',
        pointBorderColor: '#fff',
        pointHoverBackgroundColor: '#2980b9',
        pointHoverBorderColor: '#fff',
        pointRadius: 4,
        pointHoverRadius: 6
      }]
    },
    options: {
      responsive: true,
      plugins: {
        legend: { display: false },
        tooltip: { mode: 'index', intersect: false }
      },
      scales: {
        y: {
          beginAtZero: true,
          ticks: { precision: 0 }
        }
      }
    }
  });

  // Initialize Pie Chart
  const ctxPie = document.getElementById('regionPieChart').getContext('2d');
  const regionPieChart = new Chart(ctxPie, {
    type: 'pie',
    data: {
      labels: regionData.labels,
      datasets: [{
        data: regionData.data,
        backgroundColor: ['#e74c3c', '#f1c40f', '#2ecc71', '#9b59b6']
      }]
    },
    options: {
      responsive: true,
      plugins: {
        legend: { position: 'bottom' }
      }
    }
  });

  // Initialize Map
  const map = L.map('updateRegionMap').setView([22.5, 78], 5);
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '© OpenStreetMap contributors'
  }).addTo(map);

  // Regions with updates
  const regionsWithUpdates = [
    { name: 'Gujarat', coords: [22.2587, 71.1924], updates: 2 },
    { name: 'Maharashtra', coords: [19.7515, 75.7139], updates: 1 },
    { name: 'Delhi', coords: [28.6139, 77.2090], updates: 1 },
    { name: 'Karnataka', coords: [12.9716, 77.5946], updates: 1 }
  ];

  // Add markers
  regionsWithUpdates.forEach(region => {
    const marker = L.marker(region.coords).addTo(map);
    marker.bindPopup(`<b>${region.name}</b><br>Recent Updates: ${region.updates}`);
  });
</script>


<?php $conn->close(); ?>

<?php include "footer.php"; ?>
</body>
</html>