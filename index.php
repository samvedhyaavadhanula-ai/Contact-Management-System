<?php
session_start();

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

include 'db.php';

/* FAVORITE */
if(isset($_GET['fav_id'])){
    $id = $_GET['fav_id'];
    mysqli_query($conn,"UPDATE contacts SET favorite = NOT favorite WHERE id='$id'");
    header("Location: index.php");
    exit();
}

/* SEARCH */
if(isset($_GET['search'])){
    $search = $_GET['search'];
    $result = mysqli_query($conn,"SELECT * FROM contacts 
    WHERE name LIKE '%$search%' 
    OR phone LIKE '%$search%' 
    OR email LIKE '%$search%' 
    ORDER BY favorite DESC, name ASC");
}
elseif(isset($_GET['group'])){
    $group = $_GET['group'];
    $result = mysqli_query($conn,"SELECT * FROM contacts 
    WHERE group_name='$group' 
    ORDER BY favorite DESC, name ASC");
}
elseif(isset($_GET['fav'])){
    $result = mysqli_query($conn,"SELECT * FROM contacts WHERE favorite=1");
}
else{
    $result = mysqli_query($conn,"SELECT * FROM contacts ORDER BY favorite DESC, name ASC");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Contact Manager</title>

<link rel="stylesheet" href="style.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

</head>

<body>

<div class="container">

<div class="top-buttons">
<button onclick="toggleMode()" class="black">🌙 Mode</button>

<a href="logout.php">
<button class="black">Logout</button>
</a>
</div>

<h2>📱 Contact Manager</h2>

<form method="GET">
<input type="text" name="search" placeholder="Search contact">
<button class="blue">Search</button>
</form>

<br>

<a href="?group=Family"><button class="purple">Family</button></a>
<a href="?group=Friends"><button class="blue">Friends</button></a>
<a href="?group=Work"><button class="green">Work</button></a>

<br><br>

<a href="?fav=1"><button class="yellow">Favorites</button></a>
<a href="add.php"><button class="green">Add</button></a>

<br><br>

<?php echo "<h3>Total: ".mysqli_num_rows($result)."</h3>"; ?>

<div class="cards">

<?php while($row = mysqli_fetch_assoc($result)){ ?>

<div class="card">

<?php
$groupName = !empty($row['group_name']) ? $row['group_name'] : "General";
?>

<div class="group-tag">📂 <?php echo $groupName; ?></div>

<?php if(!empty($row['image'])){ ?>
<img src="uploads/<?php echo $row['image']; ?>" style="width:50px;height:50px;border-radius:50%;">
<?php } else {
$colors=["#ff6b6b","#6bcB77","#4d96ff"];
$color=$colors[array_rand($colors)];
?>
<div class="avatar" style="background:<?php echo $color; ?>">
<?php echo strtoupper($row['name'][0]); ?>
</div>
<?php } ?>

<h3><?php echo $row['name']; ?></h3>

<!-- 👁️ TOGGLE BUTTON -->
<button onclick="toggleDetails(<?php echo $row['id']; ?>)" class="black">👁️</button>

<!-- DETAILS -->
<div id="details<?php echo $row['id']; ?>">

<p>📞 <?php echo $row['phone']; ?></p>

<div class="actions">

<!-- 📞 CALL -->
<a href="tel:<?php echo $row['phone']; ?>">
<button class="green"><i class="fa-solid fa-phone"></i></button>
</a>

<!-- 📧 EMAIL -->
<a href="https://mail.google.com/mail/?view=cm&fs=1&to=<?php echo $row['email']; ?>" target="_blank">
<button class="green"><i class="fa fa-envelope"></i></button>
</a>

<!-- 💬 WHATSAPP WITH MESSAGE -->
<a href="https://wa.me/<?php echo $row['phone']; ?>?text=Hello%20<?php echo urlencode($row['name']); ?>%20from%20my%20Contact%20App" target="_blank">
<button class="whatsapp"><i class="fa-brands fa-whatsapp"></i></button>
</a>

<!-- 📋 COPY NUMBER -->
<button onclick="copyNumber('<?php echo $row['phone']; ?>')" class="blue">📋</button>

<!-- 🔗 LINKEDIN -->
<?php if(!empty($row['linkedin'])){ ?>
<a href="<?php echo $row['linkedin']; ?>" target="_blank">
<button class="linkedin"><i class="fa-brands fa-linkedin"></i></button>
</a>
<?php } ?>

<!-- ⭐ FAVORITE -->
<a href="?fav_id=<?php echo $row['id']; ?>">
<button class="yellow">⭐</button>
</a>

<!-- ✏️ EDIT -->
<a href="edit.php?id=<?php echo $row['id']; ?>">
<button class="blue">✏️</button>
</a>

<!-- 🗑️ DELETE -->
<a href="delete.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Delete this contact?')">
<button class="red">🗑️</button>
</a>

</div>

<p>🏠 <?php echo $row['address']; ?></p>

</div>

</div>

<?php } ?>

</div>

</div>

<!-- JS -->
<script>
function toggleMode(){
document.body.classList.toggle("dark-mode");
}

/* 👁️ SHOW/HIDE */
function toggleDetails(id){
let d = document.getElementById("details"+id);
d.style.display = (d.style.display === "none") ? "block" : "none";
}

/* 📋 COPY */
function copyNumber(num){
navigator.clipboard.writeText(num);
alert("Copied: " + num);
}
</script>

</body>
</html>