<?php
    session_start();
    if(!isset($_SESSION['login'])){
        echo "<script>alert('Please Login first!'); window.location.replace('form_login_210060.php');</script>";
    }
    if($_SESSION['usertype'] != 'Manager') {
	    echo "<script>alert('Access forbidden !');window.location.replace('index.php');</script>";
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
                <?php 
                    $months = array('January','February','March','April','May','June','July','August','September','October','November','December');
                    $year = date('Y');
                ?>
                <form>
                    <select name="month" required>
                        <option value="">Month</option>
                        <?php for($m = 1; $m <= 12; $m++){ ?>
                            <?php if(!isset($_GET['month'])) { ?>
                                <option value="<?= $m ?>"><?= $months[$m-1] ?></option>
                            <?php } else { ?>
                                <option value="<?= $m ?>" <?= ($m==$_GET['month'])?'selected':'' ?>><?= $months[$m-1] ?></option>
                        <?php }} ?>
                    </select>
                    <select name="year" required>
                        <option value="">Year</option>
                        <?php for($y = 0; $y <= 2; $y++){ 
                            if(!isset($_GET['year'])) { ?>
                                <option value="<?= $year-$y ?>" ><?= $year-$y ?></option>
                            <?php } else { ?>
                                <option value="<?= $year-$y ?>" <?= ($year-$y==$_GET['year'])?'selected':'' ?>><?= $year-$y ?></option>
                        <?php }} ?>
                    </select>
                    <button class="action-btn" type="submit" >View Report</button>
                </form>

                <?php
                    if(isset($_GET['year'])){
                        include 'connection_210060.php';
                        // $query = "SELECT * FROM medical_210060";
                        $query = "SELECT m.mr_date_210060, d.doc_name_210060, p.pet_name_210060, p.pet_owner_210060, m.cost_210060 FROM
                            medical_210060 AS m, pet_210060 AS p, doc_210060 AS d WHERE m.doctor_id_210060=d.doc_id_210060 AND 
                            m.pet_id_210060=p.pet_id_210060 AND MONTH(m.mr_date_210060)='$_GET[month]' AND YEAR(m.mr_date_210060)='$_GET[year]'";
                        $report = mysqli_query($db_connection,$query);
                ?>

                <h4>Report Periode <?=$months[$_GET['month']-1]?> - <?=$_GET['year']?></h4>
                <table border="1" cellspacing="0" cellpadding="5">
                    <tr>
                        <th>No</th>
                        <th>Date</th>
                        <th>Doctor</th>
                        <th>Pet</th>
                        <th>Owner</th>
                        <th>Pay ($)</th>
                    </tr>
                    <?php 
                        if(mysqli_num_rows($report) > 0) {
                            $i=1; $total=0;
                            foreach($report as $data) :
                            $total = $total+$data['cost_210060'];
                    ?>
                    <tr>
                        <td><?=$i++?></td>
                        <td><?=date('l jS \of F Y (h:i:s A)',strtotime($data['mr_date_210060']))?></td>
                        <td><?=$data['doc_name_210060']?></td>
                        <td><?=$data['pet_name_210060']?></td>
                        <td><?=$data['pet_owner_210060']?></td>
                        <td align="right"><?=$data['cost_210060']?></td>
                    </tr>
                    <?php endforeach; ?>
                        <tr class="total"><th  colspan="7" align="right"> <p>Total : $ <?=$total?></p></th></tr>
                    <?php } else { ?>
                        <tr><th class="norecord" colspan="7" align="center"> No Record! </th></tr>
                    <?php } ?>
                </table>
                <?php } ?> 
            </div>
        </main>
        <?php
        include "footer.php";
        ?>
    </div>
    

</body>
</html>