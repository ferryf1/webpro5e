<?php
// Create connection
include 'connect.php';

// read all record 
$sql = "SELECT * FROM products";
$result = $conn->query($sql);

// check table is empty or not (num_rows)
if ($result->num_rows > 0) {
    echo "<a href='form_input_product.php'>Add Product</a><br>";
    echo "<table border=1>
    <tr><th>No</th>
        <th>Name</th>
        <th>Description</th>
        <th>Price</th>
        <th>Created</th>
        <th>Action</th>
    </tr>";
  // view data of each row
  $no = 1;
  while($row = $result->fetch_assoc()) {
    // body of loop
    echo "<tr><td>" . $no++ . "</td>
              <td>" . $row['name'] . "</td>
              <td>" . $row['description'] . "</td>
              <td>" . $row['price'] . "</td>
              <td>" . $row['created'] . "</td>
              <td><a href='form_edit_product.php?id=$row[id]'>Edit</a> | 
                  <a href='delete.php?id=$row[id]' onclick=\"return confirm('Are you sure to delete this record?')\">Delete</a></td>
          </tr>";
  }
  echo "</table>";
} else {
  // table empty  
  echo "0 results - Table is empty!";
}

// close connection
$conn->close();
?>