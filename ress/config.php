<?php
if (!function_exists('connect')) {
// session_start();
define("SERVER", "localhost");
define("USERNAME", "root");
define("PASSWORD", "");
define("DB", "noit");
function connect()
        {
            $conn = new mysqli(SERVER, USERNAME, PASSWORD, DB);
            if ($conn->connect_error != 0) {
                $error = $conn->connect_error;
                $error_date = date("l jS \of F Y h:i:s A");
                $messeg = "{$error} | {$error_date} \r\n ";
                file_put_contents("ress/error.txt", $messeg, FILE_APPEND);
                return false;
            } else {
                return $conn;
            }
        }
}
?>