<form action="" method="post">
    <div id="bulkOptionsContainer" class="col-xs-4">
        <select name="bulk_options" id="" class="form-control">
            <option value="">Select Option</option>
            <option value="publish">Publish</option>
            <option value="draft">Draft</option>
            <option value="delete">Delete</option>
            <option value="clone">Clone</option>
        </select>
    </div>

    <div class="col-xs-4">
        <input type="submit" name="submit" class="btn btn-success" value="Apply">
        <a href="posts.php?source=add_posts" class="btn btn-primary">Add New</a>
    </div>
    <br><br>

    <table class="table table-bordered table-hover table-responsive">
        <thead>
            <tr>
                <th><input type="checkbox" id="selectAllBoxes"></th>
                <th>ID</th>
                <th>Author</th>
                <th>Title</th>
                <th>Category</th>
                <th>Content</th>
                <th>Status</th>
                <th>Image</th>
                <th>Tags</th>
                <th>Views On Post</th>
                <th>Comments</th>
                <th>Date</th>
                <th>View Post</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>

            <?php
            // HANDLE BULK ACTIONS
            if (isset($_POST['checkBoxArray']) && isset($_POST['bulk_options'])) {
                foreach ($_POST['checkBoxArray'] as $postValueId) {
                    $bulk_option = $_POST['bulk_options'];

                    switch ($bulk_option) {
                        case 'publish':
                            $query = "UPDATE posts SET post_status = 'published' WHERE post_id = {$postValueId}";
                            mysqli_query($connection, $query);
                            break;

                        case 'draft':
                            $query = "UPDATE posts SET post_status = 'draft' WHERE post_id = {$postValueId}";
                            mysqli_query($connection, $query);
                            break;

                        case 'delete':
                            $query = "DELETE FROM posts WHERE post_id = {$postValueId}";
                            mysqli_query($connection, $query);
                            break;

                        case 'clone':
                            $query = "SELECT * FROM posts WHERE post_id = {$postValueId}";
                            $select_post_query = mysqli_query($connection, $query);

                            while ($row = mysqli_fetch_assoc($select_post_query)) {
                                $post_author      = $row['post_author'];
                                $post_title       = mysqli_real_escape_string($connection, $row['post_title']);
                                $post_category_id = $row['post_category_id'];
                                $post_content     = mysqli_real_escape_string($connection, $row['post_content']);
                                $post_status      = $row['post_status'];
                                $post_image       = $row['post_image'];
                                $post_tags        = mysqli_real_escape_string($connection, $row['post_tags']);
                                $post_date        = date('Y-m-d H:i:s'); // new timestamp for clone

                                $clone_query = "INSERT INTO posts (post_category_id, post_title, post_author, post_date, post_image, post_content, post_tags, post_status) ";
                                $clone_query .= "VALUES ({$post_category_id}, '{$post_title}', '{$post_author}', '{$post_date}', '{$post_image}', '{$post_content}', '{$post_tags}', '{$post_status}')";

                                mysqli_query($connection, $clone_query);
                            }
                            break;
                    }
                }
                // Redirect to avoid re-submitting on reload
                header("Location: posts.php");
                exit;
            }

            // FETCH AND DISPLAY POSTS
            $query = "SELECT * FROM posts ORDER BY post_id DESC";
            $select_posts_admin = mysqli_query($connection, $query);

            while ($row = mysqli_fetch_assoc($select_posts_admin)) {
                $post_id = $row['post_id'];
                $post_author = $row['post_author'];
                $post_title = $row['post_title'];
                $post_category_id = $row['post_category_id'];
                $post_content = $row['post_content'];
                $post_status = $row['post_status'];
                $post_image = $row['post_image'];
                $post_tags = $row['post_tags'];
                $post_views_count = $row['post_views_count'];
                $post_comment_count = $row['post_comment_count'];
                $post_date = $row['post_date'];

                echo "<tr>";
            ?>

                <td><input type="checkbox" class="checkBoxes" name="checkBoxArray[]" value="<?php echo $post_id; ?>"></td>

            <?php
                echo "<td>{$post_id}</td>";
                echo "<td>{$post_author}</td>";
                echo "<td>{$post_title}</td>";

                // Get category title
                $cat_query = "SELECT * FROM categories WHERE cat_id = {$post_category_id}";
                $select_categories_id = mysqli_query($connection, $cat_query);
                while ($cat_row = mysqli_fetch_assoc($select_categories_id)) {
                    $cat_title = $cat_row['cat_title'];
                    echo "<td>{$cat_title}</td>";
                }

                echo "<td>{$post_content}</td>";
                echo "<td>{$post_status}</td>";
                echo "<td><img width='100' src='../images/{$post_image}'></td>";
                echo "<td>{$post_tags}</td>";
                echo "<td><a href='posts.php?reset={$post_id}'>{$post_views_count}</a></td>";
                echo "<td>{$post_comment_count}</td>";
                echo "<td>{$post_date}</td>";
                echo "<td><a href='../post.php?p_id={$post_id}' class='btn btn-warning btn-sm'>View Posts</a></td>";

                // Delete button with confirmation
                echo "<td>
                    <a onClick=\"return confirm('Are you sure you want to delete this post?');\" href='posts.php?delete={$post_id}' class='btn btn-danger btn-sm'>Delete</a> 
                    <a href='posts.php?source=edit_posts&p_id={$post_id}' class='btn btn-warning btn-sm'>Edit</a>
                </td>";

                echo "</tr>";
            }
            ?>

        </tbody>
    </table>
</form>

<?php
// SINGLE DELETE
if (isset($_GET['delete'])) {
    $the_post_id = $_GET['delete'];
    $query = "DELETE FROM posts WHERE post_id = {$the_post_id}";
    mysqli_query($connection, $query);
    header("Location: posts.php");
}

// RESET POST VIEWS
if (isset($_GET['reset'])) {
    $the_post_id = $_GET['reset'];
    $query = "UPDATE posts SET post_views_count = 0 WHERE post_id = {$the_post_id}";
    mysqli_query($connection, $query);
    header("Location: posts.php");
}
?>