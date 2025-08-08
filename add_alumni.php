<?php
include("dbconfig.php");

$response = ["success" => false];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $designation = $_POST['designation'] ?? '';
    $occupation = $_POST['occupation'] ?? '';
    $batch = $_POST['batch'] ?? '';
    $company = $_POST['company'] ?? '';
    $id = $_POST['id'] ?? null;

    $photoName = null;

    // Handle file upload
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === 0) {
        $ext = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
        $photoName = uniqid('alumni_', true) . '.' . $ext;
        $uploadPath = 'uploads/alumnis/' . $photoName;
        move_uploaded_file($_FILES['photo']['tmp_name'], $uploadPath);
    }

    if ($id) {
    // First, get the old photo filename
    $getOldPhoto = $conn->prepare("SELECT photo FROM alumni WHERE id = ?");
    $getOldPhoto->bind_param("i", $id);
    $getOldPhoto->execute();
    $getOldPhoto->bind_result($oldPhotoName);
    $getOldPhoto->fetch();
    $getOldPhoto->close();

    // If new photo uploaded, delete old photo
    if ($photoName && $oldPhotoName && file_exists("uploads/alumnis/$oldPhotoName")) {
        unlink("uploads/alumnis/$oldPhotoName"); 
    }

    // Now update the record
    if ($photoName) {
        $sql = "UPDATE alumni SET name=?, designation=?, occupation=?, batch=?, company=?, photo=? WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssssi", $name, $designation, $occupation, $batch, $company, $photoName, $id);
    } else {
        $sql = "UPDATE alumni SET name=?, designation=?, occupation=?, batch=?, company=? WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssssi", $name, $designation, $occupation, $batch, $company, $id);
    }

    if ($stmt->execute()) {
        $response["success"] = true;
        $response["message"] = "Alumni updated successfully.";
    }
    } else {
        // Insert
        $sql = "INSERT INTO alumni (name, designation, occupation, batch, company, photo) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssss", $name, $designation, $occupation, $batch, $company, $photoName);
        if ($stmt->execute()) {
            $response["success"] = true;
            $response["message"] = "Alumni added successfully.";
        }
    }
}

echo json_encode($response);
