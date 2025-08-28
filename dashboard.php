<?php

session_start();
require "includes/database_connect.php";

if(!isset($_SESSION["user_id"])){
    header("location: index.php");
    die();
}
$user_id = intval($_SESSION["user_id"]);

$sql_1 = "SELECT * FROM users WHERE id = $user_id";
$result_1 = mysqli_query($conn, $sql_1);
if(!$result_1){
    echo "Something Went Wrong!";
    return;
}
$user = mysqli_fetch_assoc($result_1);
if(!$user){
    echo "Something Went Wrong!";
    return;
}

$sql_2 = "SELECT p.*
            FROM interest_user_properties iup
            INNER JOIN properties p ON iup.property_id = p.id
            WHERE iup.user_id = $user_id";
$result_2 = mysqli_query($conn, $sql_2);
if(!$result_2){
    echo "Something Went Wrong!";
    return;
}
$interested_properties = mysqli_fetch_all($result_2,MYSQLI_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | PGLife</title>

    <?php
    include "includes/head_links.php";
    ?>
    <link href="css/dashboard.css" rel="stylesheet" />
</head>

<body>
    <?php
    include "includes/header.php";
    ?>

    <nav aria-label="breadcrumb">
        <ol class="breadcrumb py-2">
            <li class="breadcrumb-item">
                <a href="index.html">Home</a>
            </li>
            <li class="breadcrumb-item active" aria-current="page">
                Dashboard
            </li>
        </ol>
    </nav>


    <div class="my-profile page-container">
        <h1>My Profile</h1>
        <div class="row">
            <div class="col-md-3 profile-img-container">
                <i class="fas fa-user profile-img"></i>
            </div>
            <div class="col-md-9">
                <div class="row no-gutters justify-content-between align-items-end">
                    <div class="col-12">
                        <h4><?php echo htmlspecialchars($user['name']); ?></h4>
                        <p>Email: <?php echo htmlspecialchars($user['email']); ?></p>
                        <p>Phone: <?php echo htmlspecialchars($user['phone']); ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="my-interested-properties">
        <div class="page-container">
            <h1>My Interested Properties</h1>
            <?php if (count($interested_properties) == 0) { ?>
                <p>You have not marked any properties as interested yet.</p>
            <?php } else { ?>
                <?php foreach($interested_properties as $property) {
                    $property_images = glob("img/properties/" . $property['id'] . "/*");
                ?>
                <div class="property-card row">
                    <div class="image-container col-md-4">
                        <img src="<?php echo isset($property_images[0]) ? $property_images[0] : 'img/default.png'; ?>" />
                    </div>
                    <div class="content-container col-md-8">
                        <div class="property-name"><?php echo htmlspecialchars($property['name']); ?></div>
                        <div class="property-address"><?php echo htmlspecialchars($property['address']); ?></div>
                        <div class="property-gender">
                            <img src="img/<?php echo $property['gender']; ?>.png" />
                        </div>
                        <div class="rent">Rs <?php echo htmlspecialchars($property['rent']); ?>/- per month</div>
                        <a href="property_detail.php?property_id=<?php echo $property['id']; ?>" class="btn btn-primary mt-2">View</a>
                    </div>
                </div>
                <?php } ?>
            <?php } ?>
        </div>
    </div>

    <?php
    include "includes/signup_modal.php";
    include "includes/login_modal.php";
    include "includes/footer.php";
    ?>
</body>
</html>