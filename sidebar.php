<aside id="mySidebar" class="sidebar uppercase middle">
    <img src="uploads/users/<?= $_SESSION['photo']?>" width="120" height="150"> 
    <p margin="20px">Welcome <?= $_SESSION['fullname'];?>, you are login as <?=$_SESSION['usertype']; ?></p>
    
        <div class="closebtn" onclick="closeNav()">×</div>
        <ul class="sidebar-ul">
            <li><a href="index.php">Home</a></li>
            <li><a href="read_doctor_210060.php">Doctor</a></li>
            <li><a href="read_pet_210060.php">Pet</a></li>
            <?php if($_SESSION['usertype'] == 'Manager') { ?>
            <li><a href="read_user_210060.php">User</a></li>
            <li><a href="monthly_report_210060.php">Monthly Report</a></li> <?php } ?>
            <li><a href="change_user_photo_210060.php">Change photo</a></li>
            <li><a href="change_password_210060.php">Change Password</a></li>
        </ul>
</aside>

<script src="test.js"></script>