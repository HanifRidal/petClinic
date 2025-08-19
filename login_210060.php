<?php
session_start(); //start session
if(isset($_POST['login'])) { //check post variable
    include 'connection_210060.php';
    
    //make query based on username
    $query="SELECT * FROM user_210060 WHERE username_210060='$_POST[username_210060]'";

    //run query 
    $login=mysqli_query($db_connection,$query);
    
    if(mysqli_num_rows($login) > 0) { //check if the username found or not
        $user=mysqli_fetch_assoc($login); //if user found, ectract the data
        if(password_verify($_POST['password_210060'], $user['password_210060'])) { //verify the data
        
        // if password match, then make session variable
        $_SESSION['login']=TRUE;
        $_SESSION['userid']=$user['userid_210060'];
        $_SESSION['username']=$user['username_210060'];
        $_SESSION['password']=$user['password_210060'];
        $_SESSION['usertype']=$user['usertype_210060'];
        $_SESSION['fullname']=$user['fullname_210060'];
        $_SESSION['photo']=$user['photo_210060'];
        
        echo "<script>alert('login success !');window.location.replace('index.php');</script>";
        } else {
            echo "<script>alert('login failed, wrong password !');window.location.replace('form_login_210060.php');</script>";
        }
    }else {
            echo "<script>alert('login failed, user not found !');window.location.replace('form_login_210060.php');</script>";
    }
}
?>