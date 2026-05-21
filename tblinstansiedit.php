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
$tblinstansi_edit = new tblinstansi_edit();

// Run the page
$tblinstansi_edit->run();

// Setup login status
SetupLoginStatus();
SetClientVar("login", LoginStatus());

// Global Page Rendering event (in userfn*.php)
Page_Rendering();

// Page Rendering event
$tblinstansi_edit->Page_Render();
?>
<?php include_once "header.php"; ?>
<script>
var ftblinstansiedit, currentPageID;
loadjs.ready("head", function() {

	// Form object
	currentPageID = ew.PAGE_ID = "edit";
	ftblinstansiedit = currentForm = new ew.Form("ftblinstansiedit", "edit");

	// Validate form
	ftblinstansiedit.validate = function() {
		if (!this.validateRequired)
			return true; // Ignore validation
		var $ = jQuery, fobj = this.getForm(), $fobj = $(fobj);
		if ($fobj.find("#confirm").val() == "confirm")
			return true;
		var elm, felm, uelm, addcnt = 0;
		var $k = $fobj.find("#" + this.formKeyCountName); // Get key_count
		var rowcnt = ($k[0]) ? parseInt($k.val(), 10) : 1;
		var startcnt = (rowcnt == 0) ? 0 : 1; // Check rowcnt == 0 => Inline-Add
		var gridinsert = ["insert", "gridinsert"].includes($fobj.find("#action").val()) && $k[0];
		for (var i = startcnt; i <= rowcnt; i++) {
			var infix = ($k[0]) ? String(i) : "";
			$fobj.data("rowindex", infix);
			<?php if ($tblinstansi_edit->id_instansi->Required) { ?>
				elm = this.getElements("x" + infix + "_id_instansi");
				if (elm && !ew.isHidden(elm) && !ew.hasValue(elm))
					return this.onError(elm, "<?php echo JsEncode(str_replace("%s", $tblinstansi_edit->id_instansi->caption(), $tblinstansi_edit->id_instansi->RequiredErrorMessage)) ?>");
			<?php } ?>
			<?php if ($tblinstansi_edit->instansi->Required) { ?>
				elm = this.getElements("x" + infix + "_instansi");
				if (elm && !ew.isHidden(elm) && !ew.hasValue(elm))
					return this.onError(elm, "<?php echo JsEncode(str_replace("%s", $tblinstansi_edit->instansi->caption(), $tblinstansi_edit->instansi->RequiredErrorMessage)) ?>");
			<?php } ?>

				// Call Form_CustomValidate event
				if (!this.Form_CustomValidate(fobj))
					return false;
		}

		// Process detail forms
		var dfs = $fobj.find("input[name='detailpage']").get();
		for (var i = 0; i < dfs.length; i++) {
			var df = dfs[i], val = df.value;
			if (val && ew.forms[val])
				if (!ew.forms[val].validate())
					return false;
		}
		return true;
	}

	// Form_CustomValidate
	ftblinstansiedit.Form_CustomValidate = function(fobj) { // DO NOT CHANGE THIS LINE!

		// Your custom validation code here, return false if invalid.
		return true;
	}

	// Use JavaScript validation or not
	ftblinstansiedit.validateRequired = <?php echo Config("CLIENT_VALIDATE") ? "true" : "false" ?>;

	// Dynamic selection lists
	loadjs.done("ftblinstansiedit");
});
</script>
<script>
loadjs.ready("head", function() {

	// Client script
	// Write your client script here, no need to add script tags.

});
</script>
<?php $tblinstansi_edit->showPageHeader(); ?>
<?php
$tblinstansi_edit->showMessage();
?>
<form name="ftblinstansiedit" id="ftblinstansiedit" class="<?php echo $tblinstansi_edit->FormClassName ?>" action="<?php echo CurrentPageName() ?>" method="post">
<?php if ($Page->CheckToken) { ?>
<input type="hidden" name="<?php echo Config("TOKEN_NAME") ?>" value="<?php echo $Page->Token ?>">
<?php } ?>
<input type="hidden" name="t" value="tblinstansi">
<input type="hidden" name="action" id="action" value="update">
<input type="hidden" name="modal" value="<?php echo (int)$tblinstansi_edit->IsModal ?>">
<div class="ew-edit-div"><!-- page* -->
<?php if ($tblinstansi_edit->id_instansi->Visible) { // id_instansi ?>
	<div id="r_id_instansi" class="form-group row">
		<label id="elh_tblinstansi_id_instansi" class="<?php echo $tblinstansi_edit->LeftColumnClass ?>"><?php echo $tblinstansi_edit->id_instansi->caption() ?><?php echo $tblinstansi_edit->id_instansi->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
		<div class="<?php echo $tblinstansi_edit->RightColumnClass ?>"><div <?php echo $tblinstansi_edit->id_instansi->cellAttributes() ?>>
<span id="el_tblinstansi_id_instansi">
<span<?php echo $tblinstansi_edit->id_instansi->viewAttributes() ?>><input type="text" readonly class="form-control-plaintext" value="<?php echo HtmlEncode(RemoveHtml($tblinstansi_edit->id_instansi->EditValue)) ?>"></span>
</span>
<input type="hidden" data-table="tblinstansi" data-field="x_id_instansi" name="x_id_instansi" id="x_id_instansi" value="<?php echo HtmlEncode($tblinstansi_edit->id_instansi->CurrentValue) ?>">
<?php echo $tblinstansi_edit->id_instansi->CustomMsg ?></div></div>
	</div>
<?php } ?>
<?php if ($tblinstansi_edit->instansi->Visible) { // instansi ?>
	<div id="r_instansi" class="form-group row">
		<label id="elh_tblinstansi_instansi" for="x_instansi" class="<?php echo $tblinstansi_edit->LeftColumnClass ?>"><?php echo $tblinstansi_edit->instansi->caption() ?><?php echo $tblinstansi_edit->instansi->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
		<div class="<?php echo $tblinstansi_edit->RightColumnClass ?>"><div <?php echo $tblinstansi_edit->instansi->cellAttributes() ?>>
<span id="el_tblinstansi_instansi">
<input type="text" data-table="tblinstansi" data-field="x_instansi" name="x_instansi" id="x_instansi" size="30" maxlength="120" placeholder="<?php echo HtmlEncode($tblinstansi_edit->instansi->getPlaceHolder()) ?>" value="<?php echo $tblinstansi_edit->instansi->EditValue ?>"<?php echo $tblinstansi_edit->instansi->editAttributes() ?>>
</span>
<?php echo $tblinstansi_edit->instansi->CustomMsg ?></div></div>
	</div>
<?php } ?>
</div><!-- /page* -->
<?php if (!$tblinstansi_edit->IsModal) { ?>
<div class="form-group row"><!-- buttons .form-group -->
	<div class="<?php echo $tblinstansi_edit->OffsetColumnClass ?>"><!-- buttons offset -->
<button class="btn btn-primary ew-btn" name="btn-action" id="btn-action" type="submit"><?php echo $Language->phrase("SaveBtn") ?></button>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="button" data-href="<?php echo $tblinstansi_edit->getReturnUrl() ?>"><?php echo $Language->phrase("CancelBtn") ?></button>
	</div><!-- /buttons offset -->
</div><!-- /buttons .form-group -->
<?php } ?>
</form>
<?php
$tblinstansi_edit->showPageFooter();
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
$tblinstansi_edit->terminate();
?>