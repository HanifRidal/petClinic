<?php
		session_start();
		//call connection
		include "connection_210060.php";
		
		//query select
		$query = "SELECT * FROM user_210060 WHERE userid_210060= '$_SESSION[userid]'";
		
		//run query
		$user=mysqli_query($db_connection,$query);
		
		//extract data
		$data=mysqli_fetch_assoc($user);
	?>
<!doctype html>
<html>
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Photo</title>
    <link rel="stylesheet" href="pet.css"></head>
</head>
<body>
    <div class="container">
        <?php
        include "header.php";
        include "sidebar.php";
        ?>
        
        <main id="main">
            <div class="container_table">
            <div class="title">Change User Photo</div>
	
            <form method="POST" action="change_user_upload_210060.php" enctype="multipart/form-data">
                <table align="center">
                    <tr>
                        <td><img src="uploads/users/<?= $_SESSION['photo']?>" width="150" height="150"></td> 
                    </tr>
                    <tr>
                        <td class="add-td">Upload new photo</td>
                    </tr>
                    <tr>
                        <td><input class="add-input" type="file" name="new_photo_210060" required></td>
                    </tr>
                    <tr>
                        <td>&nbsp;
                            <button class="action-btn" type="submit" name="upload">Save</button>
                            <button class="action-btn"><a href="index.php">Cancel</a></button>
                            <input type="hidden" name="photo_210060" value="<?= $data['photo_210060'] ?>" />
                            <input type="hidden" name="userid_210060" value="<?= $data['userid_210060'] ?>" />
                        </td>
                    </tr>
                </table>
            </form>
        </main>
        <?php
        include "footer.php";
        ?>
    </div>
</body>
</html>