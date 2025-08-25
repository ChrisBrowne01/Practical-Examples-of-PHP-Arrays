<h1>Form Processing</h1>
<?php
// Check if the 'name' parameter is present in the URL using $_GET
if (isset($_GET['name'])) {
  // Retrieve the value of the 'name' parameter using $_GET
  $name = $_GET['name'];
  // Display the submitted name
  echo "<p>Hello, $name! You submitted this data using GET method.</p>";
}
?>

<?php
// Set a cookie
setcookie('user_id', '12345', time() + 3600); // Expires in 1 hour
// Access cookie value
if (isset($_COOKIE['user_id'])) {
  $user_id = $_COOKIE['user_id'];
  echo "User ID: $user_id";
}
?>