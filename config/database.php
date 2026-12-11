<?php
$db = new PDO('mysql:host=localhost; dbname=gestion_employes','root', '');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
?>