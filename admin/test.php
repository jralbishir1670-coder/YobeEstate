<?php
include("config.php");
$pid = $_GET['id'];

$query=$con->query("select * from user");

$sql = "SELECT * FROM property WHERE pid = {$pid}";
$result = mysqli_query($con, $sql);
if ($result == true) {
    if (isset($_POST['soldme'])) {
        $sold = $_POST['sold'];
         
        $solds = "UPDATE property SET sold = '{$sold}' WHERE pid = {$pid}";
        $soldEx = mysqli_query($con, $solds);
        if ($soldEx) {
            $msg = "<p class='alert alert-success'>Sold Sucessfully</p>";
            header("Location:propertyview.php?msg=$msg");
        }
    } else {
        $msg = "<p class='alert alert-warning'>Error Selection</p>";
       // header("Location:propertyview.php?msg=$msg");
    }
}
mysqli_close($con);
?>
<!DOCTYPE html>
<html lang="en">

<head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
        <title>Admin | YobeEstate</title>
		
		<!-- Favicon -->
        <link rel="shortcut icon" type="image/x-icon" href="assets/img/favicon.png">
		
		<!-- Bootstrap CSS -->
        <link rel="stylesheet" href="assets/css/bootstrap.min.css">
		
		<!-- Fontawesome CSS -->
        <link rel="stylesheet" href="assets/css/font-awesome.min.css">
		
		<!-- Feathericon CSS -->
        <link rel="stylesheet" href="assets/css/feathericon.min.css">
		
		<!-- Datatables CSS -->
		<link rel="stylesheet" href="assets/plugins/datatables/dataTables.bootstrap4.min.css">
		<link rel="stylesheet" href="assets/plugins/datatables/responsive.bootstrap4.min.css">
		<link rel="stylesheet" href="assets/plugins/datatables/select.bootstrap4.min.css">
		<link rel="stylesheet" href="assets/plugins/datatables/buttons.bootstrap4.min.css">
		
		<!-- Main CSS -->
        <link rel="stylesheet" href="assets/css/style.css">
		
		<!--[if lt IE 9]>
			<script src="assets/js/html5shiv.min.js"></script>
			<script src="assets/js/respond.min.js"></script>
		<![endif]-->
    </head>
    <body>
	
		<!-- Main Wrapper -->

		
			<!-- Header -->
			<?php include("header.php");?>	
			<!-- /Sidebar -->
			
			<!-- Page Wrapper -->
            <div class="page-wrapper">
                <div class="content container-fluid">

					<!-- Page Header -->
					<div class="page-header">
						<div class="row">
							<div class="col">
								<h3 class="page-title">Property</h3>
								<ul class="breadcrumb">
									<li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
									<li class="breadcrumb-item active">Sale Propery</li>
								</ul>
							</div>
						</div>
					</div>
					<!-- /Page Header -->
					
				<!-- state add section --> 
					<div class="row">
						<div class="col-md-12">
							<div class="card">
								<div class="card-header">
									<h1 class="card-title">Sale Propery</h1>
                                    <form method="post" id="insert product" enctype="multipart/form-data"><br><br>
    <div class="card-body">
        <div class="row">
            <div class="col-xl-6">
                <h5 class="card-title">Buyer Activation</h5><br>
                <div class="form-group row">
                    <label class="col-lg-3 col-form-label">Buyer: </label>
                    <div class="col-lg-9">
                       
                   
                        <select name="sold" id="">
                            <?php
                           
                            while($row=mysqli_fetch_array($query))
                             { ?>
                                    <option value="<?php echo $row['uid'] ?>"><?php echo $row['uname'] ?></option>
                            <?php
                                }
                            

                            ?>
                        </select>
                    </div>
                </div>
            </div>
        </div>
        <div class="text-left">
            <input type="submit" class="btn btn-primary" value="Submit" name="soldme" style="margin-left:200px;">
        </div>
    </div>
</form>
								 
							</div>
						</div>
					</div>
				<!----End state add section  --->
				
				<!----view state  --->
				 		
			</div>
			<!-- /Main Wrapper -->
			<!---
			
			<label class="col-lg-3 col-form-label">State Name</label>
													<div class="col-lg-9">	
														<select class="form-control">
															<option>Select</option>
															<option>Option 1</option>
															<option>Option 2</option>
															<option>Option 3</option>
															<option>Option 4</option>
															<option>Option 5</option>
														</select>
													</div>
			
			---->

		<!-- jQuery -->
        <script src="assets/js/jquery-3.2.1.min.js"></script>
		
		<!-- Bootstrap Core JS -->
        <script src="assets/js/popper.min.js"></script>
        <script src="assets/js/bootstrap.min.js"></script>
		
		<!-- Slimscroll JS -->
        <script src="assets/plugins/slimscroll/jquery.slimscroll.min.js"></script>
		
		<!-- Datatables JS -->
		<!-- Datatables JS -->
		<script src="assets/plugins/datatables/jquery.dataTables.min.js"></script>
		<script src="assets/plugins/datatables/dataTables.bootstrap4.min.js"></script>
		<script src="assets/plugins/datatables/dataTables.responsive.min.js"></script>
		<script src="assets/plugins/datatables/responsive.bootstrap4.min.js"></script>
		
		<script src="assets/plugins/datatables/dataTables.select.min.js"></script>
		
		<script src="assets/plugins/datatables/dataTables.buttons.min.js"></script>
		<script src="assets/plugins/datatables/buttons.bootstrap4.min.js"></script>
		<script src="assets/plugins/datatables/buttons.html5.min.js"></script>
		<script src="assets/plugins/datatables/buttons.flash.min.js"></script>
		<script src="assets/plugins/datatables/buttons.print.min.js"></script>
		
		<!-- Custom JS -->
		<script  src="assets/js/script.js"></script>
		
    </body>
</html>
