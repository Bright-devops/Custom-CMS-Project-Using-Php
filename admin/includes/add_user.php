<?php
ob_start();

// Ensure you have a database connection before running this code
// Example: $connection = mysqli_connect("localhost", "root", "", "your_database");

if (isset($_POST['create_user'])) {

    // Escape and sanitize input
    $username        = mysqli_real_escape_string($connection, trim($_POST['username']));
    $user_firstname  = mysqli_real_escape_string($connection, trim($_POST['user_firstname']));
    $user_role       = mysqli_real_escape_string($connection, trim($_POST['user_role']));
    $user_lastname   = mysqli_real_escape_string($connection, trim($_POST['user_lastname']));
    $user_email      = mysqli_real_escape_string($connection, trim($_POST['user_email']));
    $user_password   = trim($_POST['user_password']);
    $user_date       = !empty($_POST['user_date']) ? mysqli_real_escape_string($connection, $_POST['user_date']) : date('Y-m-d');

    // File upload handling
    $user_image      = $_FILES['user_image']['name'] ?? '';
    $user_image_temp = $_FILES['user_image']['tmp_name'] ?? '';

    // Validate required fields
    if (!empty($username) && !empty($user_firstname) && !empty($user_role) && !empty($user_lastname) && !empty($user_password)) {

        // ✅ Secure password hashing with automatic salt
        $hashed_password = password_hash($user_password, PASSWORD_BCRYPT);

        // ✅ Handle image upload (optional)
        if (!empty($user_image)) {
            $user_image = mysqli_real_escape_string($connection, $user_image);
            move_uploaded_file($user_image_temp, "../images/$user_image");
        } else {
            $user_image = ''; // Or set a default image
        }

        // ✅ Build SQL query
        $query = "INSERT INTO users (user_role, username, user_firstname, user_date, user_password, user_image, user_email, user_lastname) ";
        $query .= "VALUES ('{$user_role}', '{$username}', '{$user_firstname}', '{$user_date}', '{$hashed_password}', '{$user_image}', '{$user_email}', '{$user_lastname}')";

        $result = mysqli_query($connection, $query);

        // ✅ Error handling
        if (!$result) {
            die("Database query failed: " . mysqli_error($connection));
        }

        // ✅ Redirect with success message
        header("Location: " . $_SERVER['PHP_SELF'] . "?success=1");
        exit;
    } else {
        echo "<div class='alert alert-danger'>⚠ Please fill in all required fields before submitting.</div>";
    }
}

// ✅ Success alert after redirect
if (isset($_GET['success'])) {
    echo '<div class="alert alert-success" style="margin-top:15px;">
            ✅ User successfully created! 
            <a href="users.php" class="alert-link">View Users</a>
          </div>';
}
?>

<!-- Form -->
<form action="" method="POST" enctype="multipart/form-data">
    <div class="form-group">
        <label for="user_firstname">First Name</label>
        <input type="text" class="form-control" id="user_firstname" name="user_firstname" required>
    </div>

    <div class="form-group">
        <label for="user_lastname">Last Name</label>
        <input type="text" class="form-control" id="user_lastname" name="user_lastname" required>
    </div>

    <div class="form-group">
        <label for="username">Username</label>
        <input type="text" class="form-control" id="username" name="username" required>
    </div>

    <div class="form-group">
        <label for="user_email">Email Address</label>
        <input type="email" class="form-control" id="user_email" name="user_email">
    </div>

    <div class="form-group">
        <label for="password">Password</label>
        <input type="password" class="form-control" id="password" name="user_password" required>
    </div>

    <div class="form-group">
        <label for="user_role">User Role</label>
        <select name="user_role" class="form-control" required>
            <option value="">Select Options</option>
            <option value="admin">Admin</option>
            <option value="subscriber">Subscriber</option>
        </select>
    </div>

    <div class="form-group">
        <label for="user_image">Upload Image</label>
        <input type="file" class="form-control-file" id="user_image" name="user_image" accept="image/*">
    </div>

    <div class="form-group">
        <label for="user_date">Date</label>
        <input type="date" class="form-control" id="user_date" name="user_date">
    </div>

    <button type="submit" name="create_user" class="btn btn-primary">Add User</button>
</form>