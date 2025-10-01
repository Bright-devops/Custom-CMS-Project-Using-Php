<style>
    /* ✅ Make table responsive and prevent overflow */
    .table-responsive {
        overflow-x: auto;
    }

    /* ✅ Handle very long text gracefully */
    td.password-cell {
        max-width: 150px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        font-family: monospace;
        font-weight: bold;
        color: #555;
    }
</style>

<div class="table-responsive">
    <table class="table table-bordered table-hover">
        <thead>
            <tr>
                <th>id</th>
                <th>Username</th>
                <th>Password</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Email</th>
                <th>Image</th>
                <th>Role</th>
                <th>Date</th>
                <th colspan="4">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $query = "SELECT * FROM users";
            $select_users = mysqli_query($connection, $query);
            while ($row = mysqli_fetch_assoc($select_users)) {
                $user_id = $row['user_id'];
                $username = $row['username'];
                $user_password = $row['user_password'];
                $user_firstname = $row['user_firstname'];
                $user_lastname = $row['user_lastname'];
                $user_email = $row['user_email'];
                $user_role = $row['user_role'];
                $user_image = $row['user_image'];
                $user_date = $row['user_date'];

                echo "<tr>";
                echo "<td>$user_id</td>";
                echo "<td>$username</td>";

                // ✅ Show only part of the password to prevent overflow
                $masked_password = substr($user_password, 0, 10) . "...";
                echo "<td class='password-cell'>$masked_password</td>";

                echo "<td>$user_firstname</td>";
                echo "<td>$user_lastname</td>";
                echo "<td>$user_email</td>";
                echo "<td><img width='100' src='../images/{$user_image}'></td>";
                echo "<td>$user_role</td>";
                echo "<td>$user_date</td>";

                // ✅ Action buttons
                echo "<td><a href='users.php?change_to_admin={$user_id}'>Admin</a></td>";
                echo "<td><a href='users.php?change_to_sub={$user_id}'>Subscriber</a></td>";
                echo "<td><a href='users.php?delete={$user_id}' onclick=\"return confirm('Are you sure you want to delete this user?');\">Delete</a></td>";
                echo "<td><a href='users.php?source=edit_user&p_id={$user_id}'>Edit</a></td>";
                echo "</tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<?php
// ✅ DELETE USER
if (isset($_GET['delete'])) {
    $the_user_id = (int) $_GET['delete'];
    $query = "DELETE FROM users WHERE user_id = $the_user_id";
    $delete_query = mysqli_query($connection, $query);
    header("Location: users.php");
}

// ✅ CHANGE TO ADMIN
if (isset($_GET['change_to_admin'])) {
    $the_user_id = (int) $_GET['change_to_admin'];
    $query = "UPDATE users SET user_role = 'admin' WHERE user_id = {$the_user_id}";
    $admin_query = mysqli_query($connection, $query);
    header("Location: users.php");
}

// ✅ CHANGE TO SUBSCRIBER
if (isset($_GET['change_to_sub'])) {
    $the_user_id = (int) $_GET['change_to_sub'];
    $query = "UPDATE users SET user_role = 'subscriber' WHERE user_id = {$the_user_id}";
    $sub_query = mysqli_query($connection, $query);
    header("Location: users.php");
}
?>