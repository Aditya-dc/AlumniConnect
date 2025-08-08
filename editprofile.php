<?php 
include("dbconfig.php");
session_start();
if(!isset($_SESSION['user'])){
    header("location:login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Edit Profile | SRM Alumni</title>
    <link rel="stylesheet" href="css/editprofile.css" />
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
        <h1>Edit Profile</h1>
        <p>
          Edit your Profile or complete it for better reachability!
        </p>
         <?php
           if(isset($_SESSION['fail'])){
            echo '<p style="color: red;">' . $_SESSION['fail'] . '</p>';

            unset($_SESSION['fail']);
           }
           if(isset( $_SESSION['success'] )){
            echo '<p style="color: green;">' . $_SESSION['success'] . '</p>';

            unset($_SESSION['success']);
           }

          ?>
      </div>
    </section>
     <?php
       $email=$_SESSION['user'];
                $user_data_fetch="SELECT * FROM user WHERE email='$email'";
                $sqlexe=mysqli_query($conn,$user_data_fetch);
                $user_data=mysqli_fetch_assoc($sqlexe);
     ?>
    <!-- Overlapping Cards Section -->
    <section class="info-section">
      <div class="info-container">

        <!-- PROFILE PIC  -->
          <form action="updateprofile.php" method="POST" enctype="multipart/form-data" id="profilePicForm">
  <div class="profile-pic-upload">
    <label class="profile-pic-label">Profile Picture</label>

    <div class="profile-pic-preview-container">
      <img id="preview-image" src="<?php echo $user_data['user_image'] ?>" alt="Profile Picture Preview" />
    </div>

    <input type="file" id="profile_picture" name="profile_picture" accept="image/*" hidden onchange="handleFileChange(event)" />

    <button type="button" class="upload-btn p-btn" onclick="document.getElementById('profile_picture').click()">Upload Photo</button>
    <div style=" display: flex; gap: 10px;margin-top:-10px">
  <button type="submit" id="submitBtn" class="upload-btn p-btn" name="upload_profile_image" style="display: none;">Update</button>
  <button type="button" id="cancelBtn" class="upload-btn p-btn" style="display: none;" onclick="handleCancel()">Cancel</button>
</div>

  </form>
  <form action="updateprofile.php" method="POST">
  <button type="submit" class="upload-btn p-btn" id="removeBtn" style="margin-top: 20px;" name="remove_profile_image">Remove Photo</button>
   </form>
</div>


        <!-- CARD  -->
        <div class="card">
          <h2>Basics</h2>
          <form action="updateprofile.php" method="POST">
            <div class="name-input-container">
              <label for="Name" class="form-label">Name</label>
              <input type="text" name="name" placeholder="Name" value="<?php echo $user_data['name']?>" required/>
              
            </div>

            <div class="address-input-container">
              <label for="Address" class="form-label">Permanent Address</label>
              <input type="text" name="address" placeholder="Enter your Permanent Address" value="<?php echo $user_data['address']?>" />
            </div>

            <label for="email_input" class="form-label">Email Adress</label>
            <input
              type="text"
              id="email_input"
              name="email"
              placeholder="johndoe@gmail.com"
              value="<?php echo $user_data['email']?>"
              class="input-w-100"
              required
            />
            <label for="phone_input" class="form-label">Mobile Number</label>
            <input
              type="tel"
              id="phone_input"
              name="number"
              placeholder="9876543210"
              value="<?php echo $user_data['number']; ?>"
              pattern="[0-9]{10}"
              maxlength="10"
              class="input-w-100"
              
            />
           <small style="color: grey;">Enter exactly 10 digits</small>

            <label for="dob_input" class="form-label">Date Of Birth</label>
            <input
              type="date"
              id="dob_input"
              name="dob"
              placeholder="01/01/2000"
              value="<?php echo $user_data['dob']?>"
              class="input-w-100"
            />
            <label for="anniversary_input" class="form-label">Anniversary Date</label>
            <input
              type="date"
              id="anniversary_input"
              name="anniversary"
              placeholder="01/01/2000"
              value="<?php echo $user_data['anniversary']?>"
              class="input-w-100"
            />

            <!-- <label for="password_input" class="form-label"
              >Enter your password</label
            >
            <input
              type="text"
              id="password_input"
              name="password"
              placeholder="Enter your password"
              class="input-w-100"
            />

            <label for="confirm_password_input" class="form-label"
              >Confirm your password</label
            >
            <input
              type="text"
              id="confirm_password_input"
              name="confirm_password"
              placeholder="Confirm your password"
              class="input-w-100"
            /> -->
  
        </div>

        <div class="card">
          <h2>Professional Information</h2>
          
            <label for="current_company" class="form-label"
              >Current Company / Organization</label
            >
            <input
              type="text"
              name="organization"
              id="current_company"
              placeholder="Enter Details"
              value="<?php echo $user_data['organization']?>"
              class="input-w-100"
            />

            <label for="designation_input" class="form-label"
              >Designation</label
            >
            <input
              type="text"
              name="designation"
              id="designation_input"
              placeholder="Enter your Designation"
              value="<?php echo $user_data['designation']?>"
              class="input-w-100"
            />

            <label for="industry_input" class="form-label">Occupation</label>
            <input
              type="text"
              name="occupation"
              id="industry_input"
              placeholder="Enter your Occupation"
              value="<?php echo $user_data['occupation']?>"
              class="input-w-100"
            />
              
            <div class="city-input-container">
              <label for="City" class="form-label">City/Country</label>
              <input type="text" name="city" placeholder="Enter your City" value="<?php echo $user_data['city']?>"/>
              <input type="text" name="country" placeholder="Enter your Country" value="<?php echo $user_data['country']?>" />
            </div>
        </div>

        <div class="card">
          <h2>Academic Information</h2>
         
            <label for="batch_input" class="form-label">Batch</label>
            <input
              type="text"
              name="batch"
              id="batch_input"
              placeholder="Enter Passout Year (eg. 2026)"
              value="<?php echo $user_data['batch']?>"
              class="input-w-100"
              required
            />

           
          
            <label for="degree_input" class="form-label">Degree</label>
  <select name="degree" id="degree_input" class="input-w-100" >
    <option  <?php if ($user_data['degree']) echo 'selected'; ?>><?php echo $user_data['degree']?></option>
    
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


           
          </div>
          
            <!-- ADDED </FORM> (CHANGED) -->
        <button class="p-btn" name="edit_button">Save Changes</button></form> 
        <!-- <form action="delete_user.php" method="POST">
          <input type="hidden" name="user_id" value="echo $user_data['user_id']" >
          <button class="p-btn" name="delete_btn" >Delete Account</button> </form> -->

        <!-- (CHANGED) PASSWORD LOGIC copy paste the whole div, cuz some inline css changes are done -->
<div class="card" id="change-password-card" style="display: none;">
  <form style="display: flex; flex-direction: column;" action="updateprofile.php" method="POST">
              <h3>Change your Password</h3>
              
               <label for="current_password_input" class="form-label"
              >Enter your current password</label
            >
            <input
              type="password"
              id="current_password_input"
              name="current_password"
              placeholder="Enter your current password"
              class="input-w-100"
              required
            />
               <label for="new_password_input" class="form-label"
              >Enter your new password</label
            >
            <input
              type="password"
              id="new_password_input"
              name="new_password"
              placeholder="Enter your new password"
              class="input-w-100"
              required
            />

            <label for="confirm_password_input" class="form-label"
              >Confirm your password</label
            >
            <input
              type="password"
              id="confirm_password_input"
              name="confirm_password"
              placeholder="Confirm your password"
              class="input-w-100"
              required
            />
            <button class="p-btn" name="change_pwd_button" style="margin: auto; margin-top:20px; text-align: center;">Update Password</button>
          </form>
      </div>
      <div class="btn-container">
        <button class="p-btn" onclick="toggleChangePasswordCard()">Change Password</button>
      

      </div>
    </div>
    </section>

    <!-- FOOTER  -->

    <?php
    include("footer.php");
    ?>

    <script>
      // changed pwd logic
  function toggleChangePasswordCard() {
    const card = document.getElementById("change-password-card");
      console.log("Button clicked"); // add this
    card.style.display = card.style.display === "none" ? "block" : "none";
  }
//profile photo
const currentProfilePic = "<?= htmlspecialchars($user_data['user_image']) ?>";

  function handleFileChange(event) {
    const image = document.getElementById('preview-image');
    image.src = URL.createObjectURL(event.target.files[0]);
    document.getElementById('submitBtn').style.display = 'inline-block';
    document.getElementById('cancelBtn').style.display = 'inline-block';
    document.getElementById('removeBtn').style.display = 'none';

  }

  function handleCancel() {
    document.getElementById('profile_picture').value = '';
    document.getElementById('preview-image').src = currentProfilePic;
    document.getElementById('submitBtn').style.display = 'none';
    document.getElementById('cancelBtn').style.display = 'none';
    document.getElementById('removeBtn').style.display = 'inline-block';
  }
    </script>
  </body>
</html>