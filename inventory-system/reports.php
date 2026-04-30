<?php 
include 'config/db.php'; 
if(!isset($_SESSION['admin'])){ 
header("Location: auth/login.php"); exit; 
} 
?> 
<!DOCTYPE html> 
<html> 
<head> 
<title>Reports</title> 
<link rel="stylesheet" href="assets/css/style.css"> 
<script> 
function printReport(){ 
window.print(); 
} 
</script> 
</head> 
<body> 
<?php include 'sidebar.php'; ?> 
<div class="main"> 
<h2>Stock Reports</h2> 

<div class="card"> 
<form method="get" class="form-grid"> 
<select name="product_id"> 
<option value="">All Products</option> 
<?php 
$p=$conn->query("SELECT id,name FROM products"); 
while($r=$p->fetch_assoc()){ 
echo "<option value='{$r['id']}'>{$r['name']}</option>"; 
} 
?> 
</select> 
<select name="type"> 
<option value="">All Types</option> 
<option value="IN">Stock IN</option> 
<option value="OUT">Stock OUT</option> 
</select> 
<button>Generate</button> 
<button type="button" onclick="printReport()">Print</button> 
</form> 
</div> 
<div class="card"> 
<h3>Report Result</h3> 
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
$where=[]; 
if(!empty($_GET['product_id'])){ 
$where[]="s.product_id=".$_GET['product_id']; 
} 
if(!empty($_GET['type'])){ 
$where[]="s.type='".$_GET['type']."'"; 
}
if(!empty($_GET['from']) && !empty($_GET['to'])){ 
$where[]="DATE(s.log_date) BETWEEN '".$_GET['from']."' AND '".$_GET['to']."'"; 
} $condition = count($where) ? "WHERE ".implode(" AND ",$where) : ""; 
$q=$conn->query(" 
SELECT s.*,p.name  
FROM stock_logs s  
JOIN products p ON s.product_id=p.id 
$condition 
ORDER BY s.log_date DESC 
"); 
while($r=$q->fetch_assoc()){ 
$cls=($r['type']=="IN")?"ok":"low"; 
echo "<tr> 
<td>{$r['name']}</td> 
<td class='$cls'>{$r['type']}</td> 
<td>{$r['quantity']}</td> 
<td>{$r['name']}</td>
<td>{$r['phone']}</td>
<td>{$r['price']}</td>
<td>{$r['address']}</td>
<td>{$r['log_date']}</td> 
</tr>"; 
}  
?> 
</table> 
</div> 
</div> 
</body> 
</html>