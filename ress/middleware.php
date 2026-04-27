<?php
function checkLogin() {
    session_start();
    if (isset($_SESSION['user_id'])) 
    {
        require "config.php";
        $con = connect();

        
        $query = "SELECT username FROM user_data WHERE user_id = ?";
        $stmt = $con->prepare($query);
        $condition = $_SESSION['user_id'];
        $stmt->bind_param("i", $condition);
        $stmt->execute();

        $result = $stmt->get_result();

        if ($result->num_rows > 0) 
        {
            // User is logged in
            return true;
        }else{
            // User is not logged in, redirect to the login page
            session_destroy();
        }

            
    } else {
        // User is not logged in, redirect to the login page
        header("location: http://localhost/W/project");
        exit();
    }
}
function checkLogedin() {
    session_start();
        if (isset($_SESSION['user_id'])) {
            // User is not logged in, redirect to the login page
            header("location: http://localhost/W/project/noites.php");
            exit();
        } else {
            // User is logged in
            return true;
        }
    }
function blocked() {
    // session_start();
    //     if (isset($_SESSION['user_id'])) {
    //         // User is not logged in, redirect to the login page
    //         header("location: http://localhost/W/project/noites.php");
    //         exit();
    //     } else {
    //         // User is logged in
    //         return true;
    //     }
    header("location: http://localhost/W/project");
    exit();
}

?>