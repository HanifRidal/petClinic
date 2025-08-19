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
        ?>
        
        <main id="main">
            <div class="container_login">
                <div>
                    <div class="title">Form Add User "Staff"</div>
                    <form method="post" action="create_user_210060.php">
                        <table>
                            <tbody>
                                <tr>
                                    <td>Name</td>
                                    <td><input type="text" name="username_210060" required=""></td>
                                </tr>
                                <tr>
                                    <td>Type</td>
                                    <td>
                                        <select name="usertype_210060" required="">
                                            <option value="">Choose</option>
                                            <option value="Staff">Staff</option>
                                        </select>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Fullname</td>
                                    <td><input type="text" name="fullname_210060" required=""></td>
                                </tr>
                                <tr>
                                    <td></td>
                                    <td>
                                        <input type="submit" name="save" value="SAVE">
                                        <button><a href="form_login_210060.php">CANCEL</a></button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </form>

                </div>
            </div>
        </main>
        <?php
        include "footer.php";
        ?>
    </div>
</body>
</html>