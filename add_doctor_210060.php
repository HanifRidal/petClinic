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
    <title>Hanif's Pet Clinic</title>
</head>
<body>
    <div class="container">
        <?php
        include "header.php";
        include "sidebar.php";
        ?>
        
        <main id="main">
            <div class="container_table">
                <div class="title">Form Add Doctor</div>
                <form method="post" action="create_doctor_210060.php">
                    <table>
                        <tbody>
                        <tr>
                            <td>Name</td>
                            <td><input type="text" name="doc_name_210060" required=""></td>
                        </tr>
                        <tr>
                            <td>Gender</td>
                            <td>
                                <input type="radio" name="doc_gender_210060" value="Male" required=""> Male |
                                <input type="radio" name="doc_gender_210060" value="Female" required=""> Female 
                            </td>
                        </tr>
                        <tr>
                            <td>Age</td>
                            <td><input type="number" name="doc_age_210060" required=""></td>
                        </tr>
                        <tr>
                            <td>Address</td>
                            <td><textarea name="doc_address_210060" required=""></textarea></td>
                        </tr>
                        <tr>
                            <td>Phone</td>
                            <td><input type="number" name="doc_phone_210060" required=""></td>
                        </tr>
                        <tr>
                            <td></td>
                            <td>
                                <input type="submit" class="button" name="save" value="SAVE">
                                <input type="reset" class="button" name="reset" value="RESET">
                            </td>
                        </tr>
                        </tbody>
                    </table>
                </form>
            </div>
        </main>
        <?php
        include "footer.php";
        ?>
    </div>
    
</body>
</html>