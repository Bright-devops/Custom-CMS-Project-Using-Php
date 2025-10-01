<?php
ob_start();
session_start();

include_once("../includes/db.php");

// ✅ Only allow logged-in users
if (!isset($_SESSION['user_role'])) {
    header('Location: ../index.php?error=not_logged_in');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Admin Dashboard</title>

    <!-- Bootstrap Core CSS -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link href="css/sb-admin.css" rel="stylesheet">

    <!-- Custom Fonts -->
    <link href="font-awesome/css/font-awesome.min.css" rel="stylesheet" type="text/css">


    <link href="css/styles.css" rel="stylesheet" type="text/css">


    <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>



    <!-- CKEditor 4 Integration -->
    <script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script>
    <script>
        CKEDITOR.replace('editor');
    </script>
</head>



<body>