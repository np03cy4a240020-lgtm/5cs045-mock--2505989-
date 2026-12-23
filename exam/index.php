<?php
require_once "connect.php";

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}


$snacks_query = "SELECT * FROM snacks";
$samosas_query = "SELECT * FROM samosas";


$snacks_result = $conn->query($snacks_query);
$samosas_result = $conn->query($samosas_query);


if (!$snacks_result || !$samosas_result) {
    die("Error: " . $conn->error);
}

?>

<!DOCTYPE html>
<html>
<head>
  <title>Food Website</title>
  <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
  <h1>Snacks Menu</h1>
  <form action="" method="post">
    <label for="snacks_name">Snacks Name:</label>
    <input type="text" id="snacks_name" name="snacks_name"><br><br>
    <label for="snacks_price">Snacks Price:</label>
    <input type="number" id="snacks_price" name="snacks_price"><br><br>
    <input type="submit" value="Add Snack">
  </form>

  <h2>Snacks List:</h2>
  <ul>
    <?php while ($snack = $snacks_result->fetch_assoc()) { ?>
      <li><?php echo $snack["name"]; ?> ($<?php echo $snack["price"]; ?>)</li>
    <?php } ?>
  </ul>

  <h2>Samosas List:</h2>
  <ul>
    <?php while ($samosa = $samosas_result->fetch_assoc()) { ?>
      <li><?php echo $samosa["name"]; ?> ($<?php echo $samosa["price"]; ?>)</li>
    <?php } ?>
  </ul>
</body>
</html>

<?php

$conn->close();
?>