<?php
$session = new Session();
if (is_null($session->getValue("logged")) || $session->getValue("logged") !== true) {
	header("Location: form_login.php");
    die();
}
$user = $session->getValue("utente");
?>