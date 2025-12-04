<?php 
ini_set('session.cache_limiter','public');
session_cache_limiter(false);
session_start();
include("config.php");
///code
								
?>
<?php 
if(isset($_POST['send-pay'])){
    $user = $_POST['user_id'];
    $amount = $_POST['amount'];
    $property_id = $_POST['pid'];
    $date = '2000-11-10';
}
$insert_pay = "INSERT INTO `payment`(`pay_id`, `user_id`, `propertyID`, `amount`, `date`)
 VALUES (1,'$user','$property_id','$amount','$date')";
 $send = $con->query($insert_pay);
 if($send){?>
    <script>
    alert('payment successfully!');
    window.location.href='feature.php';
    </script>
<?php
 }else{
    ?>
        <script>
        alert('payment Error!');
        window.location.href='feature.php';
        </script>
    <?php

 }
?>