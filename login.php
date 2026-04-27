<?php
include("ress/middleware.php");
checkLogedin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {//(isset($_POST['submit'])) {
  require "functions.php";
  $respon = login($_POST['username'], $_POST['password']);
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Login</title>
  <style>
    body {
    font-family: Arial, sans-serif;
    background-color: #F8F8F8;
  }
  
  .container {
    margin: auto;
    max-width: 400px;
    background-color: #FFFFFF;
    border-radius: 5px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
    padding: 20px;
    margin-top: 100px;
  }
  
  h1 {
    text-align: center;
    margin-top: 0;
  }
  
  label {
    display: block;
    font-weight: bold;
    margin-bottom: 5px;
  }
  
  input[type=text],
  input[type=password] {
    width: 100%;
    padding: 10px;
    border-radius: 5px;
    border: 1px solid #CCC;
    margin-bottom: 20px;
  }
  
  button {
    background-color: #4CAF50;
    color: #FFF;
    padding: 10px;
    border-radius: 5px;
    border: none;
    width: 100%;
  }
  
  button:hover {
    background-color: #3e8e41;
  }
  </style>
</head>
<body>
  <div class="container">
    <h1>Login</h1>
    <form method="post" action="login.php">
      <label for="username">Username</label>
      <input type="text" name="username" id="username" required>
      
      <label for="password">Password</label>
      <input type="password" name="password" id="password" required>
      
      <button type="submit">Login</button>
      <?php if ($_SERVER['REQUEST_METHOD'] === 'POST') { echo $respon;}?>
    </form>
    <a href="./">register ?</a>
  </div>
</body>
</html>

