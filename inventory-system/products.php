<?php 
include 'config/db.php'; 
if(!isset($_SESSION['admin'])){ 
  header("Location: auth/login.php"); exit; 
} 
/* DELETE PRODUCT */
if(isset($_GET['delete'])){
  $id = $_GET['delete'];

  // image remove panna (optional but better)
  $img = $conn->query("SELECT image FROM products WHERE id=$id")->fetch_assoc();
  if($img && $img['image']){
    unlink("assets/images/".$img['image']);
  }

  // delete product
  $conn->query("DELETE FROM products WHERE id=$id");

  echo "<script>alert('Product Deleted');window.location='products.php'</script>";
}

?> 
<!DOCTYPE html> 
<html> 
<head> 
<title>Products</title> 
<link rel="stylesheet" href="assets/css/style.css"> 
</head> 
<body> 
 
<?php include 'sidebar.php'; ?> 
 
<div class="main"> 
<h2>Products</h2> 
 
<!-- ADD PRODUCT FORM --> 
<div class="card"> 
<h3>Add Product</h3> 
<form method="post" enctype="multipart/form-data" class="form-grid"> 
  <input type="text" name="name" placeholder="Product Name" required> 
 
  <select name="category" required> 
    <option value="">Select Category</option> 
    <?php 
    $c = $conn->query("SELECT name FROM categories"); 
    while($r = $c->fetch_assoc()){ 
      echo "<option>{$r['name']}</option>"; 
    } 
    ?> 
  </select> 
 
  <select name="supplier" required> 
    <option value="">Select Supplier</option> 
    <?php 
    $s = $conn->query("SELECT name FROM suppliers"); 
    while($r = $s->fetch_assoc()){ 
      echo "<option>{$r['name']}</option>"; 
    } 
    ?> 
  </select> 
 
  <input type="number" name="price" placeholder="Price" required> 
  <input type="number" name="quantity" placeholder="Initial Quantity" required> 
  <input type="file" name="image" accept="image/*">
 
  <button name="add">Add Product</button> 
</form> 
</div> 
 
<?php 
if(isset($_POST['add'])){ 
  $name = $_POST['name']; 
  $cat  = $_POST['category']; 
  $sup  = $_POST['supplier']; 
  $price= $_POST['price']; 
  $qty  = $_POST['quantity']; 
 
 $img = "";

if(isset($_FILES['image']) && $_FILES['image']['error'] == 0){

  $targetDir = "assets/images/";

  // filename create
  $img = time() . "_" . basename($_FILES["image"]["name"]);

  $targetFile = $targetDir . $img;

  // upload image
  if(move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)){
      // upload success
  } else {
      echo "Image upload failed";
  }
}
 $conn->query("INSERT INTO products(name,category,supplier,price,quantity,image) 
VALUES('$name','$cat','$sup','$price','$qty',".($img ? "'$img'" : "NULL").")");
 
  echo "<script>alert('Product Added');window.location='products.php'</script>"; 
} 

?> 
 
<!-- INVENTORY GRID -->
<div class="card">
<h3>Inventory List</h3>

<form method="GET" class="search-box">
  <input type="text" name="search" placeholder="Search..." 
  value="<?= isset($_GET['search']) ? $_GET['search'] : '' ?>">
  <button type="submit">Search</button>
</form>



<div class="product-grid">

<?php 
$search = "";

if(isset($_GET['search'])){
  $search = $_GET['search'];
  $p = $conn->query("SELECT * FROM products 
  WHERE name LIKE '%$search%' 
  OR category LIKE '%$search%' 
  OR supplier LIKE '%$search%'");
}else{
  $p = $conn->query("SELECT * FROM products");
} 
while($r = $p->fetch_assoc()){ 
?>

<div class="product-card">

  <?php if($r['image']){ ?>
    <img src="assets/images/<?= $r['image'] ?>" class="product-img">
  <?php } else { ?>
    <img src="https://via.placeholder.com/150" class="product-img">
  <?php } ?>

  <h4><?= $r['name'] ?></h4>
  <p class="category"><?= $r['category'] ?></p>

  <div class="qty">
    QTY <span><?= $r['quantity'] ?></span>
  </div>

  <!-- DELETE BUTTON -->
  <a href="products.php?delete=<?= $r['id'] ?>"
     onclick="return confirm('Delete this product?')"
     class="delete-btn">
     Delete
  </a>

</div>

<?php 
}
 ?>

</div>
</div>
</table> 
</div> 
 
</div> 
</body> 
</html> 