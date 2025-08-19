<?php 
if (isset($_POST['upload'])) { //check variable POST from FORM
    include "connection_210060.php"; //call connection

    $folder = 'uploads/pets/'; //targetb foldert for upload
    if (move_uploaded_file($_FILES['new_photo_210060']['tmp_name'], $folder . $_FILES['new_photo_210060']['name'])){

        //success upload, get theb photo name
        $photo=$_FILES['new_photo_210060']['name'];

        //make query for up[date photo
        $query="UPDATE pet_210060 set pet_photo_210060='$photo' WHERE pet_id_210060='$_POST[pet_id_210060]'";

        //run the query
        $upload=mysqli_query($db_connection,$query);

        if($upload) { //check query TRUE/success
            if($_POST['pet_photo_210060'] !== 'default.png')unlink($folder . $_POST['pet_photo_210060']);

            echo "<script>alert('Change Photo success !');window.location.replace('read_pet_210060.php');</script>";
        } else {
            echo "<script>alert('Change Photo failed !');window.location.replace('pet_photo_210060.php?id=$_POST[pet_id_210060]');</script>";
        }
    //failed upload
    } else {
        echo "<script>alert('upload foto failed !');window.location.replace('pet_photo_210060.php?id=$_POST[pet_id_210060]');</script>";
    }
}
?>