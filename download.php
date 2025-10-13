<?php
// verify.php
// require 'vendor/autoload.php'; // Make sure you installed dompdf via Composer

use Dompdf\Dompdf;

// Fetch record
if (!isset($_GET['id'])) {
    die("Invalid request");
}

$host = 'localhost';
$db   = 'vaccination_db';
$user = 'root'; 
$pass = ''; 
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
try {
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);
} catch (PDOException $e) {
    die("<p style='color:red;'>Database connection failed: " . htmlspecialchars($e->getMessage()) . "</p>");
}

$stmt = $pdo->prepare("SELECT * FROM certificates WHERE id = ?");
$stmt->execute([$_GET['id']]);
$record = $stmt->fetch();

if (!$record) {
    die("Record not found");
}

// Function to generate HTML certificate
function generateCertificateHTML($record) {
    return "
    <html>
    <head>
        <style>
            body { font-family: Arial, sans-serif; background: #e2f7e1; padding: 50px; }
            .cert { max-width: 700px; margin: auto; padding: 30px; border: 2px solid #333; border-radius: 10px; background: #fff; }
            h2 { text-align: center; margin-bottom: 40px; }
            p { font-size: 1.2em; margin: 10px 0; }
        </style>
    </head>
    <body>
        <div class='cert'>
            <h2>Vaccination Certificate</h2>
            <p><strong>Name:</strong> " . htmlspecialchars($record['fullname']) . "</p>
            <p><strong>Email:</strong> " . htmlspecialchars($record['email']) . "</p>
            <p><strong>Dose Number:</strong> " . ucfirst(htmlspecialchars($record['dose'])) . "</p>
            <p><strong>Vaccine Type:</strong> " . ucfirst(htmlspecialchars($record['vaccine'])) . "</p>
            <p><strong>Vaccination Date:</strong> " . htmlspecialchars($record['vaccination_date']) . "</p>
        </div>
    </body>
    </html>";
}

// Handle PDF download
if (isset($_GET['download'])) {
    $dompdf = new Dompdf();
    $dompdf->loadHtml(generateCertificateHTML($record));
    $dompdf->setPaper('A4', 'portrait');
    $dompdf->render();

    $filename = "certificate_" . $record['id'] . ".pdf";

    header("Content-Type: application/pdf");
    header("Content-Disposition: attachment; filename=\"$filename\"");
    echo $dompdf->output();
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<title>Vaccination Certificate Verification</title>
<style>
body { font-family: Arial, sans-serif; background: #f0f4f8; padding: 20px; }
.cert { background: #fff; padding: 30px; border-radius: 10px; max-width: 700px; margin: auto; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
h2 { text-align: center; margin-bottom: 20px; }
p { font-size: 1.2em; margin: 10px 0; }
button { padding: 10px 20px; font-size: 1em; margin-top: 20px; cursor: pointer; }
</style>
</head>
<body>

<div class="cert">
<h2>Vaccination Certificate</h2>
<p><strong>Name:</strong> <?= htmlspecialchars($record['fullname']) ?></p>
<p><strong>Email:</strong> <?= htmlspecialchars($record['email']) ?></p>
<p><strong>Dose Number:</strong> <?= ucfirst(htmlspecialchars($record['dose'])) ?></p>
<p><strong>Vaccine Type:</strong> <?= ucfirst(htmlspecialchars($record['vaccine'])) ?></p>
<p><strong>Vaccination Date:</strong> <?= htmlspecialchars($record['vaccination_date']) ?></p>

<!-- Download Button -->
<form method="GET" action="">
    <input type="hidden" name="id" value="<?= $record['id'] ?>">
    <button type="submit" name="download" value="1">Download PDF</button>
</form>
</div>

</body>
</html>