<?php
require 'includes/init.php';
redirect(isset($_SESSION['user_id']) ? 'pages/dashboard.php' : 'login.php');