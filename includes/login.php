<?php
session_start();
include("db.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {

    // ✅ 1. Trim and Validate Inputs
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        // Redirect with query param (PRG pattern)
        header("Location: ../index.php?error=empty_fields");
        exit();
    }

    // ✅ 2. Prepared statement to find user
    $query = "SELECT * FROM users WHERE username = ? LIMIT 1";
    $stmt = mysqli_prepare($connection, $query);

    if (!$stmt) {
        die("Prepare failed: " . mysqli_error($connection));
    }

    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (!$result) {
        die("QUERY FAILED: " . mysqli_error($connection));
    }

    if (mysqli_num_rows($result) === 0) {
        // ✅ User not found
        header("Location: ../index.php?error=user_not_found");
        exit();
    }

    $row = mysqli_fetch_assoc($result);
    $db_password   = $row['user_password']; // hashed password from DB

    // ✅ 3. Verify Password
    if (!password_verify($password, $db_password)) {
        header("Location: ../index.php?error=wrong_password");
        exit();
    }

    // ✅ 4. Optional rehash if algorithm changed
    if (password_needs_rehash($db_password, PASSWORD_DEFAULT)) {
        $newHash = password_hash($password, PASSWORD_DEFAULT);
        $update = $connection->prepare("UPDATE users SET user_password = ? WHERE id = ?");
        $update->bind_param("si", $newHash, $row['id']);
        $update->execute();
        $update->close();
    }

    // ✅ 5. Set session variables
    $_SESSION['username']  = $row['username'];
    $_SESSION['firstname'] = $row['user_firstname'] ?? '';
    $_SESSION['lastname']  = $row['user_lastname'] ?? '';
    $_SESSION['user_role'] = $row['user_role'];

    // ✅ 6. Redirect (PRG pattern)
    header("Location: ../admin/index.php");
    exit();
}