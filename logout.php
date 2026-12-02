<?php
require 'Auth.php';
Auth::logout();

header("Location: login.php");
exit();