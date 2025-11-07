<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "brankas_db";

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
  die("Koneksi gagal: " . mysqli_connect_error());
}