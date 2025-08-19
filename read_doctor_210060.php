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
    <script src="test.js"></script>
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
                <p><a href="add_doctor_210060.php">ADD NEW DOCTOR </a></p>
                <div class="title_table">Doctors List</div>
                <table class="container_table"  border="1" cellspacing="0" cellpadding="10">
                    <tr>
                        <th>No</th>
                        <th>Name</th>
                        <th>Gender</th>
                        <th>Age (Year)</th>
                        <th>Address</th>
                        <th>Phone</th>
                        <th>Photo</th>
                        <th colspan="2">Action</th>
                    </tr>

                    <?php
                        include "connection_210060.php"; //call connection
                        $query = "SELECT * FROM doc_210060"; //make a sql query
                        $docs = mysqli_query($db_connection, $query); //run query
                        
                        $i = 1;
                        foreach ($docs as $data) : //loop to extract data from database
                    ?>
                    <tr>
                        <td><?php echo $i++; ?></td>
                        <td><?php echo $data['doc_name_210060']; ?></td>
                        <td><?= $data['doc_gender_210060'] ?></td>
                        <td><?= $data['doc_age_210060'] ?></td>
                        <td><?= $data['doc_address_210060'] ?></td>
                        <td><?= $data['doc_phone_210060'] ?></td>
                        <td>
                            <img src="uploads/doctors/<?= $data['doc_photo_210060'] ?>" width="50" height="50">
                        </td>
                        <td><a href="edit_doctor_210060.php?id=<?= $data['doc_id_210060'] ?>">Edit Doctor</a></td>
                        <td><a href="delete_doctor_210060.php?id=<?= $data['doc_id_210060'] ?>" onclick="return confirm('Are you sure?')">Delete Doctor</a></td>
                    </tr>
                    <?php endforeach; ?>
                </table>
            </div>
        </main>
        <?php
        include "footer.php";
        ?>
    </div>
    

</body>
</html>