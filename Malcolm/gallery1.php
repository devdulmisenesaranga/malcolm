<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gallery Page </title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <link rel="icon" type="image/jpg" href="pic/malcolm.jpg">
    <link rel="stylesheet" href="malcolm.css">
</head>

<body>


    <?php include 'mynavbar1.php' ?>

    <!---Add Product Form----->
    <div style="margin: auto; width: 500px; padding-top: 50px;">

        <form action="gallery1.php" method="POST" enctype="multipart/form-data">

            <h1>Gallery Page</h1>
            <br>

            <div class="container">
                <div class="row">
                    <?php
                    // Directory where images are stored
                    $imageDirectory = 'pic/';

                    // Array of images to display
                    $pic = array('a.jpg', 'B.jpg', 'a.jpg', 'B.jpg'); // Add 'a.jpg' to the array

                    // Loop through the images and display them
                    foreach ($pic as $image) {
                        echo '<div class="col-md-3 mb-3">';
                        echo '<img src="' . $imageDirectory . $image . '" class="img-fluid">';
                        echo '</div>';
                    }
                    ?>
                </div>

                <div class="row">
                    <?php
                    // Directory where images are stored
                    $imageDirectory = 'pic/';

                    // Array of images to display
                    $pic = array('a.jpg', 'B.jpg', 'a.jpg', 'B.jpg'); // Add 'a.jpg' to the array

                    // Loop through the images and display them
                    foreach ($pic as $image) {
                        echo '<div class="col-md-3 mb-3">';
                        echo '<img src="' . $imageDirectory . $image . '" class="img-fluid">';
                        echo '</div>';
                    }
                    ?>
                </div>

                <div class="row">
                    <?php
                    // Directory where images are stored
                    $imageDirectory = 'pic/';

                    // Array of images to display
                    $pic = array('a.jpg', 'B.jpg', 'a.jpg', 'B.jpg'); // Add 'a.jpg' to the array

                    // Loop through the images and display them
                    foreach ($pic as $image) {
                        echo '<div class="col-md-3 mb-3">';
                        echo '<img src="' . $imageDirectory . $image . '" class="img-fluid">';
                        echo '</div>';
                    }
                    ?>
                </div>

            </div>
        </form>
    </div>

</body>

</html>