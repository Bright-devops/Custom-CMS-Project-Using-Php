<?php
include("includes/admin_header.php");
include("functions.php");
ob_start();


if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

$username = $_SESSION['username'];

// ✅ Fetch user details securely
$query = "SELECT * FROM users WHERE username = ?";
$stmt = mysqli_prepare($connection, $query);
mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if ($row = mysqli_fetch_assoc($result)) {
    $user_id        = $row['user_id'];
    $username       = $row['username'];
    $user_password  = $row['user_password'];
    $user_firstname = $row['user_firstname'];
    $user_lastname  = $row['user_lastname'];
    $user_email     = $row['user_email'];
    $user_role      = $row['user_role'];
    $user_image     = $row['user_image'];
    $user_date      = $row['user_date'];
}

// ✅ Handle profile update
if (isset($_POST['edit_user'])) {
    $username       = $_POST['username'];
    $user_firstname = $_POST['user_firstname'];
    $user_lastname  = $_POST['user_lastname'];
    $user_email     = $_POST['user_email'];
    $user_password  = $_POST['user_password'];
    $user_role      = $_POST['user_role'];
    $user_date      = $_POST['user_date'];

    // ✅ Handle image upload
    $user_image = $_FILES['user_image']['name'];
    $user_image_temp = $_FILES['user_image']['tmp_name'];

    if (empty($user_image)) {
        $query = "SELECT user_image FROM users WHERE user_id = ?";
        $stmt = mysqli_prepare($connection, $query);
        mysqli_stmt_bind_param($stmt, "i", $user_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $row = mysqli_fetch_assoc($result);
        $user_image = $row['user_image'];
    } else {
        move_uploaded_file($user_image_temp, "../images/$user_image");
    }

    // ✅ Secure password handling (hash if changed)
    $query = "SELECT user_password FROM users WHERE user_id = ?";
    $stmt = mysqli_prepare($connection, $query);
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);
    $existing_hashed_password = $row['user_password'];

    if (!empty($user_password)) {
        // If password is not already hashed, hash it
        if (!password_verify($user_password, $existing_hashed_password)) {
            $user_password = password_hash($user_password, PASSWORD_DEFAULT);
        } else {
            $user_password = $existing_hashed_password;
        }
    } else {
        $user_password = $existing_hashed_password;
    }

    // ✅ Update user securely
    $query = "UPDATE users SET 
        username = ?, 
        user_firstname = ?, 
        user_lastname = ?, 
        user_email = ?, 
        user_password = ?, 
        user_role = ?, 
        user_date = ?, 
        user_image = ?
        WHERE user_id = ?";

    $stmt = mysqli_prepare($connection, $query);
    mysqli_stmt_bind_param(
        $stmt,
        "ssssssssi",
        $username,
        $user_firstname,
        $user_lastname,
        $user_email,
        $user_password,
        $user_role,
        $user_date,
        $user_image,
        $user_id
    );

    if (mysqli_stmt_execute($stmt)) {
        echo "<div class='alert alert-success'>✅ Profile Updated Successfully!</div>";
    } else {
        echo "<div class='alert alert-danger'>❌ Update Failed: " . htmlspecialchars(mysqli_error($connection)) . "</div>";
    }
}
?>

<div id="wrapper">
    <!-- Navigation -->
    <?php include("includes/navigation.php"); ?>

    <div id="page-wrapper">
        <div class="container-fluid">
            <!-- Page Heading -->
            <h1 class="page-header">Edit Profile</h1>

            <form action="" method="POST" enctype="multipart/form-data">
                <!-- Username -->
                <div class="form-group">
                    <label for="username">Username</label>
                    <input value="<?php echo htmlspecialchars($username); ?>" type="text" class="form-control"
                        id="username" name="username" required>
                </div>

                <!-- First Name -->
                <div class="form-group">
                    <label for="user_firstname">First Name</label>
                    <input value="<?php echo htmlspecialchars($user_firstname); ?>" type="text" class="form-control"
                        id="user_firstname" name="user_firstname">
                </div>

                <!-- Last Name -->
                <div class="form-group">
                    <label for="user_lastname">Last Name</label>
                    <input value="<?php echo htmlspecialchars($user_lastname); ?>" type="text" class="form-control"
                        id="user_lastname" name="user_lastname">
                </div>

                <!-- User Role -->
                <div class="form-group">
                    <label for="user_role">User Role</label>
                    <select name="user_role" id="user_role" class="form-control">
                        <option value="subscriber" <?= $user_role === 'subscriber' ? 'selected' : '' ?>>Subscriber
                        </option>
                        <option value="admin" <?= $user_role === 'admin' ? 'selected' : '' ?>>Admin</option>
                    </select>
                </div>

                <!-- Email -->
                <div class="form-group">
                    <label for="user_email">Email Address</label>
                    <input value="<?php echo htmlspecialchars($user_email); ?>" type="email" class="form-control"
                        id="user_email" name="user_email" required>
                </div>

                <!-- Password -->
                <div class="form-group">
                    <label for="user_password">Password</label>
                    <input type="password" class="form-control" id="user_password" name="user_password"
                        placeholder="Enter new password to change (leave blank to keep)">
                </div>

                <!-- Profile Image -->
                <div class="form-group">
                    <?php if (!empty($user_image)) : ?>
                        <img width="100" src="../images/<?php echo htmlspecialchars($user_image); ?>"
                            alt="User Image"><br><br>
                    <?php endif; ?>
                    <input type="file" name="user_image">
                </div>

                <!-- User Date -->
                <div class="form-group">
                    <label for="user_date">User Date</label>
                    <input type="date" class="form-control" id="user_date" name="user_date"
                        value="<?php echo htmlspecialchars($user_date); ?>">
                </div>

                <button type="submit" name="edit_user" class="btn btn-primary">Update Profile</button>
            </form>
        </div>
    </div>
</div>

<?php include("includes/footer.php"); ?>