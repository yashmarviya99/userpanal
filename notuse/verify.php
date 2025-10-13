<?php
// Include database connection
$host = 'localhost';
$dbname = 'vaccination_db';
$username = 'root'; // replace with your DB username
$password = ''; // replace with your DB password

$conn = new mysqli($host, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Retrieve form data
    $fullname = $conn->real_escape_string($_POST['fullname']);
    $email = $conn->real_escape_string($_POST['email']);
    $dose = $conn->real_escape_string($_POST['dose']);
    $vaccine = $conn->real_escape_string($_POST['vaccine']);
    $date = $conn->real_escape_string($_POST['date']);

    // Insert into database
    $sql = "INSERT INTO verify (fullname, email, dose, vaccine, date) VALUES ('$fullname', '$email', '$dose', '$vaccine', '$date')";

    if ($conn->query($sql) === TRUE) {
        // Retrieve the inserted record for display
        $last_id = $conn->insert_id;
        $result = $conn->query("SELECT * FROM verify WHERE id = $last_id");
        if ($result && $row = $result->fetch_assoc()) {
            // Assign data to variables for JavaScript
            $certData = [
                'fullname' => $row['fullname'],
                'email' => $row['email'],
                'dose' => $row['dose'],
                'vaccine' => $row['vaccine'],
                'date' => $row['date']
            ];
        }
    } else {
        $message = "Error: " . $sql . "<br>" . $conn->error;
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Vaccination Certificate Generator</title>
<style>
   /* body {
    font-family: Arial, sans-serif;
    background-color: #f4f6f8;
    margin: 0;
    padding: 20px;
  } */

  h2 {
    text-align: center;
    color: #2c3e50;
  }

  .form-container {
    max-width: 600px;
    margin: 20px auto;
    background: #ffffff;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
  }

  form {
    display: flex;
    flex-direction: column;
  }

  label {
    margin-top: 10px;
    font-weight: bold;
  }

  input[type="text"], input[type="email"], input[type="date"], select {
    width: 100%;
    padding: 8px;
    margin-top: 5px;
    border-radius: 4px;
    border: 1px solid #ccc;
  }

  button {
    margin-top: 15px;
    padding: 10px;
    background-color: #27ae60;
    color: white;
    border: none;
    border-radius: 4px;
    font-size: 16px;
    cursor: pointer;
  }

  button:hover {
    background-color: #219150;
  }

  #certificateContainer {
    display: none;
    margin: 20px auto;
    max-width: 600px;
  }

  #certificate {
    width: 100%;
    padding: 20px;
    border: 2px solid #2ecc71;
    border-radius: 10px;
    background-color: #fff;
    position: relative;
  }

  #certificate h2 {
    text-align: center;
    color: #27ae60;
  }

  #certificate p {
    font-size: 16px;
    margin: 10px 0;
  }

  #downloadBtn {
    display: block;
    margin: 20px auto;
    padding: 10px 20px;
    background-color: #2980b9;
    color: white;
    border: none;
    border-radius: 4px;
    font-size: 16px;
    cursor: pointer;
  }

  #downloadBtn:hover {
    background-color: #1f6391;
  }
</style>
</head>
<body>

<h2>Vaccination Certificate</h2>

<div class="form-container">
  <form id="vaccForm" method="POST" action="">
    <label for="fullname">Full Name</label>
    <input type="text" id="fullname" name="fullname" placeholder="Enter your full name" required />

    <label for="email">Email Address</label>
    <input type="email" id="email" name="email" placeholder="Enter your email" required />

    <label for="dose">Dose Number</label>
    <select id="dose" name="dose" required>
      <option value="">Select dose</option>
      <option value="Dose 1">Dose 1</option>
      <option value="Dose 2">Dose 2</option>
      <option value="Booster">Booster Dose</option>
    </select>

    <label for="vaccine">Vaccine Type</label>
    <select id="vaccine" name="vaccine" required>
      <option value="">Select vaccine</option>
      <option value="Covishield">Covishield</option>
      <option value="Covaxin">Covaxin</option>
      <option value="Pfizer">Pfizer</option>
      <option value="Moderna">Moderna</option>
      <option value="Sputnik V">Sputnik V</option>
      <option value="Other">Other</option>
    </select>

    <label for="date">Vaccination Date</label>
    <input type="date" id="date" name="date" required />

    <button type="submit">Generate Certificate</button>
  </form>
</div>

<?php if (isset($certData)) : ?>
<div id="certificateContainer" style="display:block;">
<?php else : ?>
<div id="certificateContainer" style="display:none;">
<?php endif; ?>
  <div id="certificate">
    <h2>COVID-19 Vaccination Certificate</h2>
    <p><strong>Name:</strong> <span id="certName"><?php echo htmlspecialchars($certData['fullname'] ?? ''); ?></span></p>
    <p><strong>Email:</strong> <span id="certEmail"><?php echo htmlspecialchars($certData['email'] ?? ''); ?></span></p>
    <p><strong>Dose:</strong> <span id="certDose"><?php echo htmlspecialchars($certData['dose'] ?? ''); ?></span></p>
    <p><strong>Vaccine:</strong> <span id="certVaccine"><?php echo htmlspecialchars($certData['vaccine'] ?? ''); ?></span></p>
    <p><strong>Date:</strong> <span id="certDate"><?php echo htmlspecialchars($certData['date'] ?? ''); ?></span></p>
    <p style="text-align:center; margin-top:30px;">This is to certify that the above individual has received the COVID-19 vaccine as specified.</p>
  </div>
  <button id="downloadBtn">Download Certificate</button>
</div>

<!-- Include html2canvas library for capturing the certificate as image -->
<script src="https://cdn.jsdelivr.net/npm/html2canvas@1.4.1/dist/html2canvas.min.js"></script>
<script>
  // Populate certificate data if available
  <?php if (isset($certData)) : ?>
    const certData = <?php echo json_encode($certData); ?>;
    document.getElementById('certName').textContent = certData.fullname;
    document.getElementById('certEmail').textContent = certData.email;
    document.getElementById('certDose').textContent = certData.dose;
    document.getElementById('certVaccine').textContent = certData.vaccine;
    document.getElementById('certDate').textContent = certData.date;
  <?php endif; ?>

  // Show certificate container if data exists
  const container = document.getElementById('certificateContainer');
  if (typeof certData !== 'undefined') {
    container.style.display = 'block';
  }

  document.getElementById('downloadBtn').addEventListener('click', function() {
    const certificate = document.getElementById('certificate');

    html2canvas(certificate).then(canvas => {
      const dataURL = canvas.toDataURL('image/png');

      // Create a download link
      const link = document.createElement('a');
      link.href = dataURL;
      link.download = 'Vaccination_Certificate.png';
      document.body.appendChild(link);
      link.click();
      document.body.removeChild(link);
    });
  });
</script>



</body>
</html>