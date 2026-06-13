!DOCTYPE html>
<html>
<head>
<title>Add Contact</title>

<link rel="stylesheet" href="style.css"> <!-- ✅ CSS LINK -->
<link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">

</head>

<body>

<div class="form-container">

<h2>➕ Add Contact</h2>

<form action="insert.php" method="POST" enctype="multipart/form-data">

<input type="text" name="name" placeholder="Name" required>
<input type="text" name="phone" placeholder="Phone" required>
<input type="email" name="email" placeholder="Email">

<textarea name="address" placeholder="Address"></textarea>

<select name="group_name">
<option value="General">General</option>
<option value="Family">Family</option>
<option value="Friends">Friends</option>
<option value="Work">Work</option>
</select>

<input type="text" name="linkedin" placeholder="LinkedIn Link">

<input type="file" name="image">

<button type="submit">Save Contact</button>

</form>

<a href="index.php">
<button class="blue">⬅ Back</button>
</a>

</div>

</body>
</html>