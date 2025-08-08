<?php
session_start();
include("dbconfig.php");
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Home | SRM Alumni</title>
    <link rel="stylesheet" href="css/index.css" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap"
      rel="stylesheet"
    />
  </head>

  <body>

    <!-- NAVBAR  -->
    <?php
    include("nav.php");
    ?>
    <!-- Hero Section -->
    <section class="hero-section">
      <div class="hero-section">
        <h1>From Campus to Community,<br>
            Always Together.</h1>
        <p>
            Stay connected with fellow alumni, discover exciting events, and contribute to our growing legacy
        </p>
       <div class="action-btn"> <?php
                  if(!isset($_SESSION['user'])){
                  echo'<a href="signup.php" class="sec-btn" >Register Now</a>';}
                  else{}
                  ?>
        <!-- <a href="" class="sec-btn" >Register Now</a> -->
        <a href="searchpage.php" class="sec-btn">Discover Alumni</a>
       </div>
      </div>
    </section>


    <!-- OVERLAPPING SEARCH SECTION  -->

    
    

      <!-- PROBLEM SECTION  -->
       <section class="problem-section" >
        <h1 id="problem-section-h1">Our Alumni Network</h1>

        <!-- BOX CONTAINER  -->
         <div class="grid-container">

         
        <div class="fragmented-grid" id="fragmentedGrid">

            <!-- CARDS  -->

<?php
include("dbconfig.php");

$alumni_sql = "SELECT * FROM alumni ORDER BY id DESC";
$alumni_result = $conn->query($alumni_sql);

if ($alumni_result && $alumni_result->num_rows > 0) {
    while ($row = $alumni_result->fetch_assoc()) {
        $photo = $row['photo'] ? "uploads/alumnis/" . $row['photo'] : "assets/avatar.png"; 
        $name = htmlspecialchars($row['name']);
        $designation = htmlspecialchars($row['designation']);
        $company = htmlspecialchars($row['company']);

        echo '
        <div class="fragmented-card">
          <div class="fragmented-circle" style="display: flex; justify-content: center; align-items: center;">
          <img src="' . $photo . '" style="width:100px; height:100px; object-fit:cover; border-radius:50%;">
          </div>
          <h3>' . $name . '</h3>
          <div class="job-detail" style="display:flex; flex-wrap:wrap; gap:4px;">
            <p style="margin:0; font-weight:600;">' . $designation . ' ,</p>
            <span style="font-size: 0.85em;overflow-wrap: anywhere; font-weight:600;">' . $company . '</span>
          </div>
        </div>';
    }
} else {
    echo "<p>No alumni to display.</p>";
}
?>

            
             
        </div>
       </section>



       <!-- SEARCH SECTION  -->

        <!-- Search Section -->
    <section class="search-section">
        <div class="search-container">
          <!-- <a href="#" class="p-btn">Search for Alumni</a> -->
          <h1>Search for Alumni</h1>
          <p>
            Quickly find and connect with alumni across the globe. Filter by
            batches, industries, or locations to grow your network effortlessly.
          </p>
        </div>
        <!-- <p class="p-leading">Search alumni by name, batch, branch, location, or company...</p> -->
        <a href="./searchpage.php" class="sec-btn">Search Alumni</a>


        </div>
      </section>   
    
      <!-- EVENTS SECTION   -->

    <section class="events-section">
      <H1>Discover Events</H1>
        
             <?php


$get_event="SELECT u.name, u.email, e.*
FROM event e
JOIN user u ON e.user_id = u.user_id
ORDER BY e.event_id DESC
LIMIT 3";
$event_result = mysqli_query($conn,$get_event );

if (mysqli_num_rows($event_result) > 0) {
    echo '<div class="cards-container">';
    while ($event_data = mysqli_fetch_assoc($event_result)) {
        $title = htmlspecialchars($event_data['title']);
        $description = htmlspecialchars($event_data['description']);
        $eventId = $event_data['event_id'];
 $filename = $event_data['image'];

if (!empty($filename) && file_exists("uploads/events/" . $filename)) {
    $imagePath = "uploads/events/" . $filename;
} else {
    $imagePath = "assets/sample.png";
}
       $user_id=$event_data['user_id'];
       $author_name=$event_data['name'];
         echo '
        <div class="card" data-id="' . $eventId . '">
            <img src="' . htmlspecialchars($imagePath) . '" alt="' . htmlspecialchars($title) . '">
            <div class="card-content">';
            if(isset($_SESSION['user']) && $_SESSION['user']==$event_data['email']){
             echo'<form action="profile.php" method="POST">
                <button style="
                background: transparent; cursor:pointer;
                "><span style="
                margin-top: 12px;
                font-size: 0.8rem;
                color: #555;
                font-style: italic;
                " class="author">~'.$author_name.'</span></button>
                </form>';}
            else{
              echo'<form action="showprofile.php?name='.  urlencode($author_name) .' " method="POST">
  <input type="hidden" name="user_id" value="'. $user_id .'">
 <button style="
                background: transparent; cursor:pointer;
                "><span style="
                margin-top: 12px;
                font-size: 0.8rem;
                color: #555;
                font-style: italic;
                " class="author">~'.$author_name.'</span></button>
</form>';
            }

            
                echo'<h3>' . $title . '</h3>
                <p>' . $description . '</p>
            </div>
        </div>';
    }
    echo '</div>';
} else {
  echo '<div class="cards-container">';
    // echo '<p>No events available.</p>';
}
?>

           <a href="eventpage.php" class="p-btn">Explore More</a>
           
        </div>
    </section>



     <!-- FOOTER  -->


     <?php
      include("footer.php");
     ?>

    
    <script>
      const grid = document.getElementById("fragmentedGrid");
      let scrollInterval;
    
      grid.addEventListener("mouseenter", () => {
        scrollInterval = setInterval(() => {
          grid.scrollLeft += 1; // Adjust scroll speed here
        }, 10); // Lower number = smoother but more CPU
      });
    
      grid.addEventListener("mouseleave", () => {
        clearInterval(scrollInterval);
      });
    </script>
    
  </body>
</html>
