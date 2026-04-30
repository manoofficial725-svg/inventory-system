<?php
include 'config/db.php';
if(!isset($_SESSION['admin'])){
 header("Location: auth/login.php"); exit;
}

// Add Supplier
if(isset($_POST['add'])){
 $name = $_POST['name'];
 $phone = $_POST['phone'];
 $email = $_POST['email'];
 $address = $_POST['address'];

 $conn->query("INSERT INTO suppliers(name,phone,email,address)
 VALUES('$name','$phone','$email','$address')");

 echo "<script>alert('Supplier Added');window.location='suppliers.php'</script>";
}

// Delete Supplier
if(isset($_GET['delete'])){
 $id = $_GET['delete'];
 $conn->query("DELETE FROM suppliers WHERE id=$id");
 echo "<script>alert('Supplier Deleted');window.location='suppliers.php'</script>";
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Suppliers</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php include 'sidebar.php'; ?>

<div class="main">
<h2>Suppliers</h2>

<!-- ADD SUPPLIER -->
<div class="card">
<form method="post" class="form-grid">
<input type="text" name="name" placeholder="Supplier Name" required>
<input type="text" name="phone" placeholder="Phone" required>
<input type="email" name="email" placeholder="Email">
<input type="text" name="address" placeholder="Address" required>
<button name="add">Add Supplier</button>
</form>
</div>

<!-- SUPPLIER LIST -->
<div class="card">
<h3>Supplier List</h3>
<table>
<tr>
<th>ID</th>
<th>Name</th>
<th>Phone</th>
<th>Email</th>
<th>Address</th>
<th>Action</th>
</tr>
<?php
$s=$conn->query("SELECT * FROM suppliers ORDER BY id DESC");
while($r=$s->fetch_assoc()){
 echo "<tr>
 <td>{$r['id']}</td>
 <td>{$r['name']}</td>
 <td>{$r['phone']}</td>
 <td>{$r['email']}</td>
 <td>{$r['address']}</td>
 <td><a href='suppliers.php?delete={$r['id']}'>Delete</a></td>
 </tr>";
}
?>
</table>
</div>

</div>
</body>
</html>