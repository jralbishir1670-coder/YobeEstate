<?php 
ini_set('session.cache_limiter','public');
session_cache_limiter(false);
session_start();
include("config.php");
///code
								
?><!-- FOR MORE PROJECTS visit: codeastro.com -->
<!DOCTYPE html>
<html lang="en">
<head>
<!-- Required meta tags -->
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

<!-- Meta Tags -->
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="description" content="Real Estate PHP">
<meta name="keywords" content="">
<meta name="author" content="Unicoder">
<link rel="shortcut icon" href="images/favicon.ico">

<!--	Fonts
	========================================================-->
<link href="https://fonts.googleapis.com/css?family=Muli:400,400i,500,600,700&amp;display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css?family=Comfortaa:400,700" rel="stylesheet">
<!-- FOR MORE PROJECTS visit: codeastro.com -->
<!--	Css Link
	========================================================-->
<link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
<link rel="stylesheet" type="text/css" href="css/bootstrap-slider.css">
<link rel="stylesheet" type="text/css" href="css/jquery-ui.css">
<link rel="stylesheet" type="text/css" href="css/layerslider.css">
<link rel="stylesheet" type="text/css" href="css/color.css" id="color-change">
<link rel="stylesheet" type="text/css" href="css/owl.carousel.min.css">
<link rel="stylesheet" type="text/css" href="css/font-awesome.min.css">
<link rel="stylesheet" type="text/css" href="fonts/flaticon/flaticon.css">
<link rel="stylesheet" type="text/css" href="css/style.css">

<!--	Title
	=========================================================-->
<title>Real Estate PHP</title>
</head>
<body>

<!--	Page Loader
=============================================================
<div class="page-loader position-fixed z-index-9999 w-100 bg-white vh-100">
	<div class="d-flex justify-content-center y-middle position-relative">
	  <div class="spinner-border" role="status">
		<span class="sr-only">Loading...</span>
	  </div>
	</div>
</div>
--> 


<div id="page-wrapper">
    <div class="row"> 
        <!--	Header start  -->
		<?php include("include/header.php");?>
        <!--	Header end  -->
        
        <!--	Banner   --->
        <!-- <div class="banner-full-row page-banner" style="background-image:url('images/breadcromb.jpg');">
            <div class="container">
                <div class="row">
                    <div class="col-md-6">
                        <h2 class="page-name float-left text-white text-uppercase mt-1 mb-0"><b>Property</b></h2>
                    </div>
                    <div class="col-md-6">
                        <nav aria-label="breadcrumb" class="float-left float-md-right">
                            <ol class="breadcrumb bg-transparent m-0 p-0">
                                <li class="breadcrumb-item text-white"><a href="#">Home</a></li>
                                <li class="breadcrumb-item active">Property</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div> -->
        
<style>
     
     .pay-container{
         background: #c1c1c1;
         width: 70%;
         margin-left: auto;
         margin-right: auto;
         border-radius: 5px;
         height: auto;
         text-align: center;
         justify-content: center;
         align-items: center;
         margin-bottom: 30px;
         margin-top: 10px;
         overflow: hidden;
         border: 1px solid #c1c1c1;
         z-index: 1;
     }
     .pay-container h2{
         font-size: 20px;
         font-weight: lighter;
         line-height: 2.5;
     }
     .pay-details{
         background: #fff;
         font-size: 14px;
         width: 100%;
         text-align: left;
         line-height: 1.5;
     }
     .pay-details .cards{
         text-align: center;
         font-size: 25px;
         
          
     } 
     .pay-details label, input, span{
         margin-left: 15px;
     }
      
     label{
         font-weight: 500;
     }
     input{
         width: 70%;
         border: 1px solid skyblue;
         padding: 5px 4px;
         border-radius: 5px;
         outline: none;
     }
     input:hover{
         border:1px solid green;
     }
     input::-webkit-inner-spin-button, input::-webkit-outer-spin-button{
         -webkit-appearance: none;
     }
      
     ul{
         display: flex;
         list-style: none;
     }
     ul li input{
         width: 70%;
         margin-left: 0px;
         padding: 4px 2px;
     }
      
     .submit{
         background: #c1c1c1;
         width: 65%;
         justify-content: center;
         margin-left: auto;
         margin-right: auto;
         color: white;
         border: none;
         border-radius: 5px;
         font-size: 15px;
         padding: 5px; 
     }
     .submit:hover{
         background: maroon;
     }
     @media screen and (min-width: 650px) {
         .pay-container{
             width: 35%;
         }
     }
 
 </style><br>
 
 <!-- <h2><a href="dashboard.php"><i id="previous" class="fa fa-arrow-left"></i></a> &nbsp; Payment Gateway</h2> -->
   
  
      <?php
           if(isset($_GET['error'])){ ?>
           <p style="color: red;text-align:center;"><?php echo $_GET['error']; ?></p>
     <?php } ?>
            <?php if(isset($_POST['calc'])){
                //echo $amount ?></span><br><br><?php
                        $user =  $_SESSION['uemail'];
						 $id=$_POST['pid'];
						 $value=$_POST['value'];
						// $id=$_POST['pid'];
                        //echo $id;

						 $query=mysqli_query($con,"SELECT * FROM user WHERE uemail = '$user'");
                         if($query ->num_rows >0){
						 while($row = mysqli_fetch_array($query))
						 {
                            $name = $row['uname'];
                            $user_id = $row['uid'];
                         }
            } } ?>
     <div class="pay-container">
         <h2>Pay Invoice</h2>
         <div class="pay-details"><br>
             <div class="cards">
                 <i class="fa fa-cc-mastercard"></i>
                 <i class="fa fa-cc-visa"></i>
                 <i class="fa fa-cc-discover"></i>
                 <i class="fa fa-cc-paypal"></i>
 
             </div><br>
             <label for="amount">Customer Name: </label><b><?php echo $name;?></b><br><br>
 
             <label for="amount">Payment amount: <b>N<?php echo $value ?></b></label>
             <span><?php echo $user_id ?></span><br><br><?php
						// $id=$_REQUEST['pid']; 
						// $query=mysqli_query($con,"SELECT property.*, user.* FROM `property`,`user` WHERE property.uid=user.uid and pid='$id'");
						// while($row=mysqli_fetch_array($query))
						// {}
					  ?>
 
             <form action="pay.inc.php" method="post">
                 <label for="Name On Card">Customer Email</label><br>
                 <input type="email" required  name="card-name" id="cname" value="<?php echo $_SESSION['uemail']; ?>" readonly><br>
                 <span id="invalid_name" style="color: red; font-size:12px"></span>
                 
                 <br>
 
                 <label for="Card Number">Card Number</label><br>
                 <input type="number" required onkeypress="validateCard()" name="card-number" id="ccard"><br>
                 <span id="invalid_card" style="color: red; font-size:12px"></span>
                 
                 <br>  
                 <center>
                 <ul>
                     <li>
                         <label for="Name On Card" style="margin-left: 0px;">Expiry Year</label><br>
                         <input type="number required" onkeypress="validateExp()" required name="card-name" id="expiry" ><br>
                         <span id="invalid_exp" style="color: red; font-size:12px"></span>
  
                     </li>
                     <li>
                         <label for="Name On Card" style="margin-left: 0px;">CVV Number</label><br>
                         <input type="number" onkeypress="validateCVV()" required name="card-name" id="cvv" ><br>
                         <span id="invalid_cvv" style="color: red; font-size:12px"></span>
 
                     </li>
                 </ul><br>
                             <input hidden value='<?php echo $value ?>' name = 'amount' >
                             <input hidden value='<?php echo $user_id ?>' name = 'user_id' >
                             <input hidden value='<?php echo $id ?>' name = 'pid' >
                             <input hidden value='<?php echo $name ?>' name = 'name' > 
                 <input type="submit" id="submit" name="send-pay" class="submit" ><br><br>
                 </center>
 
             </form>
         </div>
     </div>
     
     <script>
         var submit1 = false;
         var submit2 = false;
         var submit3 = false;
         function validateCard(){
           
             var ccard = document.getElementById('ccard').value;
 
             if(ccard.length != 9 ){
                 document.getElementById('invalid_card').innerHTML = 'Card must be 10 digit <br>';
                 document.getElementById('ccard').style ='border: 1px solid red;';
                 document.getElementById('submit').disabled = true;
                 document.getElementById('submit').style = 'background:black; opacity: 0.1';
             }else{
                 sumbit1 = true;
 
                 document.getElementById('invalid_card').innerHTML = '.';
                 document.getElementById('ccard').style ='border: 1px solid skyblue;';
                 document.getElementById('submit').disabled = false;
                 document.getElementById('submit').style = 'background:#c1c1c1;';
             }
         }
         function validateExp(){
             var expiry = document.getElementById('expiry').value;
             
             if(expiry.length != 3 ){
                 document.getElementById('invalid_exp').innerHTML = 'Expiry must be 4 digit <br>';
                 document.getElementById('expiry').style ='border: 1px solid red;';
                 document.getElementById('submit').disabled = true;
                 document.getElementById('submit').style = 'background:black; opacity: 0.1';
             }else{
                 sumbit2 = true;
 
                 document.getElementById('invalid_exp').innerHTML = '.';
                 document.getElementById('expiry').style ='border: 1px solid skyblue;';
                 document.getElementById('submit').disabled = false;
                 document.getElementById('submit').style = 'background:#c1c1c1';
             }
         }
 
         function validateCVV(){
             var expiry = document.getElementById('cvv').value;
             
             if(expiry.length != 2 ){
                 document.getElementById('invalid_cvv').innerHTML = 'CVV must be 3 digit <br>';
                 document.getElementById('cvv').style ='border: 1px solid red;';
                 document.getElementById('submit').disabled = true;
                 document.getElementById('submit').style = 'background:black;opacity: 0.1';
             }else{
                 sumbit3 = true;
                 document.getElementById('invalid_cvv').innerHTML = '.';
                 document.getElementById('cvv').style ='border: 1px solid skyblue;';
                 document.getElementById('submit').disabled = false;
                 document.getElementById('submit').style = 'background:#c1c1c1';
             }
         }
 
     </script>
 
 
         <!--	Banner   --->
        
        <!--	Property Grid
		===============================================================-->
        <div class="full-row">
            <div class="container">
                <div class="row">
				
					 
                    <!-- <div class="col-lg-4">
                        <div class="sidebar-widget">
                            <h4 class="double-down-line-left text-secondary position-relative pb-4 my-4">Instalment Calculator</h4>
						<form class="d-inline-block w-100" action="calc.php" method="post">
                            <label class="sr-only">Property Amount</label>
                            <div class="input-group mb-2 mr-sm-2">
                                <div class="input-group-prepend">
                                    <div class="input-group-text">$</div>
                                </div>
                                <input type="text" class="form-control" name="amount" placeholder="Property Price">
                            </div>
                            <label class="sr-only">Month</label>
                            <div class="input-group mb-2 mr-sm-2">
                                <div class="input-group-prepend">
                                    <div class="input-group-text"><i class="far fa-calendar-alt"></i></div>
                                </div>
                                <input type="text" class="form-control" name="month" placeholder="Duration Year">
                            </div>
                            <label class="sr-only">Interest Rate</label>
                            <div class="input-group mb-2 mr-sm-2">
                                <div class="input-group-prepend">
                                    <div class="input-group-text">%</div>
                                </div>
                                <input type="text" class="form-control" name="interest" placeholder="Interest Rate">
                            </div>
                            <button type="submit" value="submit" name="calc" class="btn btn-danger mt-4">Calculate Instalment</button>
                        </form>
                        </div>
                        
                        <div class="sidebar-widget mt-5">
                            <h4 class="double-down-line-left text-secondary position-relative pb-4 mb-4">Recently Added Property</h4>
                            <ul class="property_list_widget">
							
								<?php 
								$query=mysqli_query($con,"SELECT * FROM `property` ORDER BY date DESC LIMIT 6");
										while($row=mysqli_fetch_array($query))
										{
								?>
                                <li> <img src="admin/property/<?php echo $row['18'];?>" alt="pimage">
                                    <h6 class="text-secondary hover-text-success text-capitalize"><a href="propertydetail.php?pid=<?php echo $row['0'];?>"><?php echo $row['1'];?></a></h6>
                                    <span class="font-14"><i class="fas fa-map-marker-alt icon-success icon-small"></i> <?php echo $row['14'];?></span>
                                    
                                </li>
                                <?php } ?>

                            </ul>
                        </div>
                    </div>
                     -->
                </div>
            </div>
        </div>

        
        <!--	Footer   start-->
		<?php include("include/footer.php");?>
		<!--	Footer   start-->
        
        <!-- Scroll to top --> 
        <a href="#" class="bg-secondary text-white hover-text-secondary" id="scroll"><i class="fas fa-angle-up"></i></a> 
        <!-- End Scroll To top --> 
    </div>
</div>
<!-- Wrapper End --> 

<!--	Js Link
============================================================--> 
<script src="js/jquery.min.js"></script> 
<!--jQuery Layer Slider --> 
<script src="js/greensock.js"></script> 
<script src="js/layerslider.transitions.js"></script> 
<script src="js/layerslider.kreaturamedia.jquery.js"></script> 
<!--jQuery Layer Slider --> 
<script src="js/popper.min.js"></script> 
<script src="js/bootstrap.min.js"></script> 
<script src="js/owl.carousel.min.js"></script> 
<script src="js/tmpl.js"></script> 
<script src="js/jquery.dependClass-0.1.js"></script> 
<script src="js/draggable-0.1.js"></script> 
<script src="js/jquery.slider.js"></script> 
<script src="js/wow.js"></script> 

<script src="js/custom.js"></script>
</body>

</html>