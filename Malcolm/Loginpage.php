<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Form </title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <link rel="icon" type="image/jpg" href="pic/malcolm.jpg">

</head>

<body>


    <?php include 'mynavbar1.php' ?>

    <!---Add Product Form----->
    <div style="margin: auto; width: 500px; padding-top: 50px;">

        <form action="Loginpage.php" method="POST" enctype="multipart/form-data">


            <h1>Registration Form</h1>


            <input type="text" required name="uname" placeholder="Username" class="dectext form-control">
            <br>
            <input type="email" required name="uemail" placeholder="Email Address" class="dectext form-control">
            <br>
            <input type="date" required name="udob" placeholder="Date of Birth" class="dectext form-control">
            <br>
            <input type="file" required name="upic" placeholder="Profile picture" class="dectext form-control">
            <br>
            <textarea name="uaddress" required placeholder="Home Address" class="dectext form-control"></textarea>
            <br>
            <input type="tel" required name="utel" placeholder="Contact Number" class="dectext form-control">
            <br>
            <input type="password" onkeyup="checkPassword();" required name="upass" id="upass" placeholder="Password" class="dectext form-control">
            <br>
            <input type="Password" onkeyup="checkPassword();" required name="upassconfirm" id="upassconfirm" placeholder="Confirm Password" class="dectext form-control"> <span id="setImage"></span>
            <br>

            <input type="submit" value="Submit" class="btn btn-success">
            <br>

        </form>
    </div>

    <?php include 'footer.php' ?>
    <!---Add Product Form----->

    <script>
        function checkPassword() {
            var pass = document.getElementById("upass").value;
            var confirmpass = document.getElementById("upassconfirm").value;
            if (pass == confirmpass && pass != "") {
                document.getElementById("setImage").innerHTML = "<img src ='pic/ok.png' height='30'>";
            } else {
                document.getElementById("setImage").innerHTML = "<img src ='pic/notok.png' height='30'>";
            }
        }
    </script>


    <?php
    if (isset($_POST["uname"])) {
        $user_name = $_POST["uname"];
        $user_email = $_POST["uemail"];
        $user_dob = $_POST["udob"];
        $user_tel = $_POST["utel"];
        $user_address = $_POST["uaddress"];
        $user_password = $_POST["upass"];
        $user_confirm_pass = $_POST["upassconfirm"];
        $propic1 = "";

        if ($user_password == $user_confirm_pass) {

            //------------------------------------------------------Are there any product already from this name?

            $sever_name = "localhost";
            $db_uname = "root";
            $db_pass = "";
            $db_name = "malcomdb";

            $conn = mysqli_connect($sever_name, $db_uname, $db_pass, $db_name);
            $is_ok_to_add_product = false;
            if (!$conn) {
                die("Connection failed: " . mysqli_connect_error());
            } else {

                $sql = "SELECT * From userdata where uemail='" . $user_email . "'";

                $result = $conn->query($sql);
                if ($result->num_rows > 0) {
                    echo "<script>alert('There is already an user in this name.. Try again..');</script>";
                    $_POST["uname"] = null;
                    $is_ok_to_add_product = false;
                } else {
                    $is_ok_to_add_product = true;
                }
                $conn->close();
            }
            //------------------------------------------------------Are there any product already from this name?





            if ($is_ok_to_add_product) {

                //------------------------------------------------------Pic upload

                // Check if file was uploaded without errors
                if (isset($_FILES["upic"]) && $_FILES["upic"]["error"] == 0) {
                    $allowed = array("jpg" => "image/jpg", "jpeg" => "image/jpeg", "gif" => "image/gif", "png" => "image/png");
                    $filename = $_FILES["upic"]["name"];
                    $filetype = $_FILES["upic"]["type"];
                    $filesize = $_FILES["upic"]["size"];

                    // Verify file extension
                    $ext = pathinfo($filename, PATHINFO_EXTENSION);
                    if (!array_key_exists($ext, $allowed)) die("Error: Please select a valid file format.");

                    // Verify file size - 5MB maximum
                    $maxsize = 5 * 1024 * 1024;
                    if ($filesize > $maxsize) die("Error: File size is larger than the allowed limit.");

                    // Verify MYME type of the file
                    if (in_array($filetype, $allowed)) {
                        // Check whether file exists before uploading it
                        if (file_exists("pic/" . $filename)) {
                            echo $filename . " is already exists.";
                        } else {
                            move_uploaded_file($_FILES["upic"]["tmp_name"], "pic/" . $filename);
                            $propic1 = "pic/" . $filename;
                        }
                    } else {
                        echo "Error: There was a problem uploading your file. Please try again.";
                    }
                } else {
                    echo "Error: " . $_FILES["upic"]["error"];
                }


                //------------------------------------------------------Pic upload


                $conn = mysqli_connect($sever_name, $db_uname, $db_pass, $db_name);

                if (!$conn) {
                    die("Connection failed: " . mysqli_connect_error());
                } else {


                    $sql = "INSERT INTO userdata (uname, uemail, udob, upic, uaddress, utel, upass) 
                VALUES ('" . $user_name . "', '" . $user_email . "',
                 '" . $user_dob . "', '" . $propic1 . "',
                  '" . $user_address . "' , '" . $user_tel . "', '" . $user_password . "')";

                    if ($conn->query($sql) === TRUE) {
                        echo "<script>alert('New user added successfully');</script>";
                        $_POST["uname"] = null;
                    } else {
                        echo "<script>alert('Error: " . $sql . "<br>" .
                            $conn->error . "');</script>";
                    }

                    $conn->close();
                }
            }
        } else {
            echo "<script>alert('Password are not matching');</script>";
        }
    }
    ?>