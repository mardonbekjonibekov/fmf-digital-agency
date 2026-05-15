<?php
require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php");
$APPLICATION->SetTitle("Complex SW Суставы");
?>

<?php
// Основной HTML лендинга вынесен в отдельный файл, чтобы верстку было удобно сопровождать.
include($_SERVER["DOCUMENT_ROOT"] . SITE_TEMPLATE_PATH . "/landing-content.php");
?>

<?php require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php"); ?>
