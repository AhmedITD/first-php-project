<?php
include("ress/middleware.php");
checkLogedin();


if(isset($_POST['submit'])){
  require "functions.php";
  $response = register($_POST['email'],$_POST['username'],$_POST['password'],$_POST['confirm_password']);
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Registration</title>
  <style src="register.css">
    body {
    font-family: Arial, sans-serif;
    background-color: #F8F8F8;
  }
  
  .container {
    margin: auto;
    max-width: 500px;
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
  input[type=email],
  input[type=password] {
    width: 100%;
    padding: 10px;
    border-radius: 5px;
    border: 1px solid #CCC;
    margin-bottom: 20px;
  }
  
  select {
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
  
    <?php if (isset($_GET['state'])) {?>
    <?php if ($_GET['state'] == "Successfully updated" || $_GET['state'] == "Successfully deleted") { ?>
    <span  class="green"><?php echo $_GET['state'];?></span>
    <?php }else {?> 
    <span  class="error"><?php echo $_GET['state'];?></span>
    <?php }} ?>

    <h1>Registration</h1>
    <form method="post" action="">
      <label for="username">Username</label>
      <input type="text" name="username" id="username" value="<?php echo @$_POST['username'];?>" >
      
      <label for="email">Email</label>
      <input type="email" name="email" id="email"  value="<?php echo @$_POST['email'];?>" >
      
      <label for="password">Password</label>
      <input type="password" name="password" id="password"  value="<?php echo @$_POST['password'];?>" >
      
      <label for="confirm_password">cpnfirm password</label>
      <input type="password" name="confirm_password" id="confirm_password"  value="<?php echo @$_POST['confirm_password'];?>" >

<?php 
        if(@$response == "success"){
          ?>
          <p class="success">data transfert successfully</p>
        <?php
        }else{
          ?>
          <p class="error"><?php echo @$response ;?></p>
          <?php
        }
?>      
    </form>
    <a href="login.php">login ?</a>
  </div>
</body>
</html>
