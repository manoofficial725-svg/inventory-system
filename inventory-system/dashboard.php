<?php 
include 'config/db.php'; 
if(!isset($_SESSION['admin'])){ 
header("Location: auth/login.php"); exit; 
} 
// Real counts 
$totalProducts = $conn->query("SELECT COUNT(*) c FROM products")->fetch_assoc()['c']; 
$lowStock = $conn->query("SELECT COUNT(*) c FROM products WHERE quantity < 
5")->fetch_assoc()['c']; 
$categories = $conn->query("SELECT COUNT(*) c FROM categories")->fetch_assoc()['c']; 
$suppliers = $conn->query("SELECT COUNT(*) c FROM suppliers")->fetch_assoc()['c']; 
 
// Chart data 
$catData = $conn->query("SELECT category, SUM(quantity) qty FROM products GROUP BY 
category"); 
$labels = []; $values = []; 
while($r = $catData->fetch_assoc()){ 
  $labels[] = $r['category']; 
  $values[] = $r['qty']; 
} 
 
$healthy = $conn->query("SELECT COUNT(*) c FROM products WHERE quantity >= 
5")->fetch_assoc()['c']; 
?> 
<!DOCTYPE html> 
<html> 
<head> 
<title>Dashboard</title> 
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet" href="assets/css/style.css"> 
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="assets/js/script.js"></script>
</head> 
<body> 
 
<?php include 'sidebar.php'; ?>
 
 
<div class="main"> 
  <h2>Business Overview</h2>

 
  <div class="stats"> 
    <div class="stat blue">Total Products<br><b><?= $totalProducts ?></b></div> 
    <div class="stat red">Low Stock<br><b><?= $lowStock ?></b></div> 
    <div class="stat purple">Categories<br><b><?= $categories ?></b></div> 
    <div class="stat green">Suppliers<br><b><?= $suppliers ?></b></div> 
  </div> 
 
  <div class="dashboard-cards"> 
    <div class="chart-card"> 
      <h4>Stock by Category</h4> 
      <canvas id="barChart"></canvas> 
    </div> 
 
    <div class="chart-card"> 
      <h4>Stock Health</h4> 
      <canvas id="pieChart"></canvas> 
    </div> 
  </div> 
</div>
<script> 
const barCtx = document.getElementById('barChart'); 
new Chart(barCtx, { 
  type: 'bar', 
  data: { 
    labels: <?= json_encode($labels) ?>, 
    datasets: [{ 
      data: <?= json_encode($values) ?>, 
      borderWidth: 3 
    }] 
  } 
}); 
 
const pieCtx = document.getElementById('pieChart'); 
new Chart(pieCtx, { 
  type: 'pie', 
  data: { 
    labels: ['Healthy Stock','Low Stock'], 
    datasets: [{ 
      data: [<?= $healthy ?>, <?= $lowStock ?>] 
    }] 
  } 
}); 
</script> 
 
</body> 
</html>