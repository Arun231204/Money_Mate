<?php
$host = "localhost";
$dbname = "finance_project";
$user = "postgres";
$pass = "postgres";

$conn = pg_connect("host=$host dbname=$dbname user=$user password=$pass");
if (!$conn) {
    die("Connection failed: " . pg_last_error());
}
?>
