<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("location:login.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>SRM Admin Portal</title>
  <link rel="stylesheet" href="css/admin-portal.css">
</head>
<body>
  <h1 style="display: inline;">Admin Portal</h1>
  <a href="logout.php"> <button id="logout-gtn" style="float: right;">Logout</button></a>
  <button id="logout-gtn" style="float: right;"  onclick="toggleChangePasswordCard()">Change Password</button>
  <?php
           if(isset($_SESSION['fail'])){
            echo '<p style="color: red; text-align: right;margin-right:20px;">' . $_SESSION['fail'] . '</p>';

            unset($_SESSION['fail']);
           }
           if(isset( $_SESSION['success'] )){
            echo '<p style="color: green; text-align: right;margin-right:30px;">' . $_SESSION['success'] . '</p>';

            unset($_SESSION['success']);
           }

          ?>
          <a href="index.php"> <button id="logout-gtn" style="float: right;">Home</button></a>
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
            <button class="p-btn" name="admin_change_pwd_button" style="margin: auto; margin-top:20px; text-align: center;">Update Password</button>
          </form></div>

  <!-- Alumni Details -->
  <h2>Alumni Details</h2>
  <!-- <button class="btn-add" onclick="toggleForm('alumniForm')">Add New</button> -->
  <!-- <div class="add-form" id="alumniForm">
    <button class="close-btn" onclick="toggleForm('alumniForm')">X</button>
    <label for="alumniName">Name</label>
    <input type="text" id="alumniName" />

    <label for="alumniEmail">Email</label>
    <input type="email" id="alumniEmail" />

    <label for="alumniPassword">Password</label>
    <input type="text" id="alumniPassword" />

    <label for="alumniBatch">Batch</label>
    <input type="text" id="alumniBatch" />

    <label for="alumniBranch">Branch</label>
    <input type="text" id="alumniBranch" />

   
    <input type="text" id="alumniSpec" />

    <label for="alumniAddress">Permanent Address</label>
    <input type="text" id="alumniAddress" />

    <label for="alumniCompany">Current Company</label>
    <input type="text" id="alumniCompany" />

    <label for="alumniDesignation">Designation</label>
    <input type="text" id="alumniDesignation" />

    <label for="alumniOccupation">Occupation</label>
    <input type="text" id="alumniOccupation" />

    <label>Spouse Title</label>
    <div class="radio-group">
      <label><input type="radio" name="spouseTitle" value="Mr." style="transform: scale(1.2); width: calc(100%);"> Mr.</label>
      <label><input type="radio" name="spouseTitle" value="Mrs."> Mrs.</label>
    </div>

    <label for="alumniSpouseName">Spouse Name</label>
    <input type="text" id="alumniSpouseName" />

    <label for="alumniSpouseBD">Spouse Birthday</label>
    <input type="date" id="alumniSpouseBD" />

    <label for="alumniAnniversary">Anniversary</label>
    <input type="date" id="alumniAnniversary" />

    <label for="alumniStudent">Are they a Student?</label>
    <select id="alumniStudent">
      <option value="true">Yes</option>
      <option value="false">No</option>
    </select>

    <button onclick="addAlumni()">Submit</button>
  </div> -->
<?php
include("dbconfig.php");


$limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;// no of users per page
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;
$searchQuery = isset($_GET['query']) ? trim($_GET['query']) : '';

// Bluiding where clause
$where = "WHERE name != 'admin'";
if (!empty($searchQuery)) {
  $safeQuery = mysqli_real_escape_string($conn, $searchQuery);
  $where .= " AND name LIKE '%$safeQuery%'";
}

//total matching accounts
$countSql = "SELECT COUNT(*) AS total FROM user $where";
$countResult = mysqli_query($conn, $countSql);
$totalRows = mysqli_fetch_assoc($countResult)['total'];
$totalPages = ceil($totalRows / $limit);

// pagination data
$sql = "SELECT * FROM user $where ORDER BY name LIMIT $limit OFFSET $offset";
$result = mysqli_query($conn, $sql);
?>

<!-- Search form -->
<form method="GET" action="">
  <input type="text" name="query" placeholder="Search by name..." value="<?= htmlspecialchars($searchQuery) ?>">
  <button type="submit">Search</button>
</form>
  <table id="alumniTable">
    <thead>
      <tr>
        <th>Photo</th>
        <th>Name</th>
        <th>Email</th>
        <th>Number</th>
        <th>DOB</th>
        <th>Batch</th>
        <th>Branch</th>
        <th>Permanent Address</th>
        <th>City</th>
        <th>Country</th>
        <th>Current Company</th>
        <th>Designation</th>
        <th>Occupation</th>
        <!-- <th>Spouse Title</th>
        <th>Spouse Name</th>
        <th>Spouse Birthday</th> -->
        <th>Anniversary</th>
        <th>Student</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
        <?php if (mysqli_num_rows($result) > 0): ?>
      <?php while ($row = mysqli_fetch_assoc($result)): ?>
        <tr>
          <td><img src="<?= htmlspecialchars($row['user_image']) ?>" alt="Event Image" width="100"></td>
          <td><?= htmlspecialchars($row['name']) ?></td>
          <td><?= htmlspecialchars($row['email']) ?></td>
          <td><?= htmlspecialchars($row['number']) ?></td>
          <td><?= htmlspecialchars($row['dob']) ?></td>
          <td><?= htmlspecialchars($row['batch']) ?></td>
          <td><?= htmlspecialchars($row['degree']) ?></td> 
          <td><?= htmlspecialchars($row['address']) ?></td>
          <td><?= htmlspecialchars($row['city']) ?></td>
          <td><?= htmlspecialchars($row['country']) ?></td>
          <td><?= htmlspecialchars($row['organization']) ?></td>
          <td><?= htmlspecialchars($row['designation']) ?></td>
          <td><?= htmlspecialchars($row['occupation']) ?></td>
          <td><?= htmlspecialchars($row['anniversary']) ?></td>
          <td><?= htmlspecialchars($row['is_student']) ?></td>
          <td><form method="POST" action="delete_user.php" onsubmit="return confirm('Do you really want to delete this user?');">
  <input type="hidden" name="user_id" value="<?= $row['user_id'] ?>">
  <button type="submit" name="delete_user_btn" class="delete-btn">DELETE</button>
</form></td>
        </tr>
      <?php endwhile; ?>
    <?php else: ?>
      <tr><td colspan="15">No results found.</td></tr>
    <?php endif; ?>
  </tbody>
</table>

<!-- Pagination controls -->
<div class="pagination" style="text-align: center; margin-top: 15px;">
  <?php if ($page > 1): ?>
    <a href="?page=<?= $page - 1 ?>&query=<?= urlencode($searchQuery) ?>">&laquo; Prev</a>
  <?php endif; ?>

  <?php for ($i = 1; $i <= $totalPages; $i++): ?>
    <a href="?page=<?= $i ?>&query=<?= urlencode($searchQuery) ?>" <?= $i == $page ? 'style="font-weight:bold; text-decoration: underline;"' : '' ?>>
      <?= $i ?>
    </a>
  <?php endfor; ?>

  <?php if ($page < $totalPages): ?>
    <a href="?page=<?= $page + 1 ?>&query=<?= urlencode($searchQuery) ?>">Next &raquo;</a>
  <?php endif; ?>
</div>


  <!-- Event Details -->
  <h2>Event Details</h2>
  <!-- <button class="btn-add" onclick="toggleForm('eventForm')">Add New Event</button> -->
  <!-- <div class="add-form" id="eventForm">
    <button class="close-btn" onclick="toggleForm('eventForm')">X</button>
    <label for="eventName">Event Name</label>
    <input type="text" id="eventName" />

    <label for="eventDesc">Description</label>
    <input type="text" id="eventDesc" />

    <label for="eventImg">Image URL</label>
    <input type="text" id="eventImg" />

    <label for="eventAuthor">Author Name</label>
    <input type="text" id="eventAuthor" />

    <label for="eventUpload">Upload Poster</label>
    <input type="file" id="eventUpload" accept="image/*" />

    <button onclick="addEvent()">Submit Event</button>
  </div> -->
<?php
  $eventLimit = isset($_GET['event_limit']) ? (int)$_GET['event_limit'] : 10;//evetns per page
$eventPage = isset($_GET['event_page']) ? (int)$_GET['event_page'] : 1;
$eventOffset = ($eventPage - 1) * $eventLimit;
$eventSearchQuery = isset($_GET['event_query']) ? trim($_GET['event_query']) : '';

// --- Build WHERE clause ---
$eventWhere = "WHERE 1";
if (!empty($eventSearchQuery)) {
  $safeEventQuery = mysqli_real_escape_string($conn, $eventSearchQuery);
  $eventWhere .= " AND title LIKE '%$safeEventQuery%'";
}

// --- Count total matching records ---
$eventCountSql = "SELECT COUNT(*) AS total FROM event $eventWhere";
$eventCountResult = mysqli_query($conn, $eventCountSql);
$eventTotalRows = mysqli_fetch_assoc($eventCountResult)['total'];
$eventTotalPages = ceil($eventTotalRows / $eventLimit);

// --- Fetch paginated data ---
$eventSql = "SELECT * FROM event $eventWhere ORDER BY title LIMIT $eventLimit OFFSET $eventOffset";
$eventResult = mysqli_query($conn, $eventSql);
?>

<!-- Search form -->
<form method="GET" action="">
  <input type="text" name="event_query" placeholder="Search by event name..." value="<?= htmlspecialchars($eventSearchQuery) ?>">
  <button type="submit">Search</button>
</form>

<!-- Events table -->
<table id="eventTable">
  <thead>
    <tr>
      <th>Event Name</th>
      <th>Description</th>
      <th>Image</th>
      <!-- <th>Author</th> -->
      <th>Actions</th>
    </tr>
  </thead>
  <tbody>
    <?php if (mysqli_num_rows($eventResult) > 0): ?>
      <?php while ($row = mysqli_fetch_assoc($eventResult)): ?>
        <tr>
          <td><?= htmlspecialchars($row['title']) ?></td>
          <td><?= htmlspecialchars($row['description']) ?></td>
          <td><img src="uploads/events/<?= htmlspecialchars($row['image']) ?>" alt="Event Image" width="100"></td>
          
          <td><form method="POST" action="delete_event.php" onsubmit="return confirm('Do you really want to delete this event?');">
  <input type="hidden" name="event_id" value="<?= $row['event_id'] ?>">
  <button type="submit" name="delete_event_btn" class="delete-btn">DELETE</button>
</form></td>
        </tr>
      <?php endwhile; ?>
    <?php else: ?>
      <tr><td colspan="5">No events found.</td></tr>
    <?php endif; ?>
  </tbody>
</table>

<!-- Pagination controls -->
<div class="pagination" style="text-align: center; margin-top: 15px;">
  <?php if ($eventPage > 1): ?>
    <a href="?event_page=<?= $eventPage - 1 ?>&event_query=<?= urlencode($eventSearchQuery) ?>">&laquo; Prev</a>
  <?php endif; ?>

  <?php for ($i = 1; $i <= $eventTotalPages; $i++): ?>
    <a href="?event_page=<?= $i ?>&event_query=<?= urlencode($eventSearchQuery) ?>" <?= $i == $eventPage ? 'style="font-weight:bold; text-decoration: underline;"' : '' ?>>
      <?= $i ?>
    </a>
  <?php endfor; ?>

  <?php if ($eventPage < $eventTotalPages): ?>
    <a href="?event_page=<?= $eventPage + 1 ?>&event_query=<?= urlencode($eventSearchQuery) ?>">Next &raquo;</a>
  <?php endif; ?>
</div>

 <!-- Alumni Photos -->
  <h2>Alumni Photos</h2>
  <button class="btn-add" onclick="toggleForm('photoForm')">Add New Photo</button>
  <div class="add-form" id="photoForm">
    <button class="close-btn" onclick="toggleForm('photoForm')">X</button>
    <label for="photoUpload">Upload Photo</label>
    <input type="file" id="photoUpload" accept="image/*" />

    <label for="photoName">Name</label>
    <input type="text" id="photoName" />

    <label for="photoDesignation">Designation</label>
    <input type="text" id="photoDesignation" />

    <label for="photoOccupation">Occupation</label>
    <input type="text" id="photoOccupation" />

    <label for="photoBatch">Batch</label>
    <input type="text" id="photoBatch" />

    <label for="photoCompany">Company</label>
    <input type="text" id="photoCompany" />

    <button onclick="submitPhoto()" id="submitPhotoBtn">Submit Photo</button>
  </div>

  <table id="photoTable">
    <thead>
      <tr>
        <th>Photo</th>
        <th>Name</th>
        <th>Designation</th>
        <th>Occupation</th>
        <th>Batch</th>
        <th>Company</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
<?php
include("dbconfig.php");

$alumni_sql = "SELECT * FROM alumni ORDER BY id DESC";
$alumni_result = $conn->query($alumni_sql);

if ($alumni_result && $alumni_result->num_rows > 0) {
    while ($alumni_row = $alumni_result->fetch_assoc()) {
        echo "<tr>";
        echo "<td><img src='uploads/alumnis/{$alumni_row['photo']}' width='50' alt='Alumni Photo'></td>";
        echo "<td>{$alumni_row['name']}</td>";
        echo "<td>{$alumni_row['designation']}</td>";
        echo "<td>{$alumni_row['occupation']}</td>";
        echo "<td>{$alumni_row['batch']}</td>";
        echo "<td>{$alumni_row['company']}</td>";
        echo "<td>
        <button onclick=\"editPhoto(this, {$alumni_row['id']})\">Edit</button>
        <button onclick=\"deletePhoto({$alumni_row['id']})\">Delete</button>
      </td>";
echo "</tr>";
    }
} else {
    echo "<tr><td colspan='7'>No alumni found.</td></tr>";
}
?>

    </tbody>
  </table>

 <script>
  let currentPhotoRow = null;
  let currentPhotoId = null;

  function toggleForm(id) {
    const form = document.getElementById(id);
    form.style.display = form.style.display === 'block' ? 'none' : 'block';
  }

  function submitPhoto() {
    const name = document.getElementById("photoName").value;
    const designation = document.getElementById("photoDesignation").value;
    const occupation = document.getElementById("photoOccupation").value;
    const batch = document.getElementById("photoBatch").value;
    const company = document.getElementById("photoCompany").value;
    const uploadInput = document.getElementById("photoUpload");
    const file = uploadInput.files[0];

    const formData = new FormData();
    formData.append("name", name);
    formData.append("designation", designation);
    formData.append("occupation", occupation);
    formData.append("batch", batch);
    formData.append("company", company);
    if (file) formData.append("photo", file);

    // If editing, send the alumni ID
    if (currentPhotoId !== null) {
      formData.append("id", currentPhotoId); // used for update
    }

    fetch("add_alumni.php", {
      method: "POST",
      body: formData
    })
    .then(res => res.json())
    .then(data => {
      if (data.success) {
         alert(data.message);
    resetPhotoForm(); // ✅ clear inputs and reset state
    toggleForm("photoForm"); 
        location.reload(); // Reload to reflect changes
      } else {
        alert(data.message || "Failed to submit.");
      }
    })
    .catch(err => {
      console.error(err);
      alert("Submission error");
    });

    toggleForm("photoForm");
    resetPhotoForm();
  }

  function editPhoto(btn, id) {
    const row = btn.closest("tr");
    const cells = row.querySelectorAll("td");

    document.getElementById("photoName").value = cells[1].innerText;
    document.getElementById("photoDesignation").value = cells[2].innerText;
    document.getElementById("photoOccupation").value = cells[3].innerText;
    document.getElementById("photoBatch").value = cells[4].innerText;
    document.getElementById("photoCompany").value = cells[5].innerText;

    currentPhotoRow = row;
    currentPhotoId = id;
    toggleForm('photoForm');
  }

  function resetPhotoForm() {
    currentPhotoRow = null;
    currentPhotoId = null;
  //  document.getElementById("photoForm").reset();
  document.getElementById("photoName").value = "";
  document.getElementById("photoDesignation").value = "";
  document.getElementById("photoOccupation").value = "";
  document.getElementById("photoBatch").value = "";
  document.getElementById("photoCompany").value = "";
  document.getElementById("photoUpload").value = "";
  }
function deletePhoto(id) {
  if (confirm("Are you sure you want to delete this alumni?")) {
    const formData = new FormData();
    formData.append("id", id);

    fetch("delete_alumni.php", {
      method: "POST",
      body: formData
    })
    .then(res => res.json())
    .then(data => {
      if (data.success) {
        alert(data.message);
        location.reload(); // or remove the card manually if dynamic
      } else {
        alert("Delete failed.");
      }
    })
    .catch(err => {
      console.error("Delete error:", err);
      alert("Error deleting alumni.");
    });
  }
}


function toggleChangePasswordCard() {
    const card = document.getElementById("change-password-card");
      console.log("Button clicked"); // add this
    card.style.display = card.style.display === "none" ? "block" : "none";
  }

</script>

</body>
</html>