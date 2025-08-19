<?php 
session_start();
if(!isset($_SESSION['login'])) {
    echo "<script>alert('Please Login First !');window.location.replace('form_login_210060.php');</script>";
}
if($_SESSION['usertype'] != 'Manager') {
    echo "<script>alert('Access Forbidden !');window.location.replace('form_login_210060.php');</script>";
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
                <p><a href="add_user_210060.php">ADD NEW USER </a></p>
                <div class="title_table">User List</div>
                <table border="1" cellspacing="0" cellpadding="10">
                    <tr>
                        <th>No</th>
                        <th>Name</th>
                        <th>Usertype</th>
                        <th>Fullname</th>
                        <th>Photo</th>
                        <th colspan="3">Action</th>
                    </tr>

                    <?php
                        include "connection_210060.php"; //call connection
                        $query = "SELECT * FROM user_210060"; //make a sql query
                        $users = mysqli_query($db_connection, $query); //run query
                        
                        $i = 1;
                        foreach ($users as $data) : //loop to extract data from database
                    ?>
                    <tr>
                        <td><?php echo $i++; ?></td>
                        <td><?php echo $data['username_210060']; ?></td>
                        <td><?= $data['usertype_210060'] ?></td>
                        <td><?= $data['fullname_210060'] ?></td>
                        <td><img src="uploads/users/<?= $data['photo_210060'] ?>" width="50" height="50"></td>
                        <td><a href="edit_user_210060.php?id=<?= $data['userid_210060']; ?>">Edit User</a></td>
                        <td><a href="delete_user_210060.php?id=<?= $data['userid_210060']; ?>" onclick="return confirm('Are you sure?')">Delete User</a></td>
                        <td><a href="reset_password_210060.php?id=<?= $data['userid_210060']; ?>&type=<?=$data['usertype_210060'];?>" onclick="return confirm('Are you sure reset the?')">Reset Pass</a></td>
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