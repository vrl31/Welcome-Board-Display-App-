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
$tblvisitor_delete = new tblvisitor_delete();

// Run the page
$tblvisitor_delete->run();

// Setup login status
SetupLoginStatus();
SetClientVar("login", LoginStatus());

// Global Page Rendering event (in userfn*.php)
Page_Rendering();

// Page Rendering event
$tblvisitor_delete->Page_Render();
?>
<?php include_once "header.php"; ?>
<script>
var ftblvisitordelete, currentPageID;
loadjs.ready("head", function() {

	// Form object
	currentPageID = ew.PAGE_ID = "delete";
	ftblvisitordelete = currentForm = new ew.Form("ftblvisitordelete", "delete");
	loadjs.done("ftblvisitordelete");
});
</script>
<script>
loadjs.ready("head", function() {

	// Client script
	// Write your client script here, no need to add script tags.

});
</script>
<?php $tblvisitor_delete->showPageHeader(); ?>
<?php
$tblvisitor_delete->showMessage();
?>
<form name="ftblvisitordelete" id="ftblvisitordelete" class="form-inline ew-form ew-delete-form" action="<?php echo CurrentPageName() ?>" method="post">
<?php if ($Page->CheckToken) { ?>
<input type="hidden" name="<?php echo Config("TOKEN_NAME") ?>" value="<?php echo $Page->Token ?>">
<?php } ?>
<input type="hidden" name="t" value="tblvisitor">
<input type="hidden" name="action" id="action" value="delete">
<?php foreach ($tblvisitor_delete->RecKeys as $key) { ?>
<?php $keyvalue = is_array($key) ? implode(Config("COMPOSITE_KEY_SEPARATOR"), $key) : $key; ?>
<input type="hidden" name="key_m[]" value="<?php echo HtmlEncode($keyvalue) ?>">
<?php } ?>
<div class="card ew-card ew-grid">
<div class="<?php echo ResponsiveTableClass() ?>card-body ew-grid-middle-panel">
<table class="table ew-table">
	<thead>
	<tr class="ew-table-header">
<?php if ($tblvisitor_delete->id_visitor->Visible) { // id_visitor ?>
		<th class="<?php echo $tblvisitor_delete->id_visitor->headerCellClass() ?>"><span id="elh_tblvisitor_id_visitor" class="tblvisitor_id_visitor"><?php echo $tblvisitor_delete->id_visitor->caption() ?></span></th>
<?php } ?>
<?php if ($tblvisitor_delete->visitor->Visible) { // visitor ?>
		<th class="<?php echo $tblvisitor_delete->visitor->headerCellClass() ?>"><span id="elh_tblvisitor_visitor" class="tblvisitor_visitor"><?php echo $tblvisitor_delete->visitor->caption() ?></span></th>
<?php } ?>
	</tr>
	</thead>
	<tbody>
<?php
$tblvisitor_delete->RecordCount = 0;
$i = 0;
while (!$tblvisitor_delete->Recordset->EOF) {
	$tblvisitor_delete->RecordCount++;
	$tblvisitor_delete->RowCount++;

	// Set row properties
	$tblvisitor->resetAttributes();
	$tblvisitor->RowType = ROWTYPE_VIEW; // View

	// Get the field contents
	$tblvisitor_delete->loadRowValues($tblvisitor_delete->Recordset);

	// Render row
	$tblvisitor_delete->renderRow();
?>
	<tr <?php echo $tblvisitor->rowAttributes() ?>>
<?php if ($tblvisitor_delete->id_visitor->Visible) { // id_visitor ?>
		<td <?php echo $tblvisitor_delete->id_visitor->cellAttributes() ?>>
<span id="el<?php echo $tblvisitor_delete->RowCount ?>_tblvisitor_id_visitor" class="tblvisitor_id_visitor">
<span<?php echo $tblvisitor_delete->id_visitor->viewAttributes() ?>><?php echo $tblvisitor_delete->id_visitor->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($tblvisitor_delete->visitor->Visible) { // visitor ?>
		<td <?php echo $tblvisitor_delete->visitor->cellAttributes() ?>>
<span id="el<?php echo $tblvisitor_delete->RowCount ?>_tblvisitor_visitor" class="tblvisitor_visitor">
<span<?php echo $tblvisitor_delete->visitor->viewAttributes() ?>><?php echo $tblvisitor_delete->visitor->getViewValue() ?></span>
</span>
</td>
<?php } ?>
	</tr>
<?php
	$tblvisitor_delete->Recordset->moveNext();
}
$tblvisitor_delete->Recordset->close();
?>
</tbody>
</table>
</div>
</div>
<div>
<button class="btn btn-primary ew-btn" name="btn-action" id="btn-action" type="submit"><?php echo $Language->phrase("DeleteBtn") ?></button>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="button" data-href="<?php echo $tblvisitor_delete->getReturnUrl() ?>"><?php echo $Language->phrase("CancelBtn") ?></button>
</div>
</form>
<?php
$tblvisitor_delete->showPageFooter();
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
$tblvisitor_delete->terminate();
?>