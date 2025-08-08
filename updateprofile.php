<?php

session_start();
include("dbconfig.php");

if(!isset($_SESSION['user'])){
  header("location:index.php");
}
if(isset($_POST['edit_button'])){
$user_email= $_SESSION['user'];
$name = $_POST['name'];
$email = $_POST['email'];
$dob= $_POST['dob'];
$anniversary= $_POST['anniversary'];
$city= $_POST['city'];
$country=$_POST['country'];
$address=$_POST['address'];
$organization=$_POST['organization'];
$designation=$_POST['designation'];
$occupation=$_POST['occupation'];
$degree = $_POST['degree'];
$number=$_POST['number'];

$batch = (int)$_POST['batch']; 
$currentYear = (int)date('Y');

$is_student = ($batch >= $currentYear) ? 'Yes' : 'No';


// echo $name, $email,$batch,$degree,$spl,$is_student,$city,$country,$address,$occupation,$organization,$designation;
$updateprofile="UPDATE user SET name='$name', email='$email', number='$number', dob='$dob', city='$city' , country='$country', address='$address', organization='$organization', designation='$designation', occupation='$occupation', batch='$batch', degree='$degree',anniversary='$anniversary', is_student='$is_student' WHERE email='$user_email'";
mysqli_query($conn,$updateprofile);
$_SESSION['user']=$email;
// echo $_SESSION['user'];
$_SESSION['success']="Profile Updated";
header("location:editprofile.php");
}; 

if (isset($_POST['about'])) {
        

    $user_email = $_SESSION['user'];
    $about = mysqli_real_escape_string($conn, $_POST['about']);
    $updateprofile = "UPDATE user SET about='$about' WHERE email='$user_email'";
    mysqli_query($conn, $updateprofile);

    echo "success";
    die;
};

if(isset($_POST['change_pwd_button'])){
  $user_email= $_SESSION['user'];
 $oldpass=$_POST['current_password'];
 $newpass=$_POST['new_password'];
 $cpass=$_POST['confirm_password'];

//  echo $oldpass, $newpass,$cpass;
//  die;

$confirm="SELECT * FROM user WHERE email = '$user_email'";
$result=mysqli_query($conn,$confirm);
$num=mysqli_num_rows($result);
$row=mysqli_fetch_assoc($result);

if(password_verify($oldpass, $row['password'])){
        
        if($newpass==$cpass){
             $hash = password_hash($newpass, PASSWORD_DEFAULT);
           $update_password="UPDATE user SET password='$hash' WHERE email='$user_email'";
           mysqli_query($conn,$update_password);
           $_SESSION['success'] ="Password changed";
           header("location:editprofile.php");
        }
        else{
             $_SESSION['fail'] ="Passwords dont match";
             header("location:editprofile.php");
        }
    }
    else{
        $_SESSION['fail']="Wrong password";
        header("location:editprofile.php");
 
}
}


if(isset($_POST['admin_change_pwd_button'])){
  $user_email= $_SESSION['admin'];
 $oldpass=$_POST['current_password'];
 $newpass=$_POST['new_password'];
 $cpass=$_POST['confirm_password'];

//  echo $oldpass, $newpass,$cpass;
//  die;

$confirm="SELECT * FROM user WHERE email = '$user_email'";
$result=mysqli_query($conn,$confirm);
$num=mysqli_num_rows($result);
$row=mysqli_fetch_assoc($result);

if(password_verify($oldpass, $row['password'])){
        
        if($newpass==$cpass){
             $hash = password_hash($newpass, PASSWORD_DEFAULT);
           $update_password="UPDATE user SET password='$hash' WHERE email='$user_email'";
           mysqli_query($conn,$update_password);
           $_SESSION['success'] ="Password changed";
           header("location:a_portal.php");
        }
        else{
             $_SESSION['fail'] ="Passwords dont match";
             header("location:a_portal.php");
        }
    }
    else{
        $_SESSION['fail']="Wrong password";
        header("location:a_portal.php");
 
}
}
if (isset($_POST['upload_profile_image'])) {
    $user_email = $_SESSION['user'];

    // Get the user ID and current user_image path from DB
    $stmt = $conn->prepare("SELECT user_image FROM user WHERE email = ?");
    $stmt->bind_param("s", $user_email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    // $user_id = $user['id'];
    $currentImage = $user['user_image'];
    $stmt->close();

    if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] === UPLOAD_ERR_OK) {
        $fileTmpPath = $_FILES['profile_picture']['tmp_name'];
        $fileName = basename($_FILES['profile_picture']['name']);
        $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        $allowedExts = ['jpg', 'jpeg', 'png', 'gif'];

        if (in_array($fileExt, $allowedExts)) {
            $newFileName = uniqid('pfp_', true) . '.' . $fileExt;
            $uploadDir = 'uploads/pfps/';
            $destPath = $uploadDir . $newFileName;

            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            if (move_uploaded_file($fileTmpPath, $destPath)) {
                // Delete old photo if it's not the default one and exists
                if (!empty($currentImage) && $currentImage !== 'assets/avatar.png' && file_exists($currentImage)) {
                    unlink($currentImage);
                }

                // Update new image path in DB
                $stmt = $conn->prepare("UPDATE user SET user_image = ? WHERE email = ?");
                $stmt->bind_param("ss", $destPath, $user_email);
                if ($stmt->execute()) {
                     $_SESSION['success']="Profile photo updated";
                     header("Location:editprofile.php"); 
                    exit();
                } else {
                     $_SESSION['fail']="Failed to update database.";
                     header("Location:editprofile.php"); 
                }
                $stmt->close();
            } else {
                $_SESSION['fail']="Error moving the uploaded file.";
                header("Location:editprofile.php"); 
            }
        } else {
            $_SESSION['fail']="Invalid file type.";
            header("Location:editprofile.php"); 
        }
    } else {
        $_SESSION['fail']="No file uploaded or upload error.";
        header("Location:editprofile.php"); 
    }
}


if(isset($_POST['remove_profile_image'])){
   $user_email = $_SESSION['user'];
    $defaultImagePath = 'assets/avatar.png';

    // Get current image path
    $stmt = $conn->prepare("SELECT user_image FROM user WHERE email = ?");
    $stmt->bind_param("s", $user_email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $currentImage = $user['user_image'];
    $stmt->close();

    // Delete old image if not default
    if (!empty($currentImage) && $currentImage !== $defaultImagePath && file_exists($currentImage)) {
        unlink($currentImage);
    }

    // Update user_image to default
    $stmt = $conn->prepare("UPDATE user SET user_image = ? WHERE email = ?");
    $stmt->bind_param("ss", $defaultImagePath, $user_email);
    if ($stmt->execute()) {
       $_SESSION['success']="Profile photo removed";
       header("Location:editprofile.php");
       exit();
      } else {
        $_SESSION['fail']="Failed to remove profile image.";
        header("Location:editprofile.php");
        
    }
    $stmt->close();
}

?>