<?php
// get data from the edit form 
$prodID = $_POST['id'];
$prodName = $_POST['name'];
$prodDesc = $_POST['desc']; 
$prodPrice = $_POST['price'];

// Create connection
include 'connect.php';

// update data
$sql = "UPDATE products 
        SET name = '$prodName',
            description = '$prodDesc', 
            price = $prodPrice
        WHERE id = $prodID";

// check if data is updated successfully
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