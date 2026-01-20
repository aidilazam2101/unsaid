<?php
session_start();
include "db.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

if($_SERVER['REQUEST_METHOD'] !== 'POST'){
    exit("Access denied");
}

$user_id = $_SESSION['user_id'];

if(empty($_POST['text']) || empty($_POST['category'])){
    exit("❌ Missing data");
}

$text = mysqli_real_escape_string($conn, $_POST['text']);
$category = mysqli_real_escape_string($conn, $_POST['category']);

mysqli_query($conn,"
  INSERT INTO confessions (user_id,text,category,status)
  VALUES ($user_id,'$text','$category','approved')
");

header("Location: index.php");
exit;
?>
