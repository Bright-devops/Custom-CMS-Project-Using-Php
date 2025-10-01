<?php
// Make sure database connection exists
// include "db.php"; // Uncomment if you haven't included the connection already

if (isset($_GET['p_id'])) {
    $the_user_id = (int) $_GET['p_id']; // ✅ Cast to int for safety

    // Get user by ID
    $query = "SELECT * FROM users WHERE user_id = $the_user_id";
    $select_user_by_id = mysqli_query($connection, $query);

    if ($row = mysqli_fetch_assoc($select_user_by_id)) {
        $user_id        = $row['user_id'];
        $username       = $row['username'];
        $user_firstname = $row['user_firstname'];
        $user_lastname  = $row['user_lastname'];
        $user_password  = $row['user_password']; // hashed password
        $user_email     = $row['user_email'];
        $user_image     = $row['user_image'];
        $user_role      = $row['user_role'];
        $user_date      = $row['user_date'];
    }
}

// Handle Update
if (isset($_POST['edit_user'])) {
    $username       = mysqli_real_escape_string($connection, $_POST['username']);
    $user_firstname = mysqli_real_escape_string($connection, $_POST['user_firstname']);
    $user_lastname  = mysqli_real_escape_string($connection, $_POST['user_lastname']);
    $user_email     = mysqli_real_escape_string($connection, $_POST['user_email']);
    $user_role      = mysqli_real_escape_string($connection, $_POST['user_role']);
    $user_date      = mysqli_real_escape_string($connection, $_POST['user_date']);
    $new_password   = $_POST['user_password'];

    // Handle image upload
    $user_image = $_FILES['user_image']['name'];
    $user_image_temp = $_FILES['user_image']['tmp_name'];

    if (empty($user_image)) {
        // keep old image
        $query = "SELECT user_image FROM users WHERE user_id = $the_user_id";
        $select_image = mysqli_query($connection, $query);
        $row = mysqli_fetch_assoc($select_image);
        $user_image = $row['user_image'];
    } else {
        move_uploaded_file($user_image_temp, "../images/$user_image");
    }

    // Handle password (hash if new password is provided)
    if (!empty($new_password)) {
        // Get old hashed password from DB
        $query = "SELECT user_password FROM users WHERE user_id = $the_user_id";
        $result = mysqli_query($connection, $query);
        $row = mysqli_fetch_assoc($result);
        $db_password = $row['user_password'];

        if ($new_password !== $db_password) {
            // ✅ User typed a new password → hash it
            $user_password = password_hash($new_password, PASSWORD_DEFAULT);
        } else {
            // Keep old hash if no change
            $user_password = $db_password;
        }
    } else {
        // Keep old password if field is empty
        $query = "SELECT user_password FROM users WHERE user_id = $the_user_id";
        $result = mysqli_query($connection, $query);
        $row = mysqli_fetch_assoc($result);
        $user_password = $row['user_password'];
    }

    // Update query
    $query = "UPDATE users SET 
                username = '{$username}',
                user_firstname = '{$user_firstname}',
                user_lastname = '{$user_lastname}',
                user_email = '{$user_email}',
                user_password = '{$user_password}',
                user_role = '{$user_role}',
                user_date = '{$user_date}',
                user_image = '{$user_image}'
              WHERE user_id = {$the_user_id}";

    $update_user = mysqli_query($connection, $query);

    if (!$update_user) {
        die("QUERY FAILED " . mysqli_error($connection));
    } else {
        echo "<div class='alert alert-success'>✅ User Updated Successfully!</div>";
    }
}
?>

<!-- USER EDIT FORM -->
<form action="" method="POST" enctype="multipart/form-data">
    <div class="form-group">
        <label for="username">Username</label>
        <input value="<?php echo htmlspecialchars($username); ?>" type="text" class="form-control" id="username"
            name="username">
    </div>

    <div class="form-group">
        <label for="user_firstname">First Name</label>
        <input value="<?php echo htmlspecialchars($user_firstname); ?>" type="text" class="form-control"
            id="user_firstname" name="user_firstname">
    </div>

    <div class="form-group">
        <label for="user_lastname">Last Name</label>
        <input value="<?php echo htmlspecialchars($user_lastname); ?>" type="text" class="form-control"
            id="user_lastname" name="user_lastname">
    </div>

    <div class="form-group">
        <label for="user_role">User Role</label>
        <select name="user_role" id="user_role" class="form-control">
            <option value="<?php echo $user_role ?>" <?= $user_role == 'subscriber' ? 'selected' : '' ?>>Subscriber
            </option>
            <option value="admin" <?= $user_role == 'admin' ? 'selected' : '' ?>>Admin</option>
        </select>
    </div>

    <div class="form-group">
        <label for="user_email">Email Address</label>
        <input value="<?php echo htmlspecialchars($user_email); ?>" type="email" class="form-control" id="user_email"
            name="user_email">
    </div>

    <div class="form-group">
        <label for="user_password">Password</label>
        <input type="password" class="form-control" id="user_password" name="user_password"
            placeholder="Enter new password (leave empty to keep current)">
    </div>

    <div class="form-group">
        <label>Profile Image</label><br>
        <?php if (!empty($user_image)) : ?>
        <img width="100" src="../images/<?php echo htmlspecialchars($user_image); ?>" alt="User Image"><br><br>
        <?php endif; ?>
        <input type="file" name="user_image">
    </div>

    <div class="form-group">
        <label for="user_date">User Date</label>
        <input type="date" class="form-control" id="user_date" name="user_date"
            value="<?php echo htmlspecialchars($user_date); ?>">
    </div>

    <button type="submit" name="edit_user" class="btn btn-primary">Update User</button>
</form>