<?php
include("dbconfig.php");

$response = ["success" => false];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id = intval($_POST['id']);

    // Step 1: Get the old photo
    $stmt = $conn->prepare("SELECT photo FROM alumni WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->bind_result($photo);
    $stmt->fetch();
    $stmt->close();

    // Step 2: Delete photo file
    $photoPath = "uploads/alumnis/" . $photo;
    if ($photo && file_exists($photoPath)) {
        unlink($photoPath);
    }

    // Step 3: Delete DB record
    $delStmt = $conn->prepare("DELETE FROM alumni WHERE id = ?");
    $delStmt->bind_param("i", $id);
    if ($delStmt->execute()) {
        $response["success"] = true;
        $response["message"] = "Alumni deleted successfully.";
    }
}

echo json_encode($response);
