<?php

$conn = new mysqli("localhost", "root", "", "jualbeliromyoz");

$id = $_GET['id'];

$sql = "SELECT HargaBarangRomyOz 
        FROM barangromyoz 
        WHERE Barang_IdRomyOz = '$id'";

$result = $conn->query($sql);

if(!$result){
    die("SQL ERROR: " . $conn->error);
}

$row = $result->fetch_assoc();

echo json_encode($row);
