<?php
session_start();
include 'db.php';

$id = $_GET['id'];
$result = mysqli_query($conn,"SELECT * FROM contacts WHERE id='$id'");
$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Contact</title>

<link rel="stylesheet" href="style.css"> <!-- ✅ CSS LINK -->
<link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">

</head>

<body>

<div class="form-container">

<h2>✏️ Edit Contact</h2>

<form action="update.php" method="POST" enctype="multipart/form-data">

<input type="hidden" name="id" value="<?php echo $row['id']; ?>">

<input type="text" name="name" value="<?php echo $row['name']; ?>" required>
<input type="text" name="phone" value="<?php echo $row['phone']; ?>" required>
<input type="email" name="email" value="<?php echo $row['email']; ?>">

<textarea name="address"><?php echo $row['address']; ?></textarea>

<select name="group_name">
<option value="General" <?php if($row['group_name']=="General") echo "selected"; ?>>General</option>
<option value="Family" <?php if($row['group_name']=="Family") echo "selected"; ?>>Family</option>
<option value="Friends" <?php if($row['group_name']=="Friends") echo "selected"; ?>>Friends</option>
<option value="Work" <?php if($row['group_name']=="Work") echo "selected"; ?>>Work</option>
</select>

<input type="text" name="linkedin" value="<?php echo $row['linkedin']; ?>">

<input type="file" name="image">

<button type="submit">Update Contact</button>

</form>

<a href="index.php">
<button class="blue">⬅ Back</button>
</a>

</div>

</body>
</html>