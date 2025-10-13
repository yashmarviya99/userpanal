<?php

session_start();

// Database connection
$conn = new mysqli("localhost", "root", "", "vaccination_db");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Server-side validation for phone number
    $phone = $_POST["phone"] ?? '';
    if (!preg_match('/^\d{10}$/', $phone)) {
        $message = "Invalid phone number. It must be exactly 10 digits.";
    } else {
        // Get form data
        $fullname = $_POST["fullname"] ?? '';
        $age = $_POST["age"] ?? '';
        $gender = $_POST["gender"] ?? '';
        $email = $_POST["email"] ?? '';
        $Vaccinations_dose = $_POST["dose"] ?? '';
        $preferred_date = $_POST["date"] ?? '';

        // Check if user already logged in (by email)
        if (isset($_SESSION['user_email']) && $_SESSION['user_email'] === $email) {
            $message = "You are already registered and logged in.";
        } else {
            // Insert into database
            $stmt = $conn->prepare("INSERT INTO covin_reg (fullname, age, gender, phone, email, Vaccinations_dose, preferred_date) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("sisssss", $fullname, $age, $gender, $phone, $email, $Vaccinations_dose, $preferred_date);
            if ($stmt->execute()) {
                // Save user info in session
                $_SESSION['user'] = [
                    'fullname' => $fullname,
                    'age' => $age,
                    'gender' => $gender,
                    'phone' => $phone,
                    'email' => $email,
                    'dose' => $Vaccinations_dose,
                    'date' => $preferred_date
                ];
                $_SESSION['user_email'] = $email;
                // Redirect to refresh and show profile
                header("Location: " . $_SERVER['PHP_SELF']);
                exit();
            } else {
                $message = "Error: " . $stmt->error;
            }
            $stmt->close();
        }
    }
}

// Handle logout
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    session_destroy();
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>COVID-19 Registration</title>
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

    <!-- <h2>COVID-19 User Registration</h2> -->

    <!-- "Back to Home" link -->


    <?php if (isset($_SESSION['user'])): ?>
        <div class="container">
            <div class="profile">
                <h3>Welcome, <?php echo htmlspecialchars($_SESSION['user']['fullname']); ?>!</h3>
                <p><strong>Email:</strong> <?php echo htmlspecialchars($_SESSION['user']['email']); ?></p>
                <p><strong>Age:</strong> <?php echo htmlspecialchars($_SESSION['user']['age']); ?></p>
                <p><strong>Gender:</strong> <?php echo htmlspecialchars($_SESSION['user']['gender']); ?></p>
                <p><strong>Phone:</strong> <?php echo htmlspecialchars($_SESSION['user']['phone']); ?></p>
                <p><strong>Dose:</strong> <?php echo htmlspecialchars($_SESSION['user']['dose']); ?></p>
                <p><strong>Preferred Date:</strong> <?php echo htmlspecialchars($_SESSION['user']['date']); ?></p>
                <form method="GET" action="">

                    <div class="back-home">
                        <a href="home.php">Back to Home</a>
                    </div>
                    <input type="hidden" name="action" value="logout" />
                    <button type="submit" id="logoutBtn">Logout</button>
                </form>
            </div>
        </div>
    <?php else: ?>
        <div class="container" id="registrationContainer">

            <h2>COVID-19 User Registration</h2>
            <form method="POST" action="" onsubmit="return validateForm()">
                <label>Full Name:</label>
                <input type="text" name="fullname" required />

                <label>Age:</label>
                <input type="number" name="age" required />

                <label>Gender:</label>
                <select name="gender" required>
                    <option value="">Select</option>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                    <option value="Other">Other</option>
                </select>

                <label>Phone Number:</label>
                <input type="text" name="phone" required />

                <label>Email:</label>
                <input type="email" name="email" required />

                <label>Preferred Date:</label>
                <input type="date" name="date" required />

                <label>Vaccination Dose:</label>
                <select name="dose" required>
                    <option value="">Select</option>
                    <option value="first">First dose</option>
                    <option value="second">Second dose</option>
                    <option value="Other">Booster dose</option>
                </select>

                <input type="submit" value="Register" />
            </form>
        </div>
    <?php endif; ?>

    <?php
    // Show alert if there's a message
    if ($message) {
        echo "<script>alert('" . addslashes($message) . "');</script>";
    }
    ?>

</body>

</html>