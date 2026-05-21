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
$tblinstansi_delete = new tblinstansi_delete();

// Run the page
$tblinstansi_delete->run();

// Setup login status
SetupLoginStatus();
SetClientVar("login", LoginStatus());

// Global Page Rendering event (in userfn*.php)
Page_Rendering();

// Page Rendering event
$tblinstansi_delete->Page_Render();
?>
<?php include_once "header.php"; ?>
<script>
var ftblinstansidelete, currentPageID;
loadjs.ready("head", function() {

	// Form object
	currentPageID = ew.PAGE_ID = "delete";
	ftblinstansidelete = currentForm = new ew.Form("ftblinstansidelete", "delete");
	loadjs.done("ftblinstansidelete");
});
</script>
<script>
loadjs.ready("head", function() {

	// Client script
	// Write your client script here, no need to add script tags.

});
</script>
<?php $tblinstansi_delete->showPageHeader(); ?>
<?php
$tblinstansi_delete->showMessage();
?>
<form name="ftblinstansidelete" id="ftblinstansidelete" class="form-inline ew-form ew-delete-form" action="<?php echo CurrentPageName() ?>" method="post">
<?php if ($Page->CheckToken) { ?>
<input type="hidden" name="<?php echo Config("TOKEN_NAME") ?>" value="<?php echo $Page->Token ?>">
<?php } ?>
<input type="hidden" name="t" value="tblinstansi">
<input type="hidden" name="action" id="action" value="delete">
<?php foreach ($tblinstansi_delete->RecKeys as $key) { ?>
<?php $keyvalue = is_array($key) ? implode(Config("COMPOSITE_KEY_SEPARATOR"), $key) : $key; ?>
<input type="hidden" name="key_m[]" value="<?php echo HtmlEncode($keyvalue) ?>">
<?php } ?>
<div class="card ew-card ew-grid">
<div class="<?php echo ResponsiveTableClass() ?>card-body ew-grid-middle-panel">
<table class="table ew-table">
	<thead>
	<tr class="ew-table-header">
<?php if ($tblinstansi_delete->id_instansi->Visible) { // id_instansi ?>
		<th class="<?php echo $tblinstansi_delete->id_instansi->headerCellClass() ?>"><span id="elh_tblinstansi_id_instansi" class="tblinstansi_id_instansi"><?php echo $tblinstansi_delete->id_instansi->caption() ?></span></th>
<?php } ?>
<?php if ($tblinstansi_delete->instansi->Visible) { // instansi ?>
		<th class="<?php echo $tblinstansi_delete->instansi->headerCellClass() ?>"><span id="elh_tblinstansi_instansi" class="tblinstansi_instansi"><?php echo $tblinstansi_delete->instansi->caption() ?></span></th>
<?php } ?>
	</tr>
	</thead>
	<tbody>
<?php
$tblinstansi_delete->RecordCount = 0;
$i = 0;
while (!$tblinstansi_delete->Recordset->EOF) {
	$tblinstansi_delete->RecordCount++;
	$tblinstansi_delete->RowCount++;

	// Set row properties
	$tblinstansi->resetAttributes();
	$tblinstansi->RowType = ROWTYPE_VIEW; // View

	// Get the field contents
	$tblinstansi_delete->loadRowValues($tblinstansi_delete->Recordset);

	// Render row
	$tblinstansi_delete->renderRow();
?>
	<tr <?php echo $tblinstansi->rowAttributes() ?>>
<?php if ($tblinstansi_delete->id_instansi->Visible) { // id_instansi ?>
		<td <?php echo $tblinstansi_delete->id_instansi->cellAttributes() ?>>
<span id="el<?php echo $tblinstansi_delete->RowCount ?>_tblinstansi_id_instansi" class="tblinstansi_id_instansi">
<span<?php echo $tblinstansi_delete->id_instansi->viewAttributes() ?>><?php echo $tblinstansi_delete->id_instansi->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($tblinstansi_delete->instansi->Visible) { // instansi ?>
		<td <?php echo $tblinstansi_delete->instansi->cellAttributes() ?>>
<span id="el<?php echo $tblinstansi_delete->RowCount ?>_tblinstansi_instansi" class="tblinstansi_instansi">
<span<?php echo $tblinstansi_delete->instansi->viewAttributes() ?>><?php echo $tblinstansi_delete->instansi->getViewValue() ?></span>
</span>
</td>
<?php } ?>
	</tr>
<?php
	$tblinstansi_delete->Recordset->moveNext();
}
$tblinstansi_delete->Recordset->close();
?>
</tbody>
</table>
</div>
</div>
<div>
<button class="btn btn-primary ew-btn" name="btn-action" id="btn-action" type="submit"><?php echo $Language->phrase("DeleteBtn") ?></button>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="button" data-href="<?php echo $tblinstansi_delete->getReturnUrl() ?>"><?php echo $Language->phrase("CancelBtn") ?></button>
</div>
</form>
<?php
$tblinstansi_delete->showPageFooter();
if (Config("DEBUG"))
	echo GetDebugMessage();
?>
<script>
loadjs.ready("load", function() {

	// Startup script
	// Write your table-specific startup script here
	// console.log("page loaded");

});
</script>
<?php include_once "footer.php"; ?>
<?php
$tblinstansi_delete->terminate();
?>