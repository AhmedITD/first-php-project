<?php
require "middleware.php";
checkLogin();

require "config.php";
$con = connect();

$stmt = $con->prepare("SELECT * FROM user_data WHERE user_id = ?");
$stmt->bind_param("i", $_SESSION['user_id']); // Assuming both username and password are strings
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0)
{
    $stmt = $con->prepare("SELECT * FROM noites WHERE user_id = ?");
    $stmt->bind_param("i", $_SESSION['user_id']); // Assuming both username and password are strings
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0)
    {
        $data = $result->fetch_all();
        foreach($data as $row){
            if($row[4] != "")
            {
                unlink("../images/" . $row[4] );
            }
            if( $row[5] != "")
            {
                unlink("../videos/" . $row[5] );
            }
        }
        $stmt = $con->prepare("DELETE FROM noites WHERE user_id = ?");
        $stmt->bind_param("i", $_SESSION['user_id']); // Assuming both username and password are strings
        $stmt->execute();
        $result = $stmt->get_result();
    }else{

    }

    $stmt = $con->prepare("DELETE FROM user_data WHERE user_id = ?");
    $stmt->bind_param("i", $_SESSION['user_id']); // Assuming both username and password are strings
    $stmt->execute();

    session_destroy();

    $state = "Acount deleted Successfully.";
    $newLocation = 'http://localhost/W/project/?state=' . urlencode($state);
    header('Location: ' . $newLocation);
    exit();

}else{
    $state = "No Acount was found to delete!.";
    $newLocation = 'http://localhost/W/project/?state=' . urlencode($state);
    header('Location: ' . $newLocation);
    exit();
}
?>
