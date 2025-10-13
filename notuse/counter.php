<?php
session_start();

$message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Server-side validation for phone number
    $phone = $_POST["phone"] ?? '';
    if (!preg_match('/^\d{10}$/', $phone)) {
        $message = "Invalid phone number. It must be exactly 10 digits.";
    } else {
        $conn = new mysqli("localhost", "root", "", "vaccination_db");
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        // Get form data
        $fullname = $_POST["fullname"] ?? '';
        $age = $_POST["age"] ?? '';
        $gender = $_POST["gender"] ?? '';
        $email = $_POST["email"] ?? '';
        $Vaccinations_dose = $_POST["dose"] ?? '';
        $preferred_date = $_POST["date"] ?? '';

        // Prepare statement
        $stmt = $conn->prepare("INSERT INTO covin_reg (fullname, age, gender, phone, email, Vaccinations_dose, preferred_date) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sisssss", $fullname, $age, $gender, $phone, $email, $Vaccinations_dose, $preferred_date);

        if ($stmt->execute()) {
            // Save user data in session
            $_SESSION['user_profile'] = [
                'fullname' => $fullname,
                'age' => $age,
                'gender' => $gender,
                'phone' => $phone,
                'email' => $email,
                'dose' => $Vaccinations_dose,
                'date' => $preferred_date
            ];
            // Redirect to profile page
            header("Location: profile.php");
            exit();
        } else {
            $message = "Error: " . $stmt->error;
        }

        $stmt->close();
        $conn->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>COVID-19 Registration Form</title>
<link rel="stylesheet" href="reg1.css">
<script>
function validateForm() {
    const phoneInput = document.forms[0]["phone"].value.trim();
    const phonePattern = /^\d{10}$/;

    if (!phonePattern.test(phoneInput)) {
        alert("Invalid phone number. It must be exactly 10 digits.");
        return false; // prevent form submission
    }
    return true; // allow form submission
}
</script>
</head>
<body>

<div class="formbox">
    <h2>COVID-19 Registration</h2>
    <form action="" method="POST" onsubmit="return validateForm()">
        <label>Full Name:</label>
        <input type="text" name="fullname" required>

        <label>Age:</label>
        <input type="number" name="age" required>

        <label>Gender:</label>
        <select name="gender" required>
            <option value="">Select</option>
            <option value="Male">Male</option>
            <option value="Female">Female</option>
            <option value="Other">Other</option>
        </select>

        <label>Phone Number:</label>
        <input type="text" name="phone" required pattern="\d{10}" title="Enter exactly 10 digits">

        <label>Email:</label>
        <input type="email" name="email" required>

        <label>Preferred Date:</label>
        <input type="date" name="date" required>

        <label>Vaccinations Dose:</label>
        <select name="dose" required>
            <option value="">Select</option>
            <option value="first">First dose</option>
            <option value="second">Second dose</option>
            <option value="Other">Booster dose</option>
        </select>

        <input type="submit" value="Register">
    </form>
</div>

<?php if ($message): ?>
<script>
    alert("<?php echo addslashes($message); ?>");
</script>
<?php endif; ?>

</body>
</html>