<?php 
include("ress/middleware.php");
checkLogin();

$error_video_message = "";
$error_image_message = "";
$state = "";
$entry = $_GET;
$readed = false;


if (isset($_GET['id'])){
    // database connection
require "ress/config.php";

$con = connect();

$query = "SELECT Titile, des,  image_name, video_name FROM noites WHERE id = ? AND user_id = ?";
$stmt = $con->prepare($query);
$condition_1 = $entry['id'];
$condition_2 = $_SESSION['user_id'];
$stmt->bind_param("ii", $condition_1, $condition_2);
$stmt->execute();

$result = $stmt->get_result();

    if ($result->num_rows > 0) 
    {   
        while ($row = $result->fetch_assoc()) {
            $oldData[] = $row;
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') 
{
    $title = $_POST["title"];
    $des = $_POST["des"];
    if ($_FILES['image']['name'] !== "" && $_FILES['video']['name'] !== "") /////////////////////////////////////////// 1
    {                                                                  
                                                                    
    require "functions.php";                                            
    
    $imageValidation = image_validate();
    $videoValidation = video_validate();
    
    $error_image_message = $imageValidation['error'];
    $error_video_message = $videoValidation['error'];

    if ($imageValidation['valid'] && $videoValidation['valid'])
    {
        if ($_FILES['image']['name'] !== "") 
        {
            $fileInfo = $_FILES["image"];
            $fileName = $fileInfo["name"];
            $tempPath = $fileInfo["tmp_name"];

            // Remove the previous image
            if (!empty($oldData[0]['image_name'])) 
            {
                unlink("images/" . $oldData[0]['image_name']);
            }
        
        // Move the uploaded image
        $fileExtension_image = pathinfo($fileName, PATHINFO_EXTENSION);
        $newFilename_image = uniqid() . '.' . $fileExtension_image;
        $destination = "images/" . $newFilename_image;
        move_uploaded_file($tempPath, $destination);
        
        // Update the image name in the database
        $newImageName  = $newFilename_image;
        } else {
            if ($_FILES['image']['name'] == "") {
                $newImageName = "";
        }    
    }
    
    // Handle video upload
    if ($_FILES['video']['name'] !== "") {
        $fileInfo = $_FILES["video"];
        $fileName = $fileInfo["name"];
        $tempPath = $fileInfo["tmp_name"];
        print_r($oldData);
        // Remove the previous video
        if (!empty($oldData[0]['video_name'])) {
            unlink("videos/" . $oldData[0]['video_name']);
        }
        
        // Move the uploaded video
        $fileExtension_video = pathinfo($fileName, PATHINFO_EXTENSION);
        $newFilename_video = uniqid() . '.' . $fileExtension_video;
        $destination = "videos/" . $newFilename_video;
        move_uploaded_file($tempPath, $destination);
        
        // Update the video name in the database
        $newVideoName = $newFilename_video;
    } else {
        if ($_FILES['image']['name'] == "") {
            $newVideoName = "";
        }
    }
    // Update the entry in the database
    $con = connect();
    $stmt = $con->prepare("UPDATE noites SET Titile = ?, des = ?, image_name = ?, video_name = ? WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ssssii", $title, $des, $newImageName, $newVideoName, $entry['id'], $_SESSION['user_id']);
    $stmt->execute();
    
    if ($stmt->affected_rows > 0) {
        $con->close();
        $state = "Successfully updated";
        $newLocation = 'http://localhost/W/project/noites.php?state=' . urlencode($state);
        header('Location: ' . $newLocation);
        exit();
    } else {
        
        $state = "Error occurred while updating.";
        $newLocation = 'http://localhost/W/project/noites.php?state=' . urlencode($state);
        header('Location: ' . $newLocation);
        exit();
    }
    }
    } elseif ($_FILES['image']['name'] !== "" && $_FILES['video']['name'] == "") /////////////////////////////////////////// 2
    {
    require "functions.php";
    
    $imageValidation = image_validate();
    
    $error_image_message = $imageValidation['error'];

    if ($imageValidation['valid'])
    {
        if ($_FILES['image']['name'] !== "") 
        {
            $fileInfo = $_FILES["image"];
            $fileName = $fileInfo["name"];
            $tempPath = $fileInfo["tmp_name"];

            // Remove the previous image
            if (!empty($oldData[0]['image_name'])) 
            {
                unlink("images/" . $oldData[0]['image_name']);
            }
        
        // Move the uploaded image
        $fileExtension_image = pathinfo($fileName, PATHINFO_EXTENSION);
        $newFilename_image = uniqid() . '.' . $fileExtension_image;
        $destination = "images/" . $newFilename_image;
        move_uploaded_file($tempPath, $destination);
        
        // Update the image name in the database
        $newImageName  = $newFilename_image;
    } else {
        if ($_FILES['image']['name'] == "") {
            $newImageName = "";
        }
    }
    
    // Update the entry in the database
    $con = connect();
    $stmt = $con->prepare("UPDATE noites SET Titile = ?, des = ?, image_name = ? WHERE id = ? AND user_id = ?");
    $stmt->bind_param("sssii", $title, $des, $newImageName, $entry['id'], $_SESSION['user_id']);
    $stmt->execute();
    
    if ($stmt->affected_rows > 0) {
        $con->close();
        $state = "Successfully updated";
        $newLocation = 'http://localhost/W/project/noites.php?state=' . urlencode($state);
        header('Location: ' . $newLocation);
        exit();
    } else {
        $state = "Error occurred while updating.";
        $newLocation = 'http://localhost/W/project/noites.php?state=' . urlencode($state);
        header('Location: ' . $newLocation);
        exit();
    }
    }
    }elseif ($_FILES['image']['name'] == "" && $_FILES['video']['name'] !== "") /////////////////////////////////////////// 3
    {
    
        require "functions.php";                                            

        $videoValidation = video_validate();
        
        $error_video_message = $videoValidation['error'];
    
        if ($videoValidation['valid'])
        {
        // Handle video upload
        if ($_FILES['video']['name'] !== "") {
            $fileInfo = $_FILES["video"];
            $fileName = $fileInfo["name"];
            $tempPath = $fileInfo["tmp_name"];
            
            // Remove the previous video
            if (!empty($oldData[0]['video_name'])) {
                unlink("videos/" . $oldData[0]['video_name']);
            }
            
            // Move the uploaded video to the "videos" directory
            $fileExtension_video = pathinfo($fileName, PATHINFO_EXTENSION);
            $newFilename_video = uniqid() . '.' . $fileExtension_video;
            $destination = "videos/" . $newFilename_video;
            move_uploaded_file($tempPath, $destination);
            
            // Update the video name in the database
            $newVideoName = $newFilename_video;
        } else {
            if ($_FILES['image']['name'] == "") {
                $newVideoName = "";
            }
        }
        // Update the entry in the database
        $con = connect();
        $stmt = $con->prepare("UPDATE noites SET Titile = ?, des = ?, video_name = ? WHERE id = ? AND user_id = ?");
        $stmt->bind_param("sssii", $title, $des, $newVideoName, $entry['id'], $_SESSION['user_id']);
        $stmt->execute();
        
        if ($stmt->affected_rows > 0) {
            $con->close();
            $state = "Successfully updated";
            $newLocation = 'http://localhost/W/project/noites.php?state=' . urlencode($state);
            header('Location: ' . $newLocation);
            exit();
        } else {
            $state = "Error occurred while updating.";
            $newLocation = 'http://localhost/W/project/noites.php?state=' . urlencode($state);
            header('Location: ' . $newLocation);
            exit();
        }
        }

    }elseif ($_FILES['image']['name'] == "" && $_FILES['video']['name'] == "") /////////////////////////////////////////// 4 
    {
        print_r($_FILES);
        // Update the entry in the database
        $con = connect();
        $stmt = $con->prepare("UPDATE noites SET Titile = ?, des = ? WHERE id = ? AND user_id = ?");
        $stmt->bind_param("ssii", $title, $des, $entry['id'], $_SESSION['user_id']);
        $stmt->execute();
        
        if ($stmt->affected_rows > 0) {
            $con->close();
            $state = "Successfully updated";
            $newLocation = 'http://localhost/W/project/noites.php?state=' . urlencode($state);
            header('Location: ' . $newLocation);
            exit();
        } else {
            $state = "Error occurred while updating.";
            $newLocation = 'http://localhost/W/project/noites.php?state=' . urlencode($state);
            header('Location: ' . $newLocation);
            exit();
        }
    }
}
if (isset($_GET['id']))
{

if ($result->num_rows > 0) 
{   
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles/create.css">
    <title>edite</title>
</head>
<body>
    <div class="app">
        <form method="post" class="form" enctype="multipart/form-data">
            <div class="p">
                <label for="title0">Enter The title</label>
                <input type="text" name="title" class="title" id="title0" value = "<?php echo $oldData[0]['Titile'];?>">
            </div>

            <div class="p">   
                <label for="des0">Enter The Description</label>
                <input type="text" name="des" class="des" id="des0" value = "<?php echo $oldData[0]['des'];?>">
            </div>  
            
            <div class="p">
                <label for="input-image">Choose an image</label>
                <input type="file" name="image" id="input-image" class="file-image" <?php ?>>
                <button class="btn-image">change The image?</button>

                <?php if ($error_image_message != "") { ?>
                    <span class="text-image error"><?php echo $error_image_message; ?></span>
                <?php } else { ?>
                    <span class="text-image"></span>
                    <input type="hidden" name="curImageName" class="curImageName" id="curImageName" value="">
                <?php } ?>

            </div> 
        
            <div class="p">
                <label for="file-video">Choose a video</label>
                <input type="file" name="video" class="input-video" id="file-video" value="<?php ?>" >
                <button class="btn-video">change The video?</button>

                <?php if ($error_video_message != "") { ?>
                    <span class="text-video error"><?php echo $error_video_message; ?></span>
                    <?php } else { ?>
                    <span class="text-video"></span>
                    <input type="hidden" name="curVideoName" class="curVideoName" id="curVideoName" value="">
                <?php } ?>

            </div>
        
            <button type="submit" class="the_button">Create</button>

            <?php if ($state == "Successfully updated") {// You cannot save a completely empty entry. ?>
                <span class="text-video green"><?php echo $state; ?></span>
                <?php } else { ?>
                    <span class="text-video error"><?php echo $state; ?></span>
            <?php } ?>

        </form>
    </div>
    
<script type="module" src="script/create.js"></script>

</body>
</html>

<?php                            
} else { // ($result->num_rows > 0)
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles/create.css">
    <title>edite</title>
</head>
<body>
    <h2>no noit found!(wronge id)</h2>
 </body>
</html>

<?php
    }
} else { // (isset($_GET['id']))
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles/create.css">
    <title>edite</title>
</head>
<body>
    <h2>no noit found!(no id)</h2>
</body>
</html>

<?php
}
