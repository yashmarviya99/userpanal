 <?php
    include("index.php");
    ?>
    
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="faq.css">
</head>

<body>
 

    <div class="faq-container">
        <h1>COVID-19 Frequently Asked Questions</h1>

        <div class="faq-item">
            <button class="faq-question">What is COVID-19?</button>
            <div class="faq-answer">
                <p>COVID-19 is a respiratory illness caused by the coronavirus SARS-CoV-2.</p>
            </div>
        </div>

        <div class="faq-item">
            <button class="faq-question">How does COVID-19 spread?</button>
            <div class="faq-answer">
                <p>It mainly spreads through respiratory droplets when an infected person coughs or sneezes.</p>
            </div>
        </div>

        <div class="faq-item">
            <button class="faq-question">What are the symptoms of COVID-19?</button>
            <div class="faq-answer">
                <p>Common symptoms include fever, cough, fatigue, and difficulty breathing.</p>
            </div>
        </div>

        <div class="faq-item">
            <button class="faq-question">Is a COVID vaccine scheduled anytime soon?</button>
            <div class="faq-answer">
                <p>Yes, vaccine trials are under different stages of finalization.
                    Government of India is geared to launch a vaccine for COVID 19 soon.
                    For more information and updates</p>
            </div>
        </div>

        <div class="faq-item">
            <button class="faq-question">Will COVID 19 vaccine be given to everyone simultaneously?</button>
            <div class="faq-answer">
                <p>The first group includes healthcare and frontline workers.
                    The second group to receive COVID 19 vaccine will be persons over 50 years of
                    age and persons under 50 years with comorbid conditions.</p>
            </div>
        </div>

        <div class="faq-item">
            <button class="faq-question">Is it mandatory to take the vaccine?</button>
            <div class="faq-answer">
                <p>Vaccination for COVID-19 is voluntary. However, it is advisable to receive the complete schedule of
                    COVID-19 vaccine for protecting one-self against this disease and also to limit the spread of this
                    disease to the close contacts
                    including family members, friends, relatives and co-workers.</p>
            </div>
        </div>
        <div class="faq-item">
            <button class="faq-question">Will the vaccine be safe as it is being tested and introduced in a
                short span of time?</button>
            <div class="faq-answer">
                <p>Vaccines will be introduced in the country only after
                    the regulatory bodies clear it based on its safety and efficacy.</p>
            </div>
        </div>

        <div class="faq-item">
            <button class="faq-question">Can a person presently having COVID-19 (confirmed or suspected)
                infection be vaccinated?</button>
            <div class="faq-answer">
                <p>Person with confirmed or suspected COVID-19 infection may increase the risk of spreading the
                    same to others at vaccination site. For this reason, infected individuals should defer
                    vaccination for 14 days after symptoms
                    resolution.</p>

            </div>
        </div>

        <div class="faq-item">
            <button class="faq-question">Is it necessary for a COVID recovered person to take the vaccine?</button>
            <div class="faq-answer">
                <p>Yes, it is advisable to receive complete schedule of COVID vaccine irrespective of past history of infection with COVID-19.
                     This will help in developing a strong immune response against the disease.</p>

            </div>
        </div>

        <div class="faq-item">
            <button class="faq-question">Out of the multiple vaccines available, how is one or more vaccine chosen for administration?</button>
            <div class="faq-answer">
                <p>The safety and efficacy data from clinical trials of vaccine candidates are examined by Drug regulator of our country before granting the license for the same. Hence, 
                all the COVID-19 vaccines that receive license will have comparable safety and efficacy. </p>

            </div>
        </div>
      </div>
    </div>

    <!-- Add more questions here -->

  </div>

    <script>
        // Simple JavaScript to toggle answer visibility
        const questions = document.querySelectorAll('.faq-question');

        questions.forEach(question => {
            question.addEventListener('click', () => {
                const answer = question.nextElementSibling;
                answer.style.display = answer.style.display === 'block' ? 'none' : 'block';
            });
        });
    </script>
  <?php
    include("footer.php");
  ?>
</body>
</html>