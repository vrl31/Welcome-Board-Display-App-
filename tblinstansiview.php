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
$tblinstansi_view = new tblinstansi_view();

// Run the page
$tblinstansi_view->run();

// Setup login status
SetupLoginStatus();
SetClientVar("login", LoginStatus());

// Global Page Rendering event (in userfn*.php)
Page_Rendering();

// Page Rendering event
$tblinstansi_view->Page_Render();
?>
<?php include_once "header.php"; ?>
<?php if (!$tblinstansi_view->isExport()) { ?>
<script>
var ftblinstansiview, currentPageID;
loadjs.ready("head", function() {

	// Form object
	currentPageID = ew.PAGE_ID = "view";
	ftblinstansiview = currentForm = new ew.Form("ftblinstansiview", "view");
	loadjs.done("ftblinstansiview");
});
</script>
<script>
loadjs.ready("head", function() {

	// Client script
	// Write your client script here, no need to add script tags.

});
</script>
<?php } ?>
<?php if (!$tblinstansi_view->isExport()) { ?>
<div class="btn-toolbar ew-toolbar">
<?php $tblinstansi_view->ExportOptions->render("body") ?>
<?php $tblinstansi_view->OtherOptions->render("body") ?>
<div class="clearfix"></div>
</div>
<?php } ?>
<?php $tblinstansi_view->showPageHeader(); ?>
<?php
$tblinstansi_view->showMessage();
?>
<form name="ftblinstansiview" id="ftblinstansiview" class="form-inline ew-form ew-view-form" action="<?php echo CurrentPageName() ?>" method="post">
<?php if ($Page->CheckToken) { ?>
<input type="hidden" name="<?php echo Config("TOKEN_NAME") ?>" value="<?php echo $Page->Token ?>">
<?php } ?>
<input type="hidden" name="t" value="tblinstansi">
<input type="hidden" name="modal" value="<?php echo (int)$tblinstansi_view->IsModal ?>">
<table class="table table-striped table-sm ew-view-table">
<?php if ($tblinstansi_view->id_instansi->Visible) { // id_instansi ?>
	<tr id="r_id_instansi">
		<td class="<?php echo $tblinstansi_view->TableLeftColumnClass ?>"><span id="elh_tblinstansi_id_instansi"><?php echo $tblinstansi_view->id_instansi->caption() ?></span></td>
		<td data-name="id_instansi" <?php echo $tblinstansi_view->id_instansi->cellAttributes() ?>>
<span id="el_tblinstansi_id_instansi">
<span<?php echo $tblinstansi_view->id_instansi->viewAttributes() ?>><?php echo $tblinstansi_view->id_instansi->getViewValue() ?></span>
</span>
</td>
	</tr>
<?php } ?>
<?php if ($tblinstansi_view->instansi->Visible) { // instansi ?>
	<tr id="r_instansi">
		<td class="<?php echo $tblinstansi_view->TableLeftColumnClass ?>"><span id="elh_tblinstansi_instansi"><?php echo $tblinstansi_view->instansi->caption() ?></span></td>
		<td data-name="instansi" <?php echo $tblinstansi_view->instansi->cellAttributes() ?>>
<span id="el_tblinstansi_instansi">
<span<?php echo $tblinstansi_view->instansi->viewAttributes() ?>><?php echo $tblinstansi_view->instansi->getViewValue() ?></span>
</span>
</td>
	</tr>
<?php } ?>
</table>
</form>
<?php
$tblinstansi_view->showPageFooter();
if (Config("DEBUG"))
	echo GetDebugMessage();
?>
<?php if (!$tblinstansi_view->isExport()) { ?>
<script>
loadjs.ready("load", function() {

	// Startup script
	// Write your table-specific startup script here
	// console.log("page loaded");

});
</script>
<?php } ?>
<?php include_once "footer.php"; ?>
<?php
$tblinstansi_view->terminate();
?>