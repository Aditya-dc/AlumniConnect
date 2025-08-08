<?php
session_start();
include("dbconfig.php");
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Events | SRM Alumni</title>
    <link rel="stylesheet" href="css/eventspage.css" />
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
        <h1>Discover our Alumni Events</h1>
        <p>
            Discover our alumni events: connect, celebrate, network, grow, reunite, inspire.
        </p>
       
      </div>
    </section>
    
    
    <!-- EVENTS SECTION   -->
    
    
    <section class="events-section">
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
    echo '<div class="no-events" style="
    margin-top: 200px;
    font-size: 1.5em;
    text-align: center;
    font-weight: 600;
    color: #555555;
">No events available.</div>';

}
?>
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
