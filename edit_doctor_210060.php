<?php 
session_start();
if(!isset($_SESSION['login'])) {
    echo "<script>alert('Please Login First !');window.location.replace('form_login_210060.php');</script>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="pet.css">
    <title>Pet CLinic Hanif</title>
</head>
<body>
    <?php
        //call connection
        include "connection_210060.php";

        //makke query SELECT FROM WHERE
        $query = "SELECT * FROM doc_210060 WHERE doc_id_210060 ='$_GET[id]'";
        
        //run query
        $doc = mysqli_query ($db_connection, $query);

        //extract data from query result
        $data = mysqli_fetch_assoc ($doc);
    ?>
    <div class="container">
        <?php
        include "header.php";
        include "sidebar.php";
        ?>
        
        <main id="main">
            <div class="container_table">
                <div class="title">Form Edit Doctor</div>
                <form method="post" action="update_doctor_210060.php" enctype="multipart/form-data">
                    <table>
                        <tr>
                            <td>Name</td>
                            <td><input type="text" name="doc_name_210060" value="<?=$data['doc_name_210060']?>" required></td>
                        </tr>
                        <tr>
                            <td>Gender</td>
                            <td>
                                <input type="radio" name="doc_gender_210060" value="Male" <?= ($data['doc_gender_210060'])=='Male'?'checked':''?> required=""> Male |
                                <input type="radio" name="doc_gender_210060" value="Female" <?= ($data['doc_gender_210060'])=='Female'?'checked':''?> required=""> Female 
                            </td>
                        </tr>
                        <tr>
                            <td>Age</td>
                            <td><input type="number" name="doc_age_210060" value="<?=$data['doc_age_210060']?>" required=""></td>
                        </tr>
                        <tr>
                            <td>Address</td>
                            <td><textarea name="doc_address_210060" required=""><?=$data['doc_address_210060']?></textarea></td>
                        </tr>
                        <tr>
                            <td>Phone</td>
                            <td><input type="number" name="doc_phone_210060" value="<?=$data['doc_phone_210060']?>" required=""></td>
                        </tr>
                        <tr>
                            <td>Photo</td>
                            <td>
                                <img src="uploads/doctors/<?= $data['doc_photo_210060']; ?>" width="200px">
                                <input type="file" name="new_photo_210060">
                            </td>
                        </tr>
                        <tr>
                            <td></td>
                            <td>
                                <input type="submit" name="save" value="SAVE">
                                <input type="reset" name="reset" value="RESET">
                                <input type="hidden" name="doc_id_210060" value="<?=$data['doc_id_210060']?>">
                                <input type="hidden" name="doc_photo_210060" value="<?= $data['doc_photo_210060']; ?>" />
                            </td>
                        </tr>
                    </table>
                </form>
                <p><a href="read_doctor_210060.php">CANCEL</a></p>
            </div>
        </main>
        <?php
        include "footer.php";
        ?>
    </div>
</body>
</html>