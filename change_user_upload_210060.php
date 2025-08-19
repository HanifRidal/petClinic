<?php 
session_start();
if (isset($_POST['upload'])) { //check variable POST from FORM
    include "connection_210060.php"; //call connection

    $folder = 'uploads/users/'; //targetb foldert for upload
    if (move_uploaded_file($_FILES['new_photo_210060']['tmp_name'], $folder . $_FILES['new_photo_210060']['name'])){

        //success upload, get theb photo name
        $photo=$_FILES['new_photo_210060']['name'];
        if($_POST['photo_210060'] !== 'default.png') unlink($folder . $_POST['photo_210060']); // delete old photo

        } else $photo = $_POST['photo'];

        //make query for up[date photo
        $query="UPDATE user_210060 set 
        photo_210060='$photo' 
        WHERE userid_210060='$_SESSION[userid]'";

        $_SESSION['photo']=$photo;
        //run the query
        $upload=mysqli_query($db_connection,$query);

        if($upload) { //check query TRUE/success
            // if($_POST['photo_210060'] !== 'default.png')unlink($folder . $_POST['photo_210060']);

            echo "<script>alert('Change Photo success !');window.location.replace('index.php');</script>";
        } else {
            echo "<script>alert('Change Photo failed !');window.location.replace('index.php');</script>";
        }

}
?>