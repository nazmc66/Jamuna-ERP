<?php

date_default_timezone_set('Asia/Dhaka');


$conn = mysqli_connect("localhost","clouderp_vehicle_mobile","wVE7Io$6hiIk!A7F","clouderp_developmentdb");

// Check connection
if (mysqli_connect_errno()) {
  echo "Failed to connect to MySQL: " . mysqli_connect_error();
  exit();
}

?>