<?php
include("ress/middleware.php");
checkLogin();

if (isset($_GET['id'])){
    $entry = $_GET;
    require "ress/config.php";
    $con = connect();
    
    $query = "SELECT * FROM noites WHERE id = ? AND user_id = ?";
    $stmt = $con->prepare($query);
    $condition_1 = $entry['id'];
    $condition_2 = $_SESSION['user_id'];
    $stmt->bind_param("ii", $condition_1, $condition_2);
    $stmt->execute();
    
    $result = $stmt->get_result();
    $a = $result->fetch_assoc();
    $oldData[] = $a;

    if ($result->num_rows > 0) 
    {   
        // remove the prefous image
        if (!empty($oldData[0]['image_name'])) 
        {
            unlink("images/" . $oldData[0]['image_name']);
        }
        // remove the prefous video
        if (!empty($oldData[0]['video_name'])) 
        {
            unlink("videos/" . $oldData[0]['video_name']);
        }
        
        $query = "DELETE FROM noites WHERE id = ?";
        $stmt = $con->prepare($query);
        $condition = $entry['id'];
        $stmt->bind_param("i", $condition);
        $stmt->execute();
        if ($stmt->affected_rows > 0) 
        {
            $con->close();
            $state = "Successfully deleted";
            $newLocation = 'http://localhost/W/project/noites.php?state=' . urlencode($state);
            header('Location: ' . $newLocation);
            exit();
        }else{
            $con->close();
            $state = "Error occurred while updating.+(you lost the files try to reuptate it)";
            $newLocation = 'http://localhost/W/project/noites.php?state=' . urlencode($state);
            header('Location: ' . $newLocation);
            exit();
        }
    } else {
        $con->close();
        $state = "Not found.";
        $newLocation = 'http://localhost/W/project/noites.php?state=' . urlencode($state);
        header('Location: ' . $newLocation);
        exit();
    }
}else{
    $state = "Not found.(wrong id)";
    $newLocation = 'http://localhost/W/project/noites.php?state=' . urlencode($state);
    header('Location: ' . $newLocation);
    exit();
}
?>