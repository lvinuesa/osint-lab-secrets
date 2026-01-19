<?php
// Database configuration - Credentials moved to Environment Variables
$db_host = getenv('DB_HOST');
$db_user = getenv('DB_USER');
$db_pass = getenv('DB_PASS');
$db_name = getenv('DB_NAME');

// AWS S3 Integration
$aws_key = getenv('AWS_ACCESS_KEY');
$aws_secret = getenv('AWS_SECRET_KEY');
?>
