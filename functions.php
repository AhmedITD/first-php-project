<?php
use PhpParser\Node\Stmt\Return_;
require "ress/config.php";

function register($email, $username, $password, $confirm_passwrod){
    
    //connetion
    $con = connect();
    
    //gernal
    $args = func_get_args();
    $args = array_map(function($value){
        return trim($value);
    }, $args); 

    foreach($args as $arg){
        if(empty($arg)){
            return "all fileds are require" ;
        }
    }

    foreach($args as $arg){
    if(preg_match("/([<|>])/", $arg)){
        return"'<>' this char are not suported";
    }
    }
    
    //email
    if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        return "plz enter the email with the right way";
    }

    $stmt = $con->prepare("SELECT email FROM user_data WHERE email = ?");
    $stmt->bind_param("s",$email);
    $stmt->execute();
    $result = $stmt->get_result();
    $data = $result->fetch_assoc();

    if($data != null){
        return "the eamil is already existe";
    }

    //username
    if(strlen($username) >= 30){
        return "the username must be under 30 char";
    }
    
    
    $stmt = $con->prepare("SELECT username FROM user_data WHERE username = ?");
    $stmt->bind_param("s",$username);
    $stmt->execute();
    $result = $stmt->get_result();
    $data = $result->fetch_assoc();
    
    if($data != null){
        return "the username is already existe";
    }

    //password
    if(strlen($password) >= 30){
        return "the password must be under 30 char";
    }
    if($password !== $confirm_passwrod){
        return "the password dosetn match";
    }

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    //insertimg    
    $stmt = $con->prepare("INSERT INTO user_data(email, username, password) VALUES(?,?,?)");
    $stmt->bind_param("sss", $email , $username, $hashed_password);
    $stmt->execute();
    if($stmt->affected_rows == 0){
        return "some thing went worong plz try agin later";
    }else{
        header('location: http://localhost/W/project/login.php ');
    exit();
    }
}    


function login($username, $password) {
   
    $con = connect();

    $stmt = $con->prepare("SELECT * FROM user_data WHERE username = ?");
    $stmt->bind_param("s", $username); // Assuming both username and password are strings
    $stmt->execute();
    $result = $stmt->get_result();
    if($result->num_rows > 0) {

        $e = $result->fetch_assoc();
        $hashed_password =$e['password'];

        if (password_verify($password, $hashed_password)) {
            // Password is correct
            // Redirect the user to the dashboard
            session_start();
            $_SESSION['user_id'] = $e['user_id'];
            header('Location: http://localhost/W/project/noites.php');
            exit();
        } else {
            // Password is incorrect
            return "wrong password";
        }
    } else {
      // Show an error message
      return "wronge username.";
    }

}
?>
<?php
function image_validate()
{
    $error_message = "";
    $valid = true;

    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $fileInfo = $_FILES["image"];

        $fileName = $fileInfo["name"];
        $fileSize = $fileInfo["size"];
        $tempPath = $fileInfo["tmp_name"];

        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
        $fileMimeType = mime_content_type($fileInfo['tmp_name']);

        $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];
        $fileExtension = pathinfo($fileName, PATHINFO_EXTENSION);

        if (!in_array(strtolower($fileMimeType), $allowedTypes)) {
            $error_message = "Invalid file type. Only image/jpeg, image/png, and image/gif files are allowed.";
            $valid = false;
        } elseif (!in_array(strtolower($fileExtension), $allowedExtensions)) {
            $error_message = "Invalid file extension. Only JPG, JPEG, PNG, and GIF files are allowed.";
            $valid = false;
        } elseif ($fileSize > 100000000) {
            $error_message = "The size of the image is larger than 100MB.";
            $valid = false;
        }
    }

    return [
        'error' => $error_message,
        'valid' => $valid
    ];
}

function video_validate()
{
    $error_message = "";
    $valid = true;

    if (isset($_FILES['video']) && $_FILES['video']['error'] === 0) {
        $fileInfo = $_FILES["video"];

        $fileName = $fileInfo["name"];
        $fileSize = $fileInfo["size"];

        $allowedTypes = ['video/mp4', 'video/mpeg', 'video/quicktime'];
        $fileMimeType = mime_content_type($fileInfo['tmp_name']);

        $allowedExtensions = ['mp4', 'mpeg', 'quicktime'];
        $fileExtension = pathinfo($fileName, PATHINFO_EXTENSION);

        if (!in_array(strtolower($fileMimeType), $allowedTypes)) {
            $error_message = "Invalid file type. Only video/mp4, video/mpeg, and video/quicktime files are allowed.";
            $valid = false;
        } elseif (!in_array(strtolower($fileExtension), $allowedExtensions)) {
            $error_message = "Invalid file extension. Only MP4, MPEG, and QuickTime files are allowed.";
            $valid = false;
        } elseif ($fileSize > 1000000000) {
            $error_message = "The size of the video is larger than 1GB.";
            $valid = false;
        }
    }

    return [
        'error' => $error_message,
        'valid' => $valid
    ];
}

?>