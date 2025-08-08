<?php
session_start();
if(isset($_SESSION['user'])){
  header("location:index.php");
}

?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login | SRM Alumni</title>
    <link rel="stylesheet" href="css/signup.css" />
    <!-- FONTS  -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap"
      rel="stylesheet"
    />
  </head>
  <body>
    <!-- Navbar -->
    <?php
include("nav.php");
    ?>
    <!-- Header Section -->
    <section class="header-section">
      <div class="header-container">
        <!-- <a href="#" class="p-btn">Search for Alumni</a> -->
        <h1>Sign Up</h1>
        <p>
          Become a part of our growing community. Register through the form
          below.
        </p>
        <p class="leading">
          Already have an account? <a href="login.php">Login</a>
        </p>
      </div>
    </section>

    <!-- Overlapping Cards Section -->
    <section class="info-section">
      <div class="info-container">
        <!-- CARD  -->
        <div class="card">
          <h2>Basics</h2>
          <?php
           if(isset($_SESSION['fail'])){
            echo '<p style="color: red;">' . $_SESSION['fail'] . '</p>';

            unset($_SESSION['fail']);
           }

          ?>
          <form action="signup_backend.php" method="POST">
            
              <label for="Name" class="form-label">Name</label>
              <input 
              type="text" 
              name="name" 
              placeholder="Name" 
              class="input-w-100"
              required
              />
            


            <label for="email_input" class="form-label">Email Adress</label>
            <input
              type="text"
              id="email_input"
              name="email"
              placeholder="johndoe@gmail.com"
              class="input-w-100"
              required
            />

            <label for="password_input" class="form-label"
              >Enter your password</label
            >
            <input
              type="password"
              id="password_input"
              name="password"
              placeholder="Enter your password"
              class="input-w-100"
              required
            />

            <label for="confirm_password_input" class="form-label"
              >Confirm your password</label
            >
            <input
              type="password"
              id="confirm_password_input"
              name="cpassword"
              placeholder="Confirm your password"
              class="input-w-100"
              required
            />
          
        </div>

        <!-- <div class="card">
          <h2>Professional Information</h2>
          
            <label for="current_company" class="form-label"
              >Current Company / Organization</label
            >
            <input
              type="text"
              name="current_company"
              id="current_company"
              placeholder="Enter Details"
              class="input-w-100"
            />

            <label for="designation_input" class="form-label"
              >Designation</label
            >
            <input
              type="text"
              name="Designation"
              id="designation_input"
              placeholder="Enter your Designation"
              class="input-w-100"
            />

            <label for="industry_input" class="form-label">Industry</label>
            <input
              type="text"
              name="Industry"
              id="industry_input"
              placeholder="Enter your Industry"
              class="input-w-100"
            />
          
        </div> -->

        <div class="card"> <!--  cronjob for automatic is_student update not set up -->
          <h2>Academic Information</h2>
          <label for="batch_input" class="form-label">Batch</label>
          <input
          type="text"
          name="Batch"
          id="batch_input"
          placeholder="Enter Passout Year (eg. 2026)"
          class="input-w-100"
          required
          />
          
           <label for="degree_input" class="form-label">Degree</label>
  <select name="degree" id="degree_input" class="input-w-100" required>
     <option value="" disabled selected hidden>Select Degree</option>
              <option>B.Tech - Artificial Engineering & Future Technologies</option>
              <option>B.Tech - Computer Science and Engineering - AI and Future Technologies</option>
              <option>B.Tech - Computer Science and Engineering - Software Product Engineering (Work Integrated Program)</option>
              <option>B.Tech - Computer Science and Engineering w/s DevSecOps</option>
              <option>B.Tech - Electronics and Communication Engineering W/S in Advanced Signal Processing with AI/ML</option>
              <option>B.Tech - Electronics and Communication Engineering W/S in Embedded Systems and IoT</option>
              <option>B.Tech - Electronics and Communication Engineering W/S in VLSI Design</option>
              <option>B.Tech - Mathematics and Computing</option>
              <option>B.Tech - Mechanical Engineering W/S in Automotive Engineering</option>
              <option>B.Tech - Microelectronics and Semiconductors</option>
              <option>B.Tech - Robotics and Automation</option>
              <option>B.Tech - Software Product Engineering</option>
              <option>B.Tech - Aerospace Engineering</option>
              <option>B.Tech - Automobile Engineering</option>
              <option>B.Tech - Biomedical Engineering</option>
              <option>B.Tech - Biotechnology</option>
              <option>B.Tech - Chemical Engineering</option>
              <option>B.Tech - Civil Engineering</option>
              <option>B.Tech - Computer Science and Engineering</option>
              <option>B.Tech - Electronics and Communication Engineering</option>
              <option>B.Tech - Computer Science and Business Systems</option>
              <option>B.Tech - Electrical and Electronics Engineering</option>
              <option>B.Tech - Electronics and Computer Engineering</option>
              <option>B.Tech - Information Technology</option>
              <option>B.Tech - Mechanical Engineering</option>
              <option>B.Tech - Mechatronics Engineering</option>
              <option>B.Tech - Nanotechnology</option>
              <option>B.Tech - Automation and Robotics</option>
              <option>B.Tech - Artificial Intelligence</option>
              <option>B.Tech - Electronics and Instrumentation Engineering</option>
              <option>B.Tech - Electric Vehicle Technology</option>
              <option>B.Tech - Biotechnology W/S in Genetic Engineering</option>
              <option>B.Tech - Biotechnology W/S in Regenerative Medicine</option>
              <option>B.Tech - Civil Engineering with Computer Applications</option>
              <option>B.Tech - CSE W/S in Big Data Analytics</option>
              <option>B.Tech - CSE W/S in Artificial Intelligence and Machine Learning</option>
              <option>B.Tech - CSE W/S in Block Chain Technology</option>
              <option>B.Tech - CSE W/S in Cloud Computing</option>
              <option>B.Tech - CSE W/S in Computer Networking</option>
              <option>B.Tech - CSE W/S in Cyber Security</option>
              <option>B.Tech - CSE W/S in Gaming Technology</option>
              <option>B.Tech - CSE W/S in Internet of Things (IoT)</option>
              <option>B.Tech - CSE W/S in Software Engineering</option>
              <option>B.Tech - CSE W/S in Information Technology</option>
              <option>B.Tech - ECE W/S in Cyber Physical Systems</option>
              <option>B.Tech - ECE W/S in Data Science</option>
              <option>B.Tech - Automobile Engineering W/S in Automotive Electronics</option>
              <option>B.Tech - Automobile Engineering W/S in Vehicle Testing</option>
              <option>B.Tech - Mechanical Engineering W/S in Artificial Intelligence and Machine Learning</option>
              <option>B.Tech - Mechatronics Engineering W/S in Robotics</option>
              <option>B.Tech - Electrical and Electronics Engineering W/S in Renewable Energy</option>
              <option>B.Tech - ECE W/S in Advanced Communication Systems</option>
              <option>B.Tech - Mechanical Engineering W/S in Robotics and Automation</option>
              <option>B.Tech - Mechanical Engineering W/S in Additive Manufacturing</option>
              <option>B.Tech - Civil Engineering W/S in Computer Aided Structural Engineering</option>
              <option>B.Tech - CSE W/S in Distributed and Cloud Computing</option>
              <option>B.Tech - CSE W/S in Data Science & Artificial Intelligence</option>
              <option>B.Tech - CSE W/S in Cloud Engineering and DevOps Automation</option>
              <option>B.Tech - Computer Science and Engineering (Data Science)</option>
              <option>B.Tech - Electronics Engineering (VLSI Design and Technology)</option>
              <option>B.Tech - Mechanical Engineering (Automation and Robotics)</option>
              <option>B.Tech - Mechatronics Engineering (Autonomous Driving Technology)</option>
              <option>B.Tech - Mechatronics Engineering (Immersive Technologies)</option>
              <option>B.Tech - Mechatronics Engineering (Industrial IOT and Systems Engineering)</option>
              <option>B.Tech - Biotechnology (Computational Biology)</option>
              <option>B.Tech - CSE W/S in Medical Engineering</option>

              <!-- M.Tech -->
              <option>M.Tech - Big Data Analytics</option>
              <option>M.Tech - Cloud Computing and Block Chain</option>
              <option>M.Tech - Computer Science and Engineering w/s Full Stack</option>
              <option>M.Tech - Data Engineering</option>
              <option>M.Tech - Embedded Systems and IoT</option>
              <option>M.Tech - Embedded Systems and VLSI Design</option>
              <option>M.Tech - Environmental and Sustainable Engineering</option>
              <option>M.Tech - Financial Technologies</option>
              <option>M.Tech - Materials and Manufacturing Technology</option>
              <option>M.Tech - Biomedical Engineering</option>
              <option>M.Tech - Biotechnology</option>
              <option>M.Tech - Automotive Hybrid Systems Engineering</option>
              <option>M.Tech - Chemical Engineering</option>
              <option>M.Tech - Cloud Computing</option>
              <option>M.Tech - Computer Aided Design</option>
              <option>M.Tech - Computer Science and Engineering</option>
              <option>M.Tech - Construction Engineering and Management</option>
              <option>M.Tech - Electronics and Control Engineering</option>
              <option>M.Tech - Embedded System Technology</option>
              <option>M.Tech - Environmental Engineering</option>
              <option>M.Tech - Food and Nutritional Biotechnology</option>
              <option>M.Tech - Food Safety and Quality Management</option>
              <option>M.Tech - Genetic Engineering</option>
              <option>M.Tech - Information Security and Cyber Forensics</option>
              <option>M.Tech - Nanotechnology</option>
              <option>M.Tech - Power Electronics and Drives</option>
              <option>M.Tech - Power Systems</option>
              <option>M.Tech - Robotics</option>
              <option>M.Tech - Solar Energy</option>
              <option>M.Tech - Structural Engineering</option>
              <option>M.Tech - VLSI Design</option>
              <option>M.Tech - Internet of Things</option>
              <option>M.Tech - Mechatronics Engineering</option>
              <option>M.Tech - Electric Vehicle Technology</option>
              <option>M.Tech - Data Science</option>
              <option>M.Tech - Cyber Security</option>
              <option>M.Tech - Artificial Intelligence and Machine Learning</option>
              <option>M.Tech - Automation and Robotics</option>
              <option>M.Tech - Automotive Technology</option>
              <option>M.Tech - Thermal Engineering</option>
              <option>M.Tech - Civil (Structural Engineering)</option>
              <option>M.Tech - Microelectronics and VLSI Design</option>
              <option>M.Tech - Production Engineering</option>
              <option>M.Tech - Computer Science and Engineering (Big Data Analytics)</option>
              <option>M.Tech - Geotechnical Engineering</option>
              <option>M.Tech - Remote Sensing and GIS</option>
              <option>M.Tech - Wireless Communication Technology</option>
              <option>M.Tech - Aerospace Engineering</option>
              <option>M.Tech - Computer Science and Engineering w/s in AIML</option>

              <!-- M.Tech (Integrated) -->
              <option>M.Tech (Integrated) in Artificial Intelligence</option>
              <option>M.Tech (Integrated) in Material Science and Engineering</option>
              <option>M.Tech (Integrated) in Computer Science and Engineering</option>
              <option>M.Tech (Integrated) in Mechanical Engineering</option>
              <option>M.Tech (Integrated) in CSE W/S in Cognitive Computing</option>
              <option>M.Tech (Integrated) in CSE W/S in Cyber Security & Digital Forensics</option>
              <option>M.Tech (Integrated) in ECE W/S in Micro Electronics System Design</option>
              <option>M.Tech (Integrated) in CSE W/S in Data Science</option>
              <option>M.Tech (Integrated) in CSE W/S in Artificial Intelligence and Machine Learning</option>

              <!-- B.Arch -->
              <option>B.Arch - Architecture</option>

              <!-- B.Des -->
              <option>B.Des - Interior Design</option>

              <!-- M.Arch -->
              <option>M.Arch - Architectural Design</option>

              <!-- M.Des -->
              <option>M.Des - Public Space Design</option>

              <!-- Advanced PG Diploma -->
              <option>Advanced PG Diploma - Life Science Technology</option>

              <!-- Allied Health Services / B.Sc UG -->
              <option>B.Sc - Medical Record Science</option>
              <option>B.Sc - Clinical Nutrition and Dietetics</option>
              <option>B.Sc - Critical Care Technology</option>
              <option>B.Sc - Medical Laboratory Technology</option>
              <option>B.Sc - Renal Dialysis Technology</option>
              <option>B.Sc - Respiratory Therapy</option>

              <!-- B.Optom -->
              <option>B.Optom - Optometry</option>

              <!-- B.Pharm -->
              <option>B.Pharm - Bachelor of Pharmacy</option>

              <!-- Nursing / Diploma -->
              <option>Diploma - General Nursing and Midwifery</option>

              <!-- Nursing / PBB.Sc. -->
              <option>PBB.Sc. - Nursing</option>

              <!-- Nursing / P.B.Diploma -->
              <option>P.B.Diploma - Critical Care Nursing</option>
              <option>P.B.Diploma - Emergency and Disaster Nursing</option>
              <option>P.B.Diploma - Operation Room Nursing</option>

              <!-- Public Health / Int. MPH -->
              <option>Int. MPH - Integrated Master of Public Health (Five-year integrated program)</option>

              <!-- Fellowship -->
              <option>Fellowship - Emergency Medicine</option>

              <!-- M.Sc. -->
              <option>M.Sc. - Community Health Nursing</option>
              <option>M.Sc. - Nurse Practitioner in Critical Care</option>
              <option>M.Sc. - Obstetrics and Gynaecology Nursing</option>
              <option>M.Sc. - Psychiatric Nursing</option>

              <!-- MPH -->
              <option>MPH - Master of Public Health</option>

              <!-- PGDCE -->
              <option>PCDE - Post Graduate Diploma in Clinical Embryology</option>
              <option>Certificate Course in Psychological Counselling in Reproductive Medicine</option>
              <option>Fellowship - Reproductive Medicine</option>


      
  </select>



          
          <!-- <div class="student-radio">
            <p>Are you a student?</p>
            
            <label>
              <input type="radio" name="student" value="yes" required />
              Yes </label
              ><br />
              
              <label>
                <input type="radio" name="student" value="no" />
                No
              </label>
            </div> -->
        </div>
          
          <button class="p-btn" name="register">Register</button>
        </div>
      </form>
      </section>

    <!-- FOOTER  -->

    <?php
    include("footer.php");
    ?>

  
  </body>
</html>
