<?php
session_start();
include 'config/db.php';

if(isset($_GET['delete'])){
$id = $_GET['delete'];
$conn->query("DELETE FROM stock_logs WHERE id=$id");

echo "<script>alert('Record Deleted');window.location='stock.php';</script>";
}
?>
<!DOCTYPE html> 
<html> 
<head> 
<title>Stock Management</title> 
<link rel="stylesheet" href="assets/css/style.css"> 
</head> 
<body> 
<?php include 'sidebar.php'; ?> 
<div class="main"> 
<h2>Stock Management</h2> 

<div class="card"> 
<form method="post" class="form-grid"> 
<select name="product_id" required> 
<option value="">Select Product</option> 
<?php 
$p = $conn->query("SELECT id,name FROM products"); 
while($r=$p->fetch_assoc()){ 
echo "<option value='{$r['id']}'>{$r['name']}</option>"; 
} 
?> 
</select> 
<select name="type" required> 
<option value="">Stock Type</option> 
<option value="IN">Stock IN</option> 
<option value="OUT">Stock OUT</option> 
</select> 
 
<input type="number" name="qty" placeholder="Quantity" required>

<input type="text" name="name" placeholder="Supplier / Customer Name" required>

<input type="text" name="phone" placeholder="Phone" required>

<input type="number" name="price" placeholder="Price" required>

<input type="text" name="address" placeholder="Address" required>
 
<button name="update">Update Stock</button> 
</form> 
</div> 
 
<?php 
if(isset($_POST['update'])){ 
 $pid = $_POST['product_id']; 
 $type= $_POST['type']; 
 $qty = $_POST['qty']; 
 $name = $_POST['name'];
$phone = $_POST['phone'];
$price = $_POST['price'];
$address = $_POST['address'];
 
 $p = $conn->query("SELECT quantity FROM products WHERE id=$pid")->fetch_assoc(); 
 $current = $p['quantity']; 
 
 if($type=="OUT" && $qty > $current){ 
   echo "<script>alert('Not enough stock');</script>"; 
 }else{ 
   if($type=="IN"){ 
     $new = $current + $qty; 
   }else{ 
     $new = $current - $qty; 
   } 
 
   $conn->query("UPDATE products SET quantity=$new WHERE id=$pid"); 
   $conn->query("INSERT INTO stock_logs(product_id,type,quantity,name,phone,price,address) 
   VALUES($pid,'$type',$qty,'$name','$phone','$price','$address')"); 
 
   echo "<script>alert('Stock Updated');window.location='stock.php'</script>"; 
 } 
} 
?> 
 
<!-- STOCK LOG TABLE --> 
<div class="card"> 
<h3>Stock History</h3> 
<table> 
<tr> 
<th>Product</th> 
<th>Type</th> 
<th>Qty</th> 
<th>Name</th>
<th>Phone</th>
<th>Price</th>
<th>Address</th>
<th>Date</th> 
<th>Action</th>
</tr> 
<?php 
$l = $conn->query(" 
SELECT s.*, p.name AS product_name
FROM stock_logs s
JOIN products p ON s.product_id=p.id
ORDER BY s.log_date DESC 
"); 
while($r=$l->fetch_assoc()){ 
$clr = ($r['type']=="IN") ? "ok" : "low"; 

echo "<tr>
<td>{$r['product_name']}</td>
<td class='$clr'>{$r['type']}</td>
<td>{$r['quantity']}</td>
<td>{$r['name']}</td>
<td>{$r['phone']}</td>
<td>{$r['price']}</td>
<td>{$r['address']}</td>
<td>{$r['log_date']}</td>
<td>
<a href='stock.php?delete={$r['id']}' onclick=\"return confirm('Delete this record?')\" style='color:red;'>Delete</a>
</td>
</tr>";
}
?> 
</table> 
</div> 
</div> 
</body> 
</html> 