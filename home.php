<?php
include("index.php");

?>
<?php
// Connect to the database
$conn = new mysqli("localhost", "root", "", "vaccination_db");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch total doses
$result_total = $conn->query("SELECT COUNT(*) AS total FROM covin_reg");
$total_vaccinations = ($result_total->fetch_assoc())['total'] ?? 0;

// Fetch today's vaccinations
$today_date = date('Y-m-d');
$result_today = $conn->query("SELECT COUNT(*) AS 
today FROM covin_reg WHERE preferred_date = '$today_date'");
$today_vaccinations = ($result_today->fetch_assoc())['today'] ?? 0;

// Close the connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Vaccination Dashboard</title>

<!-- Google Fonts -->
<link rel="preconnect" href="https://fonts.googleapis.com" />
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
<link
  href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900&display=swap"
  rel="stylesheet"
/>

<link rel="stylesheet" href="home.css">
</head>
<body>

<!-- Cover Image -->
<img src="project/corona.jpg" alt="Banner" class="banner-img" />
<!-- Stats Section -->
<div class="stats">
  <div class="stat-card">
    <h1>TOTAL VACCINATION DOSES</h1>
    <h2><?php echo $total_vaccinations; ?></h2>
  </div>
  <div class="stat-card">
    <h1>VACCINATIONS DONE TODAY</h1>
    <h2><?php echo $today_vaccinations; ?></h2>
  </div>
</div>

<!-- View More Button -->
<div class="view-more-btn">
  <button>
    <h4>VIEW MORE</h4>
  </button>
</div>

<!-- Steps -->
<div class="steps-container">
  <!-- Step 1 -->
  <div class="step-card" onclick="openPDF('project/book.pdf')">
    <div class="step-header">Step 1</div>
    <div class="step-body">
      <img src="project/dose4.png" alt="Step 1" />
      <p>Book an Appointment on Co-WIN</p>
    </div>
    <div class="step-footer">How to Book</div>
  </div>
  <!-- Step 2 -->
  <div class="step-card" onclick="openPDF('project/dos_dont.png')">
    <div class="step-header">Step 2</div>
    <div class="step-body">
      <img src="project/dosdonts.jpg" alt="Step 2" />
      <p>Get Vaccinated Safely</p>
    </div>
    <div class="step-footer">Dos and Don'ts</div>
  </div>
  <!-- Step 3 -->
  <div class="step-card" onclick="openPDF('reg2.php')">
    <div class="step-header">Step 3</div>
    <div class="step-body">
      <img src="project/reg.jpg" alt="Step 3" />
      <p>Download Your Certificate</p>
    </div>
    <div class="step-footer">Get Your Certificate</div>
  </div>
</div>

<script>
  function openPDF(filePath) {
    window.open(filePath, "_blank");
  }
</script>

<div class="search-section">
    <h1>Search Your Nearest Vaccination Center</h1>
    <p>Get a preview list of the nearest centers and check availability of vaccination slots</p>
    <a href="Reg2.php">Register / Sign In</a>

    <div class="search-controls">
      <select id="state">
        <option value="">Select Your State</option>
        <option value="Delhi">Delhi</option>
        <option value="Maharashtra">Maharashtra</option>
        <option value="Gujrat">Gujrat</option>
        <option value="Karnataka">Karnataka</option>
        <option value="Assam">Assam</option>
        <option value="Bihar">Bihar</option>
        <option value="Goa">Goa</option>
        <option value="Haryana">Haryana</option>
        <option value="Kerala">Kerala</option>
        <option value="Punjab">Punjab</option>
        <option value="Rajasthan">Rajasthan</option>
        <option value="Tamil Nadu">Tamil Nadu</option>
        <option value="Telangana">Telangana</option>
        <option value="Uttar Pradesh">Uttar Pradesh</option>
      </select>

      <select id="district">
        <option value="">Select District</option>
      </select>
      
      <!-- Search Button -->
      <button id="searchBtn" onclick="searchCenters()">Search</button>
    </div>
  </div>

  <script>
    // District coordinates object
    const districtCoordinates = {

//      districtCoordinates:
// આ એક object છે જેમાં દરેક જિલ્લામાં latitude અને longitude (અક્ષાંશ અને રેખાંશ) મૂલ્યો છે.
// ઉદાહરણ તરીકે, 'Delhi' માટે 'Center Delhi' ના latitude અને longitude છે.
      // Delhi
      'Center Delhi': { lat: 28.6353, lng: 77.2310 },
      'East Delhi': { lat: 28.6625, lng: 77.2998 },
      'New Delhi': { lat: 28.6139, lng: 77.2090 },
      'West Delhi': { lat: 28.6353, lng: 77.0700 },
      // Maharashtra
      'Ahmednagar': { lat: 19.0958, lng: 74.7498 },
      'Bhandara': { lat: 21.1500, lng: 79.6540 },
      'Gondia': { lat: 21.4622, lng: 80.1844 },
      'Jalna': { lat: 19.8392, lng: 75.8808 },
      'Latur': { lat: 18.3997, lng: 76.5584 },
      'Mumbai': { lat: 19.0760, lng: 72.8777 },
      'Nashik': { lat: 19.9975, lng: 73.7898 },
      'Puna': { lat: 18.5204, lng: 73.8567 },
      // Gujarat
      'Ahmedabad': { lat: 23.0225, lng: 72.5714 },
      'Bhavnagar': { lat: 21.7645, lng: 72.1518 },
      'Gandhinagar': { lat: 23.2156, lng: 72.6369 },
      'Jamnagar': { lat: 22.4700, lng: 70.0700 },
      'Junagadh': { lat: 21.5222, lng: 70.4579 },
      'Porbandar': { lat: 21.6417, lng: 69.6220 },
      'Rajkot': { lat: 22.3039, lng: 70.8022 },
      'Surat': { lat: 21.1702, lng: 72.8311 },
      'Vadodara': { lat: 22.3089, lng: 73.1812 },
      // Karnataka
      'Bagalkot': { lat: 16.1774, lng: 75.6958 },
      'BBMP': { lat: 12.9716, lng: 77.5946 },
      'Belgaum': { lat: 15.8520, lng: 74.4944 },
      'Dharwad': { lat: 15.4569, lng: 75.0078 },
      'Kolar': { lat: 13.1324, lng: 78.1334 },
      'Tumkur': { lat: 13.3419, lng: 77.1216 },
      'Udupi': { lat: 13.3400, lng: 74.7460 },
      // Assam
      'Baksa': { lat: 26.5500, lng: 91.4167 },
      'Dhubri': { lat: 26.0564, lng: 89.9870 },
      'Golaghat': { lat: 26.4901, lng: 93.9734 },
      'Hailakandi': { lat: 24.2695, lng: 92.5764 },
      'Kamrup Rural': { lat: 26.2000, lng: 91.6667 },
      'Nalbari': { lat: 26.3000, lng: 91.5667 },
      // Bihar
      'Aurangabad': { lat: 24.7942, lng: 85.4200 },
      'Bhojpur': { lat: 25.4167, lng: 84.6930 },
      'Gopalganj': { lat: 26.4750, lng: 84.4450 },
      'Madhepura': { lat: 25.9990, lng: 86.7700 },
      'Nalanda': { lat: 25.1362, lng: 85.4558 },
      'Patna': { lat: 25.5941, lng: 85.1376 },
      // Goa
      'North Goa': { lat: 15.5730, lng: 73.8133 },
      'South Goa': { lat: 15.1592, lng: 73.0069 },
      // Haryana
      'Bhiwani': { lat: 28.7986, lng: 76.1288 },
      'Gurgaon': { lat: 28.4595, lng: 77.0266 },
      'Karnal': { lat: 29.6857, lng: 76.9890 },
      'Nuh': { lat: 27.2418, lng: 78.0650 },
      'Panipat': { lat: 29.3900, lng: 76.9700 },
      'Sirsa': { lat: 29.5350, lng: 75.0289 },
      // Kerala
      'Alappuzha': { lat: 9.4916, lng: 76.3384 },
      'Idukki': { lat: 9.8667, lng: 76.8333 },
      'Kollam': { lat: 8.8932, lng: 76.6141 },
      'Palakkad': { lat: 10.7865, lng: 76.6542 },
      'Wayanad': { lat: 11.6102, lng: 76.1324 },
      // Punjab
      'Amritsar': { lat: 31.6340, lng: 74.8723 },
      'Fazilka': { lat: 30.3993, lng: 74.0516 },
      'Ludhiana': { lat: 30.9010, lng: 75.8573 },
      'Moga': { lat: 30.8270, lng: 75.1650 },
      'Tarn Taran': { lat: 31.6358, lng: 74.9121 },
      // Rajasthan
      'Ajmer': { lat: 26.4499, lng: 74.6399 },
      'Jaipur': { lat: 26.9124, lng: 75.7873 },
      'Jaisalmer': { lat: 26.9157, lng: 70.9083 },
      'Jodhpur': { lat: 26.2389, lng: 73.0243 },
      'Udaipur': { lat: 24.5728, lng: 73.6919 },
      // Tamil Nadu
      'Ariyalur': { lat: 11.0847, lng: 79.0944 },
      'Erode': { lat: 11.3410, lng: 77.7170 },
      'Karur': { lat: 10.9596, lng: 78.0820 },
      'Madurai': { lat: 9.9252, lng: 78.1193 },
      'Tenkasi': { lat: 8.9563, lng: 77.3121 },
      'Theni': { lat: 9.5612, lng: 77.6473 },
      'Tiruppur': { lat: 10.7905, lng: 77.3600 },
      // Telangana
      'Hyderabad': { lat: 17.3850, lng: 78.4867 },
      'Mancherial': { lat: 18.8722, lng: 78.9439 },
      'Mulugu': { lat: 17.5793, lng: 79.6117 },
      'Warangal': { lat: 17.9689, lng: 79.5933 },
      // Uttar Pradesh
      'Amroha': { lat: 28.8665, lng: 78.4660 },
      'Banada': { lat: 26.8472, lng: 80.9462 },
      'Etah': { lat: 27.6167, lng: 78.9750 },
      'Gonda': { lat: 27.1863, lng: 81.9748 },
      'Mohobo': { lat: 26.8840, lng: 80.6063 },
      'Unnao': { lat: 26.5400, lng: 80.4872 }
    };

    // State to Districts mapping
    const districtsByState = {
      'Delhi': ['Center Delhi', 'East Delhi', 'New Delhi', 'West Delhi'],
      'Maharashtra': ['Ahmednagar', 'Bhandara', 'Gondia', 'Jalna', 'Latur', 'Mumbai', 'Nashik', 'Puna'],
      'Gujrat': ['Ahmedabad', 'Bhavnagar', 'Gandhinagar', 'Jamnagar', 'Junagadh', 'Porbandar', 'Rajkot', 'Surat', 'Vadodara'],
      'Karnataka': ['Bagalkot', 'BBMP', 'Belgaum', 'Dharwad', 'Kolar', 'Tumkur', 'Udupi'],
      'Assam': ['Baksa', 'Dhubri', 'Golaghat', 'Hailakandi', 'Kamrup Rural', 'Nalbari'],
      'Bihar': ['Aurangabad', 'Bhojpur', 'Gopalganj', 'Madhepura', 'Nalanda', 'Patna'],
      'Goa': ['North Goa', 'South Goa'],
      'Haryana': ['Bhiwani', 'Gurgaon', 'Karnal', 'Nuh', 'Panipat', 'Sirsa'],
      'Kerala': ['Alappuzha', 'Idukki', 'Kollam', 'Palakkad', 'Wayanad'],
      'Punjab': ['Amritsar', 'Fazilka', 'Ludhiana', 'Moga', 'Tarn Taran'],
      'Rajasthan': ['Ajmer', 'Jaipur', 'Jaisalmer', 'Jodhpur', 'Udaipur'],
      'Tamil Nadu': ['Ariyalur', 'Erode', 'Karur', 'Madurai', 'Tenkasi', 'Theni', 'Tiruppur'],
      'Telangana': ['Hyderabad', 'Mancherial', 'Mulugu', 'Warangal'],
      'Uttar Pradesh': ['Amroha', 'Banada', 'Etah', 'Gonda', 'Mohobo', 'Unnao']
    };

    // Populate districts based on state selection
    document.getElementById('state').addEventListener('change', function () {
      const state = this.value;
      const districtSelect = document.getElementById('district');
      districtSelect.innerHTML = '<option value="">Select District</option>';
      if (districtsByState[state]) {
        districtsByState[state].forEach(distr => {
          const option = document.createElement('option');
          option.value = distr;
          option.textContent = distr;
          districtSelect.appendChild(option);
        });
      }
    });

    // Function to trigger search, called on button click
    function searchCenters() {
      const district = document.getElementById('district').value;
      if (!district) {
        alert('Please select a district');
        return;
      }
      const coords = districtCoordinates[district];
      if (coords) {
        alert(`Location: ${district} (${coords.lat}, ${coords.lng})`);
        // You can replace this alert with your logic, e.g., redirect, AJAX call, or map update
      } else {
        alert('Coordinates not available for this district.');
      }
    }
  </script>

  <!-- Optional: Trigger search from PHP (e.g., after form submit) -->
  <?php
    // Example: if you want to trigger searchCenters() after page load from PHP
    // echo "<script>searchCenters();</script>";
  ?>
  <!-- Map Embed -->
  <div class="map">
    <iframe
      src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2563.9271002518567!2d8.047797676376494!3d50.01272157151196!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x47bdeba479fb45b5%3A0xbb6e9a33ddeb00e6!2sJames%20Consulting!5e0!3m2!1sen!2sin!4v1748255656859!5m2!1sen!2sin"
      width="100%" height="250" style="border:0;" allowfullscreen="" loading="lazy"
      referrerpolicy="no-referrer-when-downgrade"></iframe>
  </div>
</div>

<script>
  function searchCenters() {
    const state = document.getElementById("state").value;
    const district = document.getElementById("district").value;
    if (state === "Select Your State" || district === "Select District") {
      alert("Please select both state and district.");
    } else {
      alert(`Searching centers in ${district}, ${state}...`);
      // You can add actual search logic here
    }
  }
</script>

<?php include("footer.php"); ?>