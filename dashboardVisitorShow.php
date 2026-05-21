<?php
namespace PHPMaker2020\welcomeboard;

// Autoload
include_once "autoload.php";

// Session
if (session_status() !== PHP_SESSION_ACTIVE)
	\Delight\Cookie\Session::start(Config("COOKIE_SAMESITE")); // Init session data

// Output buffering
ob_start();
?>
<?php

// Write header
WriteHeader(FALSE);

// Create page object
$dashboardVisitorShow = new dashboardVisitorShow();

// Run the page
$dashboardVisitorShow->run();

// Setup login status
SetupLoginStatus();
SetClientVar("login", LoginStatus());

// Global Page Rendering event (in userfn*.php)
Page_Rendering();
?>
<?php include_once "header.php"; ?>
<!DOCTYPE html>
<html lang="en">

<body>
<style>
	 body {
		background-image: url('images/foto pabrik kjy OC.jpg');
		background-size: cover;
		background-position: center;
		background-repeat: no-repeat; 
		background-attachment: fixed;
		color: white;
		margin: 0;
		padding: 0;
		font-family: Arial, sans-serif;
		height: 100vh; 
	}

	.container-scroller {
		display: flex;
		justify-content: center;
		align-items: center;
		min-height: 100vh; 
		width: 100%;
		margin-bottom: 0;
	}

	.content-wrapper {

		padding: 70px;
		border-radius: 20px;
		text-align: center;
		width: 85%; 
		
	}

	.card {
		background: transparent;
		box-shadow: 0 4px 20px rgba(0, 0, 0, 0.6); 
		width: 87%; 
		font-size: 4 em;
		font-weight: bold;
		 
	}
	.card-body {
	
	background-color: rgba(255, 255, 255, 0.9)
	}

	.card-wrapper {
		display: flex; 
		flex-direction: column; 
		align-items: center; 
		margin-bottom: 5px; 
	}

	.underline {
		text-decoration: underline;
		
	}


	
	 .margin-bottom-20 {
		margin-bottom: 60px;
	}

	
</style>

  <div class="container-scroller">
	<div class="card bg-card-image">

	  <!-- partial -->
	  <div class="container-fluid page-body-wrapper">
	  
		<!-- partial -->
		<div class="main-panel">
		 
		  <div class="row text-center">

		<!-- Wellcome -->
			<div class="col-md-12 stretch-card grid-margin" style="margin-bottom: 250px;">
			  <div class="card white card-img-holder text-blue" style="width: 100%;">
				<div class="card-body bg-transparet " style="background-color: rgba(255, 255, 255, 0.7);"> 
				  <h4 class="font-weight-bold mb-2" style="font-size: 4em;">Wellcome To</h4>
			   <h5 class="font-weight-bold mb-2" style="font-size: 4em;">PT Amerta Indah Otsuka</h5>
				</div>
			  </div>
			</div>
		   

			<!-- Visitor -->
			<div class="col-md-12 stretch-card grid-margin">
			  <div class="card white card-img-holder text-blue" style="font-size: 4em; width: 100%;">
				<div class="card-body" style="background-color: rgba(255, 255, 255, 0.8);">
				 <?php
				  $query_instantion = ExecuteRows("SELECT instansi FROM tblinstansi ");
				  if ($query_instantion) {
					foreach ($query_instantion as $row) {
					  echo "<p class='underline margin-bottom-20'>"  . htmlspecialchars($row['instansi']) . "</p>"; 
					}
				  } else {
					echo "Query error.";
				  }
				  ?>
				  
				  <?php
				  $query_visitors = ExecuteRows("SELECT visitor FROM tblvisitor ");
				  if ($query_visitors) {
					foreach ($query_visitors as $row) {
					  echo "<p>" . htmlspecialchars($row['visitor']) . "</p>";
					}
				  } else {
					echo "Query error.";
				  }
				  ?>
				</div>
			  </div>
			</div>
		  </div>
		</div>
	  
		<!-- partial:partials/_footer.html -->
		<?php @include("includes/footer.php");?>
		<!-- partial -->
	  </div>
	  <!-- main-panel ends -->
	</div>
	<!-- page-body-wrapper ends -->
  </div>
  <!-- container-scroller -->
  <?php @include("includes/foot.php");?>
</body>
</html>

<?= GetDebugMessage() ?>

<?php if (Config("DEBUG")) echo GetDebugMessage(); ?>
<?php include_once "footer.php"; ?>
<?php
$dashboardVisitorShow->terminate();
?>