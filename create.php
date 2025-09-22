<?php
// get data from the input form 
$prodName = $_POST['name'];
$prodDesc = $_POST['desc']; 
$prodPrice = $_POST['price'];

// echo "Product name: " . $prodName . "<br>";
// echo "Product description: " . $prodDesc . "<br>";
// echo "Product price: " . $prodPrice . "<br><br>";

// Create connection
include 'connect.php';

// insert data
$sql = "INSERT INTO products (name, description, price)
VALUES ('$prodName', '$prodDesc', '$prodPrice')";

// check if data is inserted successfully
if ($conn->query($sql) === TRUE) {
  // echo "New record added successfully";
  // redirect to file read_one/read_all (view data)
  header('Location: read_all.php');
} else {
  echo "Error: " . $sql . "<br>" . $conn->error;
}

// close connection
$conn->close();
?>