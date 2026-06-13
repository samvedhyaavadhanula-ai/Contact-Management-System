<?php
include 'db.php';

// ✅ Get form data
$id       = $_POST['id'];
$name     = $_POST['name'];
$phone    = $_POST['phone'];
$email    = $_POST['email'];
$address  = $_POST['address'];
$group    = $_POST['group_name'] ?? 'General';
$linkedin = $_POST['linkedin'] ?? '';

// ✅ GET OLD IMAGE
$result = mysqli_query($conn, "SELECT image FROM contacts WHERE id='$id'");
$row = mysqli_fetch_assoc($result);
$old_image = $row['image'] ?? "";

// ✅ IMAGE UPLOAD
$image = $old_image; // default = old image

if(isset($_FILES['image']) && $_FILES['image']['name'] != ""){

    $target_dir = "uploads/";

    // create folder if not exists
    if(!is_dir($target_dir)){
        mkdir($target_dir);
    }

    $image = time() . "_" . basename($_FILES["image"]["name"]);
    $target_file = $target_dir . $image;

    move_uploaded_file($_FILES["image"]["tmp_name"], $target_file);
}

// ✅ UPDATE QUERY
$query = "UPDATE contacts SET 
name='$name',
phone='$phone',
email='$email',
address='$address',
group_name='$group',
linkedin='$linkedin',
image='$image'
WHERE id='$id'";

// ✅ Execute
mysqli_query($conn, $query);

// ✅ Redirect
header("Location:index.php?msg=updated");
exit();
?>