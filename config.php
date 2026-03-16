<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
//$dbhost="192.168.101.162";
//$dbhost="172.17.3.215"; // Remote MySQL server
$dbhost="localhost";
$dbuser="root";
$dbpass="";
$dbname="c2db_itassets";
$conn = mysqli_connect($dbhost,$dbuser,$dbpass,$dbname);
$conn->set_charset("utf8");

if (mysqli_connect_error()) {
  die ("There was an error connecting to the database");
}

if (!function_exists('getOfficeUnicode')) {
function getOfficeUnicode($offcode) {
    global $conn;
    $sql = "SELECT OFFICE_UNICODE FROM defoffice WHERE OFFCODE = $offcode";
    $result = mysqli_query($conn, $sql);
    if ($row = mysqli_fetch_assoc($result)) {
        return $row['OFFICE_UNICODE'];
    }
    return '';
}
}

?>

