<?php
require_once 'global-library/database.php';
require_once 'include/functions.php';

	if(isset($_SESSION['user_id']))
	{ $userId = $_SESSION['user_id']; }else{ header('Location: login.php'); exit; }
	
	checkUser();
	
	$pg = $conn->prepare("UPDATE bs_page SET page_name = 'Dashboard' WHERE p_id = '1'");
	$pg->execute();

	$content = 'home.php';

	require_once 'include/template.php';
?>