document.addEventListener("DOMContentLoaded", function () {
  console.log("JavaScript loaded successfully");
});

/* Login form validation */
function validateLogin() {
  const username = document.getElementById("username");
  const password = document.getElementById("password");

  if (!username.value.trim() || !password.value.trim()) {
    alert("Please enter both username and password.");
    return false;
  }
  return true;
}

/* Registration form validation */
function validateRegister() {
  const inputs = document.querySelectorAll("input");

  for (let i = 0; i < inputs.length; i++) {
    if (inputs[i].value.trim() === "") {
      alert("All fields are required.");
      return false;
    }
  }
  return true;
}

/* Delete confirmation */
function confirmDelete() {
  return confirm("Are you sure you want to delete this record?");
}

/* Stock selection */
let transactionType = "in";

function selectStock(type) {
  transactionType = type;

  const stockInBtn = document.getElementById("stockIn");
  const stockOutBtn = document.getElementById("stockOut");

  if (stockInBtn && stockOutBtn) {
    stockInBtn.classList.remove("active");
    stockOutBtn.classList.remove("active");

    if (type === "in") {
      stockInBtn.classList.add("active");
    } else {
      stockOutBtn.classList.add("active");
    }
  }
}

/* Stock transaction validation */
function validateTransaction() {
  const product = document.getElementById("product");
  const quantity = document.getElementById("quantity");

  if (!product || !quantity) return false;

  if (product.value === "" || quantity.value <= 0) {
    alert("Please select a product and enter a valid quantity.");
    return false;
  }
  return true;
}

/* Product search filter */
function searchProduct() {
  const searchValue = document.getElementById("search").value.toLowerCase();
  const products = document.querySelectorAll(".product");

  products.forEach(function (product) {
    const name = product.innerText.toLowerCase();
    product.style.display = name.includes(searchValue) ? "block" : "none";
  });
}