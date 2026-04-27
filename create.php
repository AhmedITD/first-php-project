<?php
include("ress/middleware.php");
checkLogin();

$error_image_message = "";
$error_video_message = "";
$state = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkLogin();
    if (empty($_FILES["image"]["name"]) && empty($_FILES["video"]["name"]) && empty($_POST["title"]) && empty($_POST["des"])) {
        $state = "You cannot save a completely empty entry.";
    } else {
        require "ress/config.php";
        require "functions.php";

        $imageValidation = image_validate();
        $videoValidation = video_validate();

        $error_image_message = $imageValidation['error'];
        $error_video_message = $videoValidation['error'];

        if ($imageValidation['valid'] && $videoValidation['valid']) {
            if (!empty($_FILES['image']['name'])) {
                $fileInfo = $_FILES["image"];
                $fileName = $fileInfo["name"];
                $tempPath = $fileInfo["tmp_name"];

                $fileExtension_image = pathinfo($fileName, PATHINFO_EXTENSION);
                $newFilename_image = uniqid() . '.' . $fileExtension_image;
                $destination = "images/" . $newFilename_image;
                move_uploaded_file($tempPath, $destination);
            }else{
                $newFilename_image = "";
            }
            if (!empty($_FILES['video']['name'])) {
                $fileInfo = $_FILES["video"];
                $fileName = $fileInfo["name"];
                $tempPath = $fileInfo["tmp_name"];

                $fileExtension_video = pathinfo($fileName, PATHINFO_EXTENSION);
                $newFilename_video = uniqid() . '.' . $fileExtension_video;
                $destination = "videos/" . $newFilename_video;
                move_uploaded_file($tempPath, $destination);
            }else{
                $newFilename_video = "";
            }

            $title = $_POST["title"];
            $des = $_POST["des"];

            if (empty($title) && empty($des) && empty($_FILES['image']['name']) && empty($_FILES['video']['name'])) {
                $state = "All the inputs are empty.";
            } else {
                $con = connect();
                $stmt = $con->prepare("INSERT INTO noites (user_id, Titile, des, image_name, video_name) VALUES (?, ?, ?, ?, ?)");
                if ($stmt) {
                    $stmt->bind_param("issss", $_SESSION['user_id'], $title, $des, $newFilename_image, $newFilename_video);
                    $stmt->execute();
                    if ($stmt->affected_rows == 0) {
                        $state = "Error occurred while saving.";
                        $newLocation = 'http://localhost/W/project/noites.php?state=' . urlencode($state);
                        header('Location: ' . $newLocation);
                        exit();
                    } else {
                        $state = "Successfully saved.";
                        $newLocation = 'http://localhost/W/project/noites.php?state=' . urlencode($state);
                        header('Location: ' . $newLocation);
                        exit();
                    }
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles/create.css">
    <title>create</title>
</head>
<body>
    <div class="app">
        <form method="post" class="form" enctype="multipart/form-data">
            <div class="p">
                <label for="title0">Enter The title</label>
                <input type="text" name="title" class="title" id="title0">
            </div>

            <div class="p">   
                <label for="des0">Enter The Description</label>
                <input type="text" name="des" class="des" id="des0">
            </div>  
            
            <div class="p">
                <label for="input-image">Choose an image</label>
                <input type="file" name="image" id="input-image" class="file-image">
                <button class="btn-image">Choose an image</button>
                <?php if ($error_image_message != "") { ?>
                    <span class="text-image error"><?php echo $error_image_message; ?></span>
                <?php } else { ?>
                    <span class="text-image">No File Chosen</span>
                <?php } ?>
            </div> 
          
            <div class="p">
                <label for="file-video">Choose a video</label>
                <input type="file" name="video" class="input-video" id="file-video">
                <button class="btn-video">Choose a video</button>
                <?php if ($error_video_message != "") { ?>
                    <span class="text-video error"><?php echo $error_video_message; ?></span>
                <?php } else { ?>
                    <span class="text-video">No File Chosen</span>
                <?php } ?>
            </div>
        
            <button type="submit" class="the_button">Create</button>
            <?php if ($state == "You cannot save a completely empty entry.") { ?>
                <span class="text-video error"><?php echo $state; ?></span>
            <?php } else { ?>
                <span class="text-video green"><?php echo $state; ?></span>
            <?php } ?>
        </form>
    </div>
    
    <script type="module" src="script/create.js"></script>
</body>
</html>
