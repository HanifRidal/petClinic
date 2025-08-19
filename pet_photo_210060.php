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
    <div class="container">
        <?php
        include "header.php";
        include "sidebar.php";
        ?>
        
        <main id="main">
            <div class="container_table">
                <div class="title">Form Edit Pet</div>
                <?php
                    //call connection
                    include "connection_210060.php";

                    //makke query SELECT FROM WHERE
                    $query = "SELECT * FROM pet_210060 WHERE pet_id_210060 ='$_GET[id]'";
                    
                    //run query
                    $pet = mysqli_query ($db_connection, $query);

                    //extract data from query result
                    $data = mysqli_fetch_assoc ($pet);
                ?>
                <form method="post" action="pet_upload_210060.php" enctype="multipart/form-data">
                    <table>
                        <tr>
                            <td></td>
                            <td>
                                <img src="uploads/pets/<?= $data['pet_photo_210060'] ?>" width="100" height="100">
                            </td>
                        </tr>
                        <tr>
                            <td>New Photo</td>
                            <td>: <input type="file" name="new_photo_210060" value="<?=$data['pet_name_210060']?>" required></td>
                        </tr>

                        <tr>
                            <td>&nbsp;</td>
                            <td>&nbsp;
                                <input type="submit" name="upload" value="UPLOAD" />
                                <input type="hidden" name="pet_photo_210060" value="<?=$data['pet_photo_210060']?>" />
                                <input type="hidden" name="pet_id_210060" value="<?=$data['pet_id_210060']?>" />
                            </td>
                        </tr>
                </table>
                </form>
                <p><a href="read_pet_210060.php">CANCEL</a></p>
            </div>
        </main>
        <?php
        include "footer.php";
        ?>
    </div>
</body>
</html>