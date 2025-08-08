<?php
include('dbconfig.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['id']) || (isset($_POST['delete_event_btn']) && isset($_POST['event_id']))) {
        $eventId = isset($_POST['id']) ? intval($_POST['id']) : intval($_POST['event_id']);

        // Step 1: Get the photo filename
        $getPhoto = $conn->prepare("SELECT image FROM event WHERE event_id = ?");
        $getPhoto->bind_param("i", $eventId);
        $getPhoto->execute();
        $getPhoto->bind_result($eventImage);
        $getPhoto->fetch();
        $getPhoto->close();

        // Step 2: Delete the file
        $photoPath = "uploads/events/" . $eventImage;
        if ($eventImage && file_exists($photoPath)) {
            unlink($photoPath);
        }

        // Step 3: Delete the DB record
        $stmt = $conn->prepare("DELETE FROM event WHERE event_id = ?");
        $stmt->bind_param("i", $eventId);

        if ($stmt->execute()) {
            echo 'success';
        } else {
            echo 'error';
        }

        $stmt->close();

        // Step 4: Redirect if form submitted via button
        if (isset($_POST['delete_event_btn'])) {
            header("location:a_portal.php");
            exit;
        }

    } else {
        echo 'invalid_request';
    }
} else {
    header("location:index.php");
    exit;
}
?>
