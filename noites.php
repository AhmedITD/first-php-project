<?php
include("ress/middleware.php");
checkLogin();

include("ress/config.php");

    function fetchAllData() {


    $con = connect(); // Your database connection function

    if (!$con) {
        return []; // Return an empty array or handle the error
    }else{

    // $query = "SELECT * FROM noites WHERE user_id = $_SESSION['user_id']";
    $stmt = $con->prepare("SELECT * FROM noites WHERE user_id = ?");
    $stmt->bind_param("s", $_SESSION['user_id']); // Assuming both username and password are strings
    $stmt->execute();
    $result = $stmt->get_result();

    if (!$result) {
        return []; //handle the error
    }

    $data = [];

    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }

    return $data;
  }
}
$data = fetchAllData();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<!-- Your head content -->
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<link rel="stylesheet" href="styles/style.css">
<title>app</title>

</head>
<body>
    <!-- Your HTML structure -->
    <div class="app">
    <?php if (isset($_GET['state'])) {?>
    <?php if ($_GET['state'] == "Successfully updated" || $_GET['state'] == "Successfully deleted") { ?>
    <span  class="green"><?php echo $_GET['state'];?></span>
    <?php }else {?> 
    <span  class="error"><?php echo $_GET['state'];?></span>
    <?php }} ?>


    <nav>
      <li>
        <a href="ress/logout.php">logout</a>
      </li>
      <li>
        <a href="ress/deleteAcount.php">delete Acount</a>
      </li>
    </nav>

        <div class="margin"></div>
        <!-- Display fetched data -->
        <?php foreach ($data as $entry): ?>
            <div class="content">
              <div class="outher_content">
                <h1 class="title"><?php echo $entry['Titile'];?></h1>
                <p class="desccrition"><?php echo $entry['des'];?></p>
                <h2 class="data"><?php echo $entry['created_at'];?></h2>

                <div method="get" class="the_buttons_L">

                  <form method="get" action="delete.php" class="f1">
                  <input type="hidden" name="id" value="<?php echo $entry['id'];?>">
                  <button class="delete">Delete</button>
                  </form>

                  <form method="get" action="edite.php" class="f2">
                  <input type="hidden" name="id" value="<?php echo $entry['id'];?>">
                  <button class="edite">Edite</button>
                  </form>

                </div>
              </div>

              <div class="img_content">

                <div class="the_buttons_R">
                  <button  class="video-btn">Video</button>
                  <button class="image-btn">Image</button>
                </div>
                <img  class="image" src="images/<?php if($entry['image_name'] == ""){echo "NotFound.jpg" ;}else{echo $entry['image_name'] ;}?>">
                <video class="video dis" src="videos/<?php if($entry['video_name'] == ""){echo "NotFound.jpg" ;}else{echo $entry['video_name'] ;}?>"></video>
                 <!-- echo $entry['video_name']; -->
              </div>

            </div>
        <?php endforeach; ?>


        <form  action="create.php" class="form">
          <button class= ="create">+</button>
        </form>
    </div>

    <!-- Your script imports and other content -->
    <script type="module" src="script/index.js"></script>
</body>
</html>
