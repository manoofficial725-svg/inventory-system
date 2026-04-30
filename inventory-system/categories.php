<?php
include 'config/db.php';
if(!isset($_SESSION['admin'])){
 header("Location: auth/login.php");
 exit;
}

// ADD CATEGORY
if(isset($_POST['add'])){
 $name = $_POST['name'];
 $conn->query("INSERT INTO categories(name) VALUES('$name')");
 echo "<script>alert('Category Added');window.location='categories.php'</script>";
}

// DELETE CATEGORY
if(isset($_GET['delete'])){
 $id = $_GET['delete'];
 $conn->query("DELETE FROM categories WHERE id=$id");
 echo "<script>alert('Category Deleted');window.location='categories.php'</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Categories</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php include 'sidebar.php'; ?>

<div class="main">

<h2>Categories</h2>

<!-- ADD CATEGORY -->
<div class="card">
<h3>Add Category</h3>
<form method="post" class="form-grid">
<input type="text" name="name" placeholder="Category Name" required>
<button type="submit" name="add">Add Category</button>
</form>
</div>

<!-- CATEGORY LIST -->
<div class="card">

<?php
$total = $conn->query("SELECT COUNT(*) as total FROM categories");
$data = $total->fetch_assoc();
?>

<h3>Category List</h3>

<?php
$total = $conn->query("SELECT COUNT(*) as total FROM categories");
$data = $total->fetch_assoc();
?>

<h4>Total Categories: <?php echo $data['total']; ?></h4>

<table width="100%" cellpadding="10">
<tr style="background:#e5e7eb;">
<th>ID</th>
<th>Name</th>
<th>Action</th>
</tr>

<?php
$q = $conn->query("SELECT * FROM categories ORDER BY id DESC");

while($r = $q->fetch_assoc()){
?>

<tr style="border-bottom:1px solid #ddd;">
<td><?php echo $r['id']; ?></td>
<td><?php echo $r['name']; ?></td>
<td>
<a href="categories.php?delete=<?php echo $r['id']; ?>" onclick="return confirm('Delete this category?')">Delete</a>
</td>
</tr>

<?php } ?>

</table>