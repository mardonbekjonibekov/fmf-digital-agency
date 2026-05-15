<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
    die();
}
?>
<!DOCTYPE html>
<html lang="ru">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <?php $APPLICATION->ShowHead(); ?>
    <title><?php $APPLICATION->ShowTitle(); ?></title>
    <!-- Стили подключаются через путь шаблона, чтобы страница не зависела от корня сайта. -->
    <link rel="stylesheet" href="<?= SITE_TEMPLATE_PATH ?>/styles.css" />
  </head>
  <body>
    <div id="panel"><?php $APPLICATION->ShowPanel(); ?></div>
