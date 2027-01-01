<?php
require_once 'security.php';
$_SESSION = [];
session_destroy();
redirect('login.php');
