<?php
require 'includes/init.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') { check_csrf(); session_destroy(); }
redirect('login.php');
