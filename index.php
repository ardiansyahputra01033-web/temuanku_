<?php require 'config.php';
go(user() ? 'dashboard.php' : 'login.php');
