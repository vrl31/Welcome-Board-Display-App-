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
$tblvisitor_list = new tblvisitor_list();

// Run the page
$tblvisitor_list->run();

// Setup login status
SetupLoginStatus();
SetClientVar("login", LoginStatus());

// Global Page Rendering event (in userfn*.php)
Page_Rendering();

// Page Rendering event
$tblvisitor_list->Page_Render();
?>
<?php include_once "header.php"; ?>
<?php if (!$tblvisitor_list->isExport()) { ?>
<script>
var ftblvisitorlist, currentPageID;
loadjs.ready("head", function() {

	// Form object
	currentPageID = ew.PAGE_ID = "list";
	ftblvisitorlist = currentForm = new ew.Form("ftblvisitorlist", "list");
	ftblvisitorlist.formKeyCountName = '<?php echo $tblvisitor_list->FormKeyCountName ?>';
	loadjs.done("ftblvisitorlist");
});
var ftblvisitorlistsrch;
loadjs.ready("head", function() {

	// Form object for search
	ftblvisitorlistsrch = currentSearchForm = new ew.Form("ftblvisitorlistsrch");

	// Dynamic selection lists
	// Filters

	ftblvisitorlistsrch.filterList = <?php echo $tblvisitor_list->getFilterList() ?>;
	loadjs.done("ftblvisitorlistsrch");
});
</script>
<script>
loadjs.ready("head", function() {

	// Client script
	// Write your client script here, no need to add script tags.

});
</script>
<?php } ?>
<?php if (!$tblvisitor_list->isExport()) { ?>
<div class="btn-toolbar ew-toolbar">
<?php if ($tblvisitor_list->TotalRecords > 0 && $tblvisitor_list->ExportOptions->visible()) { ?>
<?php $tblvisitor_list->ExportOptions->render("body") ?>
<?php } ?>
<?php if ($tblvisitor_list->ImportOptions->visible()) { ?>
<?php $tblvisitor_list->ImportOptions->render("body") ?>
<?php } ?>
<?php if ($tblvisitor_list->SearchOptions->visible()) { ?>
<?php $tblvisitor_list->SearchOptions->render("body") ?>
<?php } ?>
<?php if ($tblvisitor_list->FilterOptions->visible()) { ?>
<?php $tblvisitor_list->FilterOptions->render("body") ?>
<?php } ?>
<div class="clearfix"></div>
</div>
<?php } ?>
<?php
$tblvisitor_list->renderOtherOptions();
?>
<?php if ($Security->CanSearch()) { ?>
<?php if (!$tblvisitor_list->isExport() && !$tblvisitor->CurrentAction) { ?>
<form name="ftblvisitorlistsrch" id="ftblvisitorlistsrch" class="form-inline ew-form ew-ext-search-form" action="<?php echo CurrentPageName() ?>">
<div id="ftblvisitorlistsrch-search-panel" class="<?php echo $tblvisitor_list->SearchPanelClass ?>">
<input type="hidden" name="cmd" value="search">
<input type="hidden" name="t" value="tblvisitor">
	<div class="ew-extended-search">
<div id="xsr_<?php echo $tblvisitor_list->SearchRowCount + 1 ?>" class="ew-row d-sm-flex">
	<div class="ew-quick-search input-group">
		<input type="text" name="<?php echo Config("TABLE_BASIC_SEARCH") ?>" id="<?php echo Config("TABLE_BASIC_SEARCH") ?>" class="form-control" value="<?php echo HtmlEncode($tblvisitor_list->BasicSearch->getKeyword()) ?>" placeholder="<?php echo HtmlEncode($Language->phrase("Search")) ?>">
		<input type="hidden" name="<?php echo Config("TABLE_BASIC_SEARCH_TYPE") ?>" id="<?php echo Config("TABLE_BASIC_SEARCH_TYPE") ?>" value="<?php echo HtmlEncode($tblvisitor_list->BasicSearch->getType()) ?>">
		<div class="input-group-append">
			<button class="btn btn-primary" name="btn-submit" id="btn-submit" type="submit"><?php echo $Language->phrase("SearchBtn") ?></button>
			<button type="button" data-toggle="dropdown" class="btn btn-primary dropdown-toggle dropdown-toggle-split" aria-haspopup="true" aria-expanded="false"><span id="searchtype"><?php echo $tblvisitor_list->BasicSearch->getTypeNameShort() ?></span></button>
			<div class="dropdown-menu dropdown-menu-right">
				<a class="dropdown-item<?php if ($tblvisitor_list->BasicSearch->getType() == "") { ?> active<?php } ?>" href="#" onclick="return ew.setSearchType(this);"><?php echo $Language->phrase("QuickSearchAuto") ?></a>
				<a class="dropdown-item<?php if ($tblvisitor_list->BasicSearch->getType() == "=") { ?> active<?php } ?>" href="#" onclick="return ew.setSearchType(this, '=');"><?php echo $Language->phrase("QuickSearchExact") ?></a>
				<a class="dropdown-item<?php if ($tblvisitor_list->BasicSearch->getType() == "AND") { ?> active<?php } ?>" href="#" onclick="return ew.setSearchType(this, 'AND');"><?php echo $Language->phrase("QuickSearchAll") ?></a>
				<a class="dropdown-item<?php if ($tblvisitor_list->BasicSearch->getType() == "OR") { ?> active<?php } ?>" href="#" onclick="return ew.setSearchType(this, 'OR');"><?php echo $Language->phrase("QuickSearchAny") ?></a>
			</div>
		</div>
	</div>
</div>
	</div><!-- /.ew-extended-search -->
</div><!-- /.ew-search-panel -->
</form>
<?php } ?>
<?php } ?>
<?php $tblvisitor_list->showPageHeader(); ?>
<?php
$tblvisitor_list->showMessage();
?>
<?php if ($tblvisitor_list->TotalRecords > 0 || $tblvisitor->CurrentAction) { ?>
<div class="card ew-card ew-grid<?php if ($tblvisitor_list->isAddOrEdit()) { ?> ew-grid-add-edit<?php } ?> tblvisitor">
<form name="ftblvisitorlist" id="ftblvisitorlist" class="form-inline ew-form ew-list-form" action="<?php echo CurrentPageName() ?>" method="post">
<?php if ($Page->CheckToken) { ?>
<input type="hidden" name="<?php echo Config("TOKEN_NAME") ?>" value="<?php echo $Page->Token ?>">
<?php } ?>
<input type="hidden" name="t" value="tblvisitor">
<div id="gmp_tblvisitor" class="<?php echo ResponsiveTableClass() ?>card-body ew-grid-middle-panel">
<?php if ($tblvisitor_list->TotalRecords > 0 || $tblvisitor_list->isGridEdit()) { ?>
<table id="tbl_tblvisitorlist" class="table ew-table"><!-- .ew-table -->
<thead>
	<tr class="ew-table-header">
<?php

// Header row
$tblvisitor->RowType = ROWTYPE_HEADER;

// Render list options
$tblvisitor_list->renderListOptions();

// Render list options (header, left)
$tblvisitor_list->ListOptions->render("header", "left");
?>
<?php if ($tblvisitor_list->id_visitor->Visible) { // id_visitor ?>
	<?php if ($tblvisitor_list->SortUrl($tblvisitor_list->id_visitor) == "") { ?>
		<th data-name="id_visitor" class="<?php echo $tblvisitor_list->id_visitor->headerCellClass() ?>"><div id="elh_tblvisitor_id_visitor" class="tblvisitor_id_visitor"><div class="ew-table-header-caption"><?php echo $tblvisitor_list->id_visitor->caption() ?></div></div></th>
	<?php } else { ?>
		<th data-name="id_visitor" class="<?php echo $tblvisitor_list->id_visitor->headerCellClass() ?>"><div class="ew-pointer" onclick="ew.sort(event, '<?php echo $tblvisitor_list->SortUrl($tblvisitor_list->id_visitor) ?>', 1);"><div id="elh_tblvisitor_id_visitor" class="tblvisitor_id_visitor">
			<div class="ew-table-header-btn"><span class="ew-table-header-caption"><?php echo $tblvisitor_list->id_visitor->caption() ?></span><span class="ew-table-header-sort"><?php if ($tblvisitor_list->id_visitor->getSort() == "ASC") { ?><i class="fas fa-sort-up"></i><?php } elseif ($tblvisitor_list->id_visitor->getSort() == "DESC") { ?><i class="fas fa-sort-down"></i><?php } ?></span></div>
		</div></div></th>
	<?php } ?>
<?php } ?>
<?php if ($tblvisitor_list->visitor->Visible) { // visitor ?>
	<?php if ($tblvisitor_list->SortUrl($tblvisitor_list->visitor) == "") { ?>
		<th data-name="visitor" class="<?php echo $tblvisitor_list->visitor->headerCellClass() ?>"><div id="elh_tblvisitor_visitor" class="tblvisitor_visitor"><div class="ew-table-header-caption"><?php echo $tblvisitor_list->visitor->caption() ?></div></div></th>
	<?php } else { ?>
		<th data-name="visitor" class="<?php echo $tblvisitor_list->visitor->headerCellClass() ?>"><div class="ew-pointer" onclick="ew.sort(event, '<?php echo $tblvisitor_list->SortUrl($tblvisitor_list->visitor) ?>', 1);"><div id="elh_tblvisitor_visitor" class="tblvisitor_visitor">
			<div class="ew-table-header-btn"><span class="ew-table-header-caption"><?php echo $tblvisitor_list->visitor->caption() ?><?php echo $Language->phrase("SrchLegend") ?></span><span class="ew-table-header-sort"><?php if ($tblvisitor_list->visitor->getSort() == "ASC") { ?><i class="fas fa-sort-up"></i><?php } elseif ($tblvisitor_list->visitor->getSort() == "DESC") { ?><i class="fas fa-sort-down"></i><?php } ?></span></div>
		</div></div></th>
	<?php } ?>
<?php } ?>
<?php

// Render list options (header, right)
$tblvisitor_list->ListOptions->render("header", "right");
?>
	</tr>
</thead>
<tbody>
<?php
if ($tblvisitor_list->ExportAll && $tblvisitor_list->isExport()) {
	$tblvisitor_list->StopRecord = $tblvisitor_list->TotalRecords;
} else {

	// Set the last record to display
	if ($tblvisitor_list->TotalRecords > $tblvisitor_list->StartRecord + $tblvisitor_list->DisplayRecords - 1)
		$tblvisitor_list->StopRecord = $tblvisitor_list->StartRecord + $tblvisitor_list->DisplayRecords - 1;
	else
		$tblvisitor_list->StopRecord = $tblvisitor_list->TotalRecords;
}
$tblvisitor_list->RecordCount = $tblvisitor_list->StartRecord - 1;
if ($tblvisitor_list->Recordset && !$tblvisitor_list->Recordset->EOF) {
	$tblvisitor_list->Recordset->moveFirst();
	$selectLimit = $tblvisitor_list->UseSelectLimit;
	if (!$selectLimit && $tblvisitor_list->StartRecord > 1)
		$tblvisitor_list->Recordset->move($tblvisitor_list->StartRecord - 1);
} elseif (!$tblvisitor->AllowAddDeleteRow && $tblvisitor_list->StopRecord == 0) {
	$tblvisitor_list->StopRecord = $tblvisitor->GridAddRowCount;
}

// Initialize aggregate
$tblvisitor->RowType = ROWTYPE_AGGREGATEINIT;
$tblvisitor->resetAttributes();
$tblvisitor_list->renderRow();
while ($tblvisitor_list->RecordCount < $tblvisitor_list->StopRecord) {
	$tblvisitor_list->RecordCount++;
	if ($tblvisitor_list->RecordCount >= $tblvisitor_list->StartRecord) {
		$tblvisitor_list->RowCount++;

		// Set up key count
		$tblvisitor_list->KeyCount = $tblvisitor_list->RowIndex;

		// Init row class and style
		$tblvisitor->resetAttributes();
		$tblvisitor->CssClass = "";
		if ($tblvisitor_list->isGridAdd()) {
		} else {
			$tblvisitor_list->loadRowValues($tblvisitor_list->Recordset); // Load row values
		}
		$tblvisitor->RowType = ROWTYPE_VIEW; // Render view

		// Set up row id / data-rowindex
		$tblvisitor->RowAttrs->merge(["data-rowindex" => $tblvisitor_list->RowCount, "id" => "r" . $tblvisitor_list->RowCount . "_tblvisitor", "data-rowtype" => $tblvisitor->RowType]);

		// Render row
		$tblvisitor_list->renderRow();

		// Render list options
		$tblvisitor_list->renderListOptions();
?>
	<tr <?php echo $tblvisitor->rowAttributes() ?>>
<?php

// Render list options (body, left)
$tblvisitor_list->ListOptions->render("body", "left", $tblvisitor_list->RowCount);
?>
	<?php if ($tblvisitor_list->id_visitor->Visible) { // id_visitor ?>
		<td data-name="id_visitor" <?php echo $tblvisitor_list->id_visitor->cellAttributes() ?>>
<span id="el<?php echo $tblvisitor_list->RowCount ?>_tblvisitor_id_visitor">
<span<?php echo $tblvisitor_list->id_visitor->viewAttributes() ?>><?php echo $tblvisitor_list->id_visitor->getViewValue() ?></span>
</span>
</td>
	<?php } ?>
	<?php if ($tblvisitor_list->visitor->Visible) { // visitor ?>
		<td data-name="visitor" <?php echo $tblvisitor_list->visitor->cellAttributes() ?>>
<span id="el<?php echo $tblvisitor_list->RowCount ?>_tblvisitor_visitor">
<span<?php echo $tblvisitor_list->visitor->viewAttributes() ?>><?php echo $tblvisitor_list->visitor->getViewValue() ?></span>
</span>
</td>
	<?php } ?>
<?php

// Render list options (body, right)
$tblvisitor_list->ListOptions->render("body", "right", $tblvisitor_list->RowCount);
?>
	</tr>
<?php
	}
	if (!$tblvisitor_list->isGridAdd())
		$tblvisitor_list->Recordset->moveNext();
}
?>
</tbody>
</table><!-- /.ew-table -->
<?php } ?>
</div><!-- /.ew-grid-middle-panel -->
<?php if (!$tblvisitor->CurrentAction) { ?>
<input type="hidden" name="action" id="action" value="">
<?php } ?>
</form><!-- /.ew-list-form -->
<?php

// Close recordset
if ($tblvisitor_list->Recordset)
	$tblvisitor_list->Recordset->Close();
?>
<?php if (!$tblvisitor_list->isExport()) { ?>
<div class="card-footer ew-grid-lower-panel">
<?php if (!$tblvisitor_list->isGridAdd()) { ?>
<form name="ew-pager-form" class="form-inline ew-form ew-pager-form" action="<?php echo CurrentPageName() ?>">
<?php echo $tblvisitor_list->Pager->render() ?>
</form>
<?php } ?>
<div class="ew-list-other-options">
<?php $tblvisitor_list->OtherOptions->render("body", "bottom") ?>
</div>
<div class="clearfix"></div>
</div>
<?php } ?>
</div><!-- /.ew-grid -->
<?php } ?>
<?php if ($tblvisitor_list->TotalRecords == 0 && !$tblvisitor->CurrentAction) { // Show other options ?>
<div class="ew-list-other-options">
<?php $tblvisitor_list->OtherOptions->render("body") ?>
</div>
<div class="clearfix"></div>
<?php } ?>
<?php
$tblvisitor_list->showPageFooter();
if (Config("DEBUG"))
	echo GetDebugMessage();
?>
<?php if (!$tblvisitor_list->isExport()) { ?>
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
$tblvisitor_list->terminate();
?>