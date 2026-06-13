<?php
include 'db.php';

// ✅ Get form data safely
$name     = $_POST['name'];
$phone    = $_POST['phone'];
$email    = $_POST['email'];
$address  = $_POST['address'];
$group    = $_POST['group_name'] ?? 'General';
$linkedin = $_POST['linkedin'] ?? '';

// ✅ IMAGE UPLOAD
$image = "";

if(isset($_FILES['image']) && $_FILES['image']['name'] != ""){

    $target_dir = "uploads/";
    
    // Create uploads folder if not exists
    if(!is_dir($target_dir)){
        mkdir($target_dir);
    }

    $image = time() . "_" . basename($_FILES["image"]["name"]);
    $target_file = $target_dir . $image;

    move_uploaded_file($_FILES["image"]["tmp_name"], $target_file);
}

// ✅ INSERT QUERY
mysqli_query($conn,"INSERT INTO contacts(name,phone,email,address,group_name,linkedin,image)
VALUES('$name','$phone','$email','$address','$group','$linkedin','$image')");

// ✅ Redirect with message
header("Location:index.php?msg=added");
exit();
?>