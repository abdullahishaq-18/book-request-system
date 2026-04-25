<?php
include 'config/error.php';
include 'config/db.php';

try {
    echo "DB Connected Successfully!";
} catch(Exception $e) {
    error_log($e->getMessage());
    echo "Connection error. Please check configuration.";
}
?>