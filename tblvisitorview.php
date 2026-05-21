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
$tblvisitor_view = new tblvisitor_view();

// Run the page
$tblvisitor_view->run();

// Setup login status
SetupLoginStatus();
SetClientVar("login", LoginStatus());

// Global Page Rendering event (in userfn*.php)
Page_Rendering();

// Page Rendering event
$tblvisitor_view->Page_Render();
?>
<?php include_once "header.php"; ?>
<?php if (!$tblvisitor_view->isExport()) { ?>
<script>
var ftblvisitorview, currentPageID;
loadjs.ready("head", function() {

	// Form object
	currentPageID = ew.PAGE_ID = "view";
	ftblvisitorview = currentForm = new ew.Form("ftblvisitorview", "view");
	loadjs.done("ftblvisitorview");
});
</script>
<script>
loadjs.ready("head", function() {

	// Client script
	// Write your client script here, no need to add script tags.

});
</script>
<?php } ?>
<?php if (!$tblvisitor_view->isExport()) { ?>
<div class="btn-toolbar ew-toolbar">
<?php $tblvisitor_view->ExportOptions->render("body") ?>
<?php $tblvisitor_view->OtherOptions->render("body") ?>
<div class="clearfix"></div>
</div>
<?php } ?>
<?php $tblvisitor_view->showPageHeader(); ?>
<?php
$tblvisitor_view->showMessage();
?>
<form name="ftblvisitorview" id="ftblvisitorview" class="form-inline ew-form ew-view-form" action="<?php echo CurrentPageName() ?>" method="post">
<?php if ($Page->CheckToken) { ?>
<input type="hidden" name="<?php echo Config("TOKEN_NAME") ?>" value="<?php echo $Page->Token ?>">
<?php } ?>
<input type="hidden" name="t" value="tblvisitor">
<input type="hidden" name="modal" value="<?php echo (int)$tblvisitor_view->IsModal ?>">
<table class="table table-striped table-sm ew-view-table">
<?php if ($tblvisitor_view->id_visitor->Visible) { // id_visitor ?>
	<tr id="r_id_visitor">
		<td class="<?php echo $tblvisitor_view->TableLeftColumnClass ?>"><span id="elh_tblvisitor_id_visitor"><?php echo $tblvisitor_view->id_visitor->caption() ?></span></td>
		<td data-name="id_visitor" <?php echo $tblvisitor_view->id_visitor->cellAttributes() ?>>
<span id="el_tblvisitor_id_visitor">
<span<?php echo $tblvisitor_view->id_visitor->viewAttributes() ?>><?php echo $tblvisitor_view->id_visitor->getViewValue() ?></span>
</span>
</td>
	</tr>
<?php } ?>
<?php if ($tblvisitor_view->visitor->Visible) { // visitor ?>
	<tr id="r_visitor">
		<td class="<?php echo $tblvisitor_view->TableLeftColumnClass ?>"><span id="elh_tblvisitor_visitor"><?php echo $tblvisitor_view->visitor->caption() ?></span></td>
		<td data-name="visitor" <?php echo $tblvisitor_view->visitor->cellAttributes() ?>>
<span id="el_tblvisitor_visitor">
<span<?php echo $tblvisitor_view->visitor->viewAttributes() ?>><?php echo $tblvisitor_view->visitor->getViewValue() ?></span>
</span>
</td>
	</tr>
<?php } ?>
</table>
</form>
<?php
$tblvisitor_view->showPageFooter();
if (Config("DEBUG"))
	echo GetDebugMessage();
?>
<?php if (!$tblvisitor_view->isExport()) { ?>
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
$tblvisitor_view->terminate();
?>