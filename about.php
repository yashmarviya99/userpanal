<?php
include("index.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>COVID Vaccination Info</title>
<!-- Google Fonts for a modern look -->
<link rel="preconnect" href="https://fonts.googleapis.com" />
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet" />

<link rel="stylesheet" href="about.css">
</head>
<body>

<!-- Section: Free Prevention Dose -->
<section class="section" style="background-color:#e8f5e9; border-radius:10px;">
  <div class="flex">
    <div class="content">
      <h1>Free COVID Prevention Dose</h1>
      <p>Now Prevention dose for the 18-59 age group is available free of cost at Government Vaccination Centers. Book your slot now and stay protected!</p>
      <a href="reg2.php" class="btn">Book Your Slot</a>
    </div>
    <div class="img-container">
      <img src="project/dose1.png" alt="Vaccination Illustration" />
    </div>
  </div>
</section>

<!-- Section: Report Side Effect -->
<section class="section" style="background-color:#fff3e0; margin-top:40px;">
  <div class="flex">
    <div class="img-container">
      <img src="project/report.png" alt="Healthcare Illustration" />
    </div>
    <div class="content">
      <h2>Report Side Effect</h2>
      <p>If you've experienced any side effects after COVID-19 vaccination, report them easily via Co-WIN using your registered mobile number. Help us monitor vaccine safety!</p>
      <a href="vercerti.php" class="btn">Report Now</a>
    </div>
  </div>
</section>

<!-- Section: Children Vaccination -->
<section class="section" style="background-color:#e0f7fa; margin-top:40px;">
  <h2 style="text-align:center; margin-bottom:30px;">Children Vaccination</h2>
  <div class="flex">
    <div class="content">
      <ul>
        <li>Covovax vaccine is now available for children aged 12+ in private vaccination centers. The interval between doses is 21 days.</li>
        <li>Children aged 12-14 are eligible for the Corbevax vaccine in both government and private centers, with a 28-day gap between doses.</li>
        <li>Covaxin is available for children aged 15+ in both centers, with a 4-6 week gap between doses. Both online and walk-in options are available.</li>
      </ul>
      <div style="text-align:center;">
        <a href="reg2.php" class="btn">Book Your Slot</a>
      </div>
    </div>
    <div class="img-container">
      <img src="project/dose3.png" alt="Children Vaccination" />
    </div>
  </div>
</section>

<!-- Section: Share Your Vaccination Status -->
<section class="section" style="background-color:#f1f8e9; margin-top:40px;">
  <div class="flex">
    <div class="img-container">
      <img src="project/dose4.png" alt="Share Vaccination Status" />
    </div>
    <div class="content">
      <h2>Share Your Vaccination Status</h2>
      <p>Be a fighter! Share your vaccination status on social media to encourage others to join India's fight against COVID-19. Every share counts!</p>
      <a href="reg2.php" class="btn">Share Your Status</a>
    </div>
  </div>
</section>

<!-- Include footer -->
<?php include("footer.php"); ?>

<!-- Optional: Add some spacing at the bottom -->
<div style="height:50px;"></div>

</body>
</html>