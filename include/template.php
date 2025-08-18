<?php
if (!defined('WEB_ROOT')) {
    header('Location: ../index.php');
    exit;
}

$self = WEB_ROOT . 'index.php';

?>
<!DOCTYPE html>

<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en-US" lang="en-US">

<head>
    <meta charset="utf-8">
    <title>OS</title>

    <meta name="author" content="themesflat.com">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">

    <?php include($_SERVER["DOCUMENT_ROOT"] . '/' . WEB_ROOT . '/include/global-css.php'); ?>


</head>


<body>

    <?php include($_SERVER["DOCUMENT_ROOT"] . '/' . WEB_ROOT . '/include/preload.php'); ?>

    <div class="kiosk-container">


        <?php include($_SERVER["DOCUMENT_ROOT"] . '/' . WEB_ROOT . '/include/header.php'); ?>
        <?php include($_SERVER["DOCUMENT_ROOT"] . '/' . WEB_ROOT . '/include/left-menu.php'); ?>
        <?php include($_SERVER["DOCUMENT_ROOT"] . '/' . WEB_ROOT . '/include/right-menu.php'); ?>

        <?php require_once $content; ?>

        <?php include($_SERVER["DOCUMENT_ROOT"] . '/' . WEB_ROOT . '/include/footer.php'); ?>

    </div>

    <?php include($_SERVER["DOCUMENT_ROOT"] . '/' . WEB_ROOT . '/include/global-js.php'); ?>

</body>

</html>