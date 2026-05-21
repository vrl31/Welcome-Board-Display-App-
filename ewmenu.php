<?php
namespace PHPMaker2020\welcomeboard;

// Menu Language
if ($Language && function_exists(PROJECT_NAMESPACE . "Config") && $Language->LanguageFolder == Config("LANGUAGE_FOLDER")) {
	$MenuRelativePath = "";
	$MenuLanguage = &$Language;
} else { // Compat reports
	$LANGUAGE_FOLDER = "../lang/";
	$MenuRelativePath = "../";
	$MenuLanguage = new Language();
}

// Navbar menu
$topMenu = new Menu("navbar", TRUE, TRUE);
echo $topMenu->toScript();

// Sidebar menu
$sideMenu = new Menu("menu", TRUE, FALSE);
$sideMenu->addMenuItem(1, "mi_tblinstansi", $MenuLanguage->MenuPhrase("1", "MenuText"), $MenuRelativePath . "tblinstansilist.php", -1, "", IsLoggedIn() || AllowListMenu('{37563E1A-7130-4DA9-80AC-EB9F0B7A0BC9}tblinstansi'), FALSE, FALSE, "", "", FALSE);
$sideMenu->addMenuItem(2, "mi_tblvisitor", $MenuLanguage->MenuPhrase("2", "MenuText"), $MenuRelativePath . "tblvisitorlist.php", -1, "", IsLoggedIn() || AllowListMenu('{37563E1A-7130-4DA9-80AC-EB9F0B7A0BC9}tblvisitor'), FALSE, FALSE, "", "", FALSE);
$sideMenu->addMenuItem(3, "mi_dashboardVisitorShow", $MenuLanguage->MenuPhrase("3", "MenuText"), $MenuRelativePath . "dashboardVisitorShow.php", -1, "", IsLoggedIn() || AllowListMenu('{37563E1A-7130-4DA9-80AC-EB9F0B7A0BC9}dashboardVisitorShow.php'), FALSE, FALSE, "", "", FALSE);
echo $sideMenu->toScript();
?>