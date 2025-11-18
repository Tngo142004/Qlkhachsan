<?php
session_start();
session_destroy();
header("Location: rooms.php");
exit;
