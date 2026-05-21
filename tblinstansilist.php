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
$tblinstansi_list = new tblinstansi_list();

// Run the page
$tblinstansi_list->run();

// Setup login status
SetupLoginStatus();
SetClientVar("login", LoginStatus());

// Global Page Rendering event (in userfn*.php)
Page_Rendering();

// Page Rendering event
$tblinstansi_list->Page_Render();
?>
<?php include_once "header.php"; ?>
<?php if (!$tblinstansi_list->isExport()) { ?>
<script>
var ftblinstansilist, currentPageID;
loadjs.ready("head", function() {

	// Form object
	currentPageID = ew.PAGE_ID = "list";
	ftblinstansilist = currentForm = new ew.Form("ftblinstansilist", "list");
	ftblinstansilist.formKeyCountName = '<?php echo $tblinstansi_list->FormKeyCountName ?>';
	loadjs.done("ftblinstansilist");
});
var ftblinstansilistsrch;
loadjs.ready("head", function() {

	// Form object for search
	ftblinstansilistsrch = currentSearchForm = new ew.Form("ftblinstansilistsrch");

	// Dynamic selection lists
	// Filters

	ftblinstansilistsrch.filterList = <?php echo $tblinstansi_list->getFilterList() ?>;
	loadjs.done("ftblinstansilistsrch");
});
</script>
<script>
loadjs.ready("head", function() {

	// Client script
	// Write your client script here, no need to add script tags.

});
</script>
<?php } ?>
<?php if (!$tblinstansi_list->isExport()) { ?>
<div class="btn-toolbar ew-toolbar">
<?php if ($tblinstansi_list->TotalRecords > 0 && $tblinstansi_list->ExportOptions->visible()) { ?>
<?php $tblinstansi_list->ExportOptions->render("body") ?>
<?php } ?>
<?php if ($tblinstansi_list->ImportOptions->visible()) { ?>
<?php $tblinstansi_list->ImportOptions->render("body") ?>
<?php } ?>
<?php if ($tblinstansi_list->SearchOptions->visible()) { ?>
<?php $tblinstansi_list->SearchOptions->render("body") ?>
<?php } ?>
<?php if ($tblinstansi_list->FilterOptions->visible()) { ?>
<?php $tblinstansi_list->FilterOptions->render("body") ?>
<?php } ?>
<div class="clearfix"></div>
</div>
<?php } ?>
<?php
$tblinstansi_list->renderOtherOptions();
?>
<?php if ($Security->CanSearch()) { ?>
<?php if (!$tblinstansi_list->isExport() && !$tblinstansi->CurrentAction) { ?>
<form name="ftblinstansilistsrch" id="ftblinstansilistsrch" class="form-inline ew-form ew-ext-search-form" action="<?php echo CurrentPageName() ?>">
<div id="ftblinstansilistsrch-search-panel" class="<?php echo $tblinstansi_list->SearchPanelClass ?>">
<input type="hidden" name="cmd" value="search">
<input type="hidden" name="t" value="tblinstansi">
	<div class="ew-extended-search">
<div id="xsr_<?php echo $tblinstansi_list->SearchRowCount + 1 ?>" class="ew-row d-sm-flex">
	<div class="ew-quick-search input-group">
		<input type="text" name="<?php echo Config("TABLE_BASIC_SEARCH") ?>" id="<?php echo Config("TABLE_BASIC_SEARCH") ?>" class="form-control" value="<?php echo HtmlEncode($tblinstansi_list->BasicSearch->getKeyword()) ?>" placeholder="<?php echo HtmlEncode($Language->phrase("Search")) ?>">
		<input type="hidden" name="<?php echo Config("TABLE_BASIC_SEARCH_TYPE") ?>" id="<?php echo Config("TABLE_BASIC_SEARCH_TYPE") ?>" value="<?php echo HtmlEncode($tblinstansi_list->BasicSearch->getType()) ?>">
		<div class="input-group-append">
			<button class="btn btn-primary" name="btn-submit" id="btn-submit" type="submit"><?php echo $Language->phrase("SearchBtn") ?></button>
			<button type="button" data-toggle="dropdown" class="btn btn-primary dropdown-toggle dropdown-toggle-split" aria-haspopup="true" aria-expanded="false"><span id="searchtype"><?php echo $tblinstansi_list->BasicSearch->getTypeNameShort() ?></span></button>
			<div class="dropdown-menu dropdown-menu-right">
				<a class="dropdown-item<?php if ($tblinstansi_list->BasicSearch->getType() == "") { ?> active<?php } ?>" href="#" onclick="return ew.setSearchType(this);"><?php echo $Language->phrase("QuickSearchAuto") ?></a>
				<a class="dropdown-item<?php if ($tblinstansi_list->BasicSearch->getType() == "=") { ?> active<?php } ?>" href="#" onclick="return ew.setSearchType(this, '=');"><?php echo $Language->phrase("QuickSearchExact") ?></a>
				<a class="dropdown-item<?php if ($tblinstansi_list->BasicSearch->getType() == "AND") { ?> active<?php } ?>" href="#" onclick="return ew.setSearchType(this, 'AND');"><?php echo $Language->phrase("QuickSearchAll") ?></a>
				<a class="dropdown-item<?php if ($tblinstansi_list->BasicSearch->getType() == "OR") { ?> active<?php } ?>" href="#" onclick="return ew.setSearchType(this, 'OR');"><?php echo $Language->phrase("QuickSearchAny") ?></a>
			</div>
		</div>
	</div>
</div>
	</div><!-- /.ew-extended-search -->
</div><!-- /.ew-search-panel -->
</form>
<?php } ?>
<?php } ?>
<?php $tblinstansi_list->showPageHeader(); ?>
<?php
$tblinstansi_list->showMessage();
?>
<?php if ($tblinstansi_list->TotalRecords > 0 || $tblinstansi->CurrentAction) { ?>
<div class="card ew-card ew-grid<?php if ($tblinstansi_list->isAddOrEdit()) { ?> ew-grid-add-edit<?php } ?> tblinstansi">
<form name="ftblinstansilist" id="ftblinstansilist" class="form-inline ew-form ew-list-form" action="<?php echo CurrentPageName() ?>" method="post">
<?php if ($Page->CheckToken) { ?>
<input type="hidden" name="<?php echo Config("TOKEN_NAME") ?>" value="<?php echo $Page->Token ?>">
<?php } ?>
<input type="hidden" name="t" value="tblinstansi">
<div id="gmp_tblinstansi" class="<?php echo ResponsiveTableClass() ?>card-body ew-grid-middle-panel">
<?php if ($tblinstansi_list->TotalRecords > 0 || $tblinstansi_list->isGridEdit()) { ?>
<table id="tbl_tblinstansilist" class="table ew-table"><!-- .ew-table -->
<thead>
	<tr class="ew-table-header">
<?php

// Header row
$tblinstansi->RowType = ROWTYPE_HEADER;

// Render list options
$tblinstansi_list->renderListOptions();

// Render list options (header, left)
$tblinstansi_list->ListOptions->render("header", "left");
?>
<?php if ($tblinstansi_list->id_instansi->Visible) { // id_instansi ?>
	<?php if ($tblinstansi_list->SortUrl($tblinstansi_list->id_instansi) == "") { ?>
		<th data-name="id_instansi" class="<?php echo $tblinstansi_list->id_instansi->headerCellClass() ?>"><div id="elh_tblinstansi_id_instansi" class="tblinstansi_id_instansi"><div class="ew-table-header-caption"><?php echo $tblinstansi_list->id_instansi->caption() ?></div></div></th>
	<?php } else { ?>
		<th data-name="id_instansi" class="<?php echo $tblinstansi_list->id_instansi->headerCellClass() ?>"><div class="ew-pointer" onclick="ew.sort(event, '<?php echo $tblinstansi_list->SortUrl($tblinstansi_list->id_instansi) ?>', 1);"><div id="elh_tblinstansi_id_instansi" class="tblinstansi_id_instansi">
			<div class="ew-table-header-btn"><span class="ew-table-header-caption"><?php echo $tblinstansi_list->id_instansi->caption() ?></span><span class="ew-table-header-sort"><?php if ($tblinstansi_list->id_instansi->getSort() == "ASC") { ?><i class="fas fa-sort-up"></i><?php } elseif ($tblinstansi_list->id_instansi->getSort() == "DESC") { ?><i class="fas fa-sort-down"></i><?php } ?></span></div>
		</div></div></th>
	<?php } ?>
<?php } ?>
<?php if ($tblinstansi_list->instansi->Visible) { // instansi ?>
	<?php if ($tblinstansi_list->SortUrl($tblinstansi_list->instansi) == "") { ?>
		<th data-name="instansi" class="<?php echo $tblinstansi_list->instansi->headerCellClass() ?>"><div id="elh_tblinstansi_instansi" class="tblinstansi_instansi"><div class="ew-table-header-caption"><?php echo $tblinstansi_list->instansi->caption() ?></div></div></th>
	<?php } else { ?>
		<th data-name="instansi" class="<?php echo $tblinstansi_list->instansi->headerCellClass() ?>"><div class="ew-pointer" onclick="ew.sort(event, '<?php echo $tblinstansi_list->SortUrl($tblinstansi_list->instansi) ?>', 1);"><div id="elh_tblinstansi_instansi" class="tblinstansi_instansi">
			<div class="ew-table-header-btn"><span class="ew-table-header-caption"><?php echo $tblinstansi_list->instansi->caption() ?><?php echo $Language->phrase("SrchLegend") ?></span><span class="ew-table-header-sort"><?php if ($tblinstansi_list->instansi->getSort() == "ASC") { ?><i class="fas fa-sort-up"></i><?php } elseif ($tblinstansi_list->instansi->getSort() == "DESC") { ?><i class="fas fa-sort-down"></i><?php } ?></span></div>
		</div></div></th>
	<?php } ?>
<?php } ?>
<?php

// Render list options (header, right)
$tblinstansi_list->ListOptions->render("header", "right");
?>
	</tr>
</thead>
<tbody>
<?php
if ($tblinstansi_list->ExportAll && $tblinstansi_list->isExport()) {
	$tblinstansi_list->StopRecord = $tblinstansi_list->TotalRecords;
} else {

	// Set the last record to display
	if ($tblinstansi_list->TotalRecords > $tblinstansi_list->StartRecord + $tblinstansi_list->DisplayRecords - 1)
		$tblinstansi_list->StopRecord = $tblinstansi_list->StartRecord + $tblinstansi_list->DisplayRecords - 1;
	else
		$tblinstansi_list->StopRecord = $tblinstansi_list->TotalRecords;
}
$tblinstansi_list->RecordCount = $tblinstansi_list->StartRecord - 1;
if ($tblinstansi_list->Recordset && !$tblinstansi_list->Recordset->EOF) {
	$tblinstansi_list->Recordset->moveFirst();
	$selectLimit = $tblinstansi_list->UseSelectLimit;
	if (!$selectLimit && $tblinstansi_list->StartRecord > 1)
		$tblinstansi_list->Recordset->move($tblinstansi_list->StartRecord - 1);
} elseif (!$tblinstansi->AllowAddDeleteRow && $tblinstansi_list->StopRecord == 0) {
	$tblinstansi_list->StopRecord = $tblinstansi->GridAddRowCount;
}

// Initialize aggregate
$tblinstansi->RowType = ROWTYPE_AGGREGATEINIT;
$tblinstansi->resetAttributes();
$tblinstansi_list->renderRow();
while ($tblinstansi_list->RecordCount < $tblinstansi_list->StopRecord) {
	$tblinstansi_list->RecordCount++;
	if ($tblinstansi_list->RecordCount >= $tblinstansi_list->StartRecord) {
		$tblinstansi_list->RowCount++;

		// Set up key count
		$tblinstansi_list->KeyCount = $tblinstansi_list->RowIndex;

		// Init row class and style
		$tblinstansi->resetAttributes();
		$tblinstansi->CssClass = "";
		if ($tblinstansi_list->isGridAdd()) {
		} else {
			$tblinstansi_list->loadRowValues($tblinstansi_list->Recordset); // Load row values
		}
		$tblinstansi->RowType = ROWTYPE_VIEW; // Render view

		// Set up row id / data-rowindex
		$tblinstansi->RowAttrs->merge(["data-rowindex" => $tblinstansi_list->RowCount, "id" => "r" . $tblinstansi_list->RowCount . "_tblinstansi", "data-rowtype" => $tblinstansi->RowType]);

		// Render row
		$tblinstansi_list->renderRow();

		// Render list options
		$tblinstansi_list->renderListOptions();
?>
	<tr <?php echo $tblinstansi->rowAttributes() ?>>
<?php

// Render list options (body, left)
$tblinstansi_list->ListOptions->render("body", "left", $tblinstansi_list->RowCount);
?>
	<?php if ($tblinstansi_list->id_instansi->Visible) { // id_instansi ?>
		<td data-name="id_instansi" <?php echo $tblinstansi_list->id_instansi->cellAttributes() ?>>
<span id="el<?php echo $tblinstansi_list->RowCount ?>_tblinstansi_id_instansi">
<span<?php echo $tblinstansi_list->id_instansi->viewAttributes() ?>><?php echo $tblinstansi_list->id_instansi->getViewValue() ?></span>
</span>
</td>
	<?php } ?>
	<?php if ($tblinstansi_list->instansi->Visible) { // instansi ?>
		<td data-name="instansi" <?php echo $tblinstansi_list->instansi->cellAttributes() ?>>
<span id="el<?php echo $tblinstansi_list->RowCount ?>_tblinstansi_instansi">
<span<?php echo $tblinstansi_list->instansi->viewAttributes() ?>><?php echo $tblinstansi_list->instansi->getViewValue() ?></span>
</span>
</td>
	<?php } ?>
<?php

// Render list options (body, right)
$tblinstansi_list->ListOptions->render("body", "right", $tblinstansi_list->RowCount);
?>
	</tr>
<?php
	}
	if (!$tblinstansi_list->isGridAdd())
		$tblinstansi_list->Recordset->moveNext();
}
?>
</tbody>
</table><!-- /.ew-table -->
<?php } ?>
</div><!-- /.ew-grid-middle-panel -->
<?php if (!$tblinstansi->CurrentAction) { ?>
<input type="hidden" name="action" id="action" value="">
<?php } ?>
</form><!-- /.ew-list-form -->
<?php

// Close recordset
if ($tblinstansi_list->Recordset)
	$tblinstansi_list->Recordset->Close();
?>
<?php if (!$tblinstansi_list->isExport()) { ?>
<div class="card-footer ew-grid-lower-panel">
<?php if (!$tblinstansi_list->isGridAdd()) { ?>
<form name="ew-pager-form" class="form-inline ew-form ew-pager-form" action="<?php echo CurrentPageName() ?>">
<?php echo $tblinstansi_list->Pager->render() ?>
</form>
<?php } ?>
<div class="ew-list-other-options">
<?php $tblinstansi_list->OtherOptions->render("body", "bottom") ?>
</div>
<div class="clearfix"></div>
</div>
<?php } ?>
</div><!-- /.ew-grid -->
<?php } ?>
<?php if ($tblinstansi_list->TotalRecords == 0 && !$tblinstansi->CurrentAction) { // Show other options ?>
<div class="ew-list-other-options">
<?php $tblinstansi_list->OtherOptions->render("body") ?>
</div>
<div class="clearfix"></div>
<?php } ?>
<?php
$tblinstansi_list->showPageFooter();
if (Config("DEBUG"))
	echo GetDebugMessage();
?>
<?php if (!$tblinstansi_list->isExport()) { ?>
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
$tblinstansi_list->terminate();
?>