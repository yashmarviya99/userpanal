<?php
session_start();

if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}
$loggedIn = isset($_SESSION['user_profile']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, 
initial-scale=1.0" />
<title>User Profile</title>
<style>
    /* Style same as previous or customize as needed */
</style>
</head>
<body>

<div style="text-align: right; 
padding: 10px; background:#222;">
    <?php if ($loggedIn): ?>
        <a href="?logout=true" 
        style="color:#fff;
         text-decoration:none;">Logout</a>
    <?php else: ?>
        <!-- If not logged in, show no logout link -->
        <!-- Optionally, can show login/register links -->
    <?php endif; ?>
</div>

<div style="max-width: 600px; 
margin: 50px auto; 
background:#fff; 
padding:30px; 
border-radius:10px;
 box-shadow:0 0 10px rgba(0,0,0,0.1);">
<?php if ($loggedIn): ?>
    <?php $user = $_SESSION['user_profile']; ?>
    <h2 style="text-align:center;">Your Profile</h2>
    <p><strong>Full Name:</strong> <?php echo htmlspecialchars($user['fullname']); ?></p>
    <p><strong>Age:</strong> <?php echo htmlspecialchars($user['age']); ?></p>
    <p><strong>Gender:</strong> <?php echo htmlspecialchars($user['gender']); ?></p>
    <p><strong>Phone:</strong> <?php echo htmlspecialchars($user['phone']); ?></p>
    <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
    <p><strong>Preferred Date:</strong> <?php echo htmlspecialchars($user['date']); ?></p>
    <p><strong>Dose:</strong> <?php echo htmlspecialchars($user['dose']); ?></p>
    <a href="home.php"
     style="display:inline-block; 
     margin-top:20px;
      padding:10px 20px;
       background:#007BFF;
        color:#fff; 
        border-radius:5px;
         text-decoration:none;">Back to Registration</a>
<?php else: ?>
    <h2 style="text-align:center;">
        Register / Sign In</h2>
    <p style="text-align:center;">
        Please register or sign in to 
        view your profile.</p>
    <div style="text-align:center;">
        <a href="reg2.php" 
        style="margin:10px;
         padding:10px 20px;
          background:#007BFF;
           color:#fff; 
           border-radius:5px; 
           text-decoration:none;">Register/Sign In</a>
        
        <a href="home.php" 
        style="margin:10px; 
        padding:10px 20px;
         background:#007BFF; 
         color:#fff;
          border-radius:5px;
           text-decoration:none;">Back to home</a>

    </div>
<?php endif; ?>
</div>

</body>
</html>