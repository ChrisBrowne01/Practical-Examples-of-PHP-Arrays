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

<?php
// Get server IP address and server port
$server_ip = $_SERVER['SERVER_ADDR'];
$server_port = $_SERVER['SERVER_PORT'];
echo "Server IP: $server_ip, Server Port: $server_port";
?>

<?php
// Start a session
session_start();
// Store data in the session
$_SESSION['user_id'] = 12345;
$_SESSION['username'] = 'john_doe';
// Access session data
$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];
echo "User ID: $user_id, Username: $username";
?>