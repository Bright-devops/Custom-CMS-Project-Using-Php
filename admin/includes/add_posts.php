<?php
if (isset($_POST['create_post'])) {

    // Escape and sanitize all input fields
    $post_title  = mysqli_real_escape_string($connection, trim($_POST['post_title']));
    $post_author  = mysqli_real_escape_string($connection, trim($_POST['post_author']));
    $post_category_id  = mysqli_real_escape_string($connection, trim($_POST['post_category_id']));
    $post_status  = mysqli_real_escape_string($connection, trim($_POST['post_status']));
    $post_tags  = mysqli_real_escape_string($connection, trim($_POST['post_tags']));
    $post_content  = mysqli_real_escape_string($connection, trim($_POST['post_content']));
    $post_date  = !empty($_POST['post_date']) ? mysqli_real_escape_string($connection, $_POST['post_date']) : date('Y-m-d');
    $post_image  = $_FILES['post_image']['name'];
    $post_image_temp = $_FILES['post_image']['tmp_name'];
    $post_comment_count = 4;

    // Validate required fields
    if (!empty($post_title) && !empty($post_author) && !empty($post_category_id) && !empty($post_status) && !empty($post_content)) {

        // Handle image upload
        if (!empty($post_image)) {
            $post_image = mysqli_real_escape_string($connection, $post_image);
            move_uploaded_file($post_image_temp, "../images/$post_image");
        } else {
            $post_image = ''; // Optional: set a default image
        }

        // Build SQL query
        $query = "INSERT INTO posts (post_category_id, post_title, post_author, post_date, post_content, post_image, post_tags, post_status) ";
        $query .= "VALUES ('{$post_category_id}', '{$post_title}', '{$post_author}', '{$post_date}', '{$post_content}', '{$post_image}', '{$post_tags}', '{$post_status}')";

        // Execute query
        $result = mysqli_query($connection, $query);

        confirm($result);

        echo "<div class='alert alert-success'>Post Updated Successfully! <a href='../post.php?p_id={$the_post_id}'>View Posts</a> or <a href='posts.php'>Edit More Posts</a></div>";

        // Redirect to prevent duplicate form submission on refresh
        header("Location: " . $_SERVER['PHP_SELF'] . "?source=add_post&success=1");
        exit;
    } else {
        echo "<p style='color:red;'>Please fill in all required fields before submitting.</p>";
    }
}
?>

<?php if (isset($_GET['success'])): ?>
    <p style="color:green;">Post successfully created!</p>
<?php endif; ?>

<form action="" method="POST" enctype="multipart/form-data">
    <div class="form-group">
        <label for="post_title">Post Title</label>
        <input type="text" class="form-control" id="post_title" name="post_title">
    </div>

    <div class="form-group">
        <label for="post_category_id">Post Category</label>
        <select name="post_category_id" id="post_category_id" class="form-control">
            <?php
            $query = "SELECT * FROM categories";
            $select_categories = mysqli_query($connection, $query);

            while ($row = mysqli_fetch_assoc($select_categories)) {
                $cat_id = $row['cat_id'];
                $cat_title = $row['cat_title'];
                echo "<option value='{$cat_id}'>{$cat_title}</option>";
            }
            ?>
        </select>
    </div>

    <div class="form-group">
        <label for="post_author">Post Author</label>
        <input type="text" class="form-control" id="post_author" name="post_author">
    </div>

    <div class="form-group">
        <label for="post_status">Post Status</label>
        <select name="post_status" id="post_status" class="form-control">
            <option value="draft">Draft</option>
            <option value="published">Published</option>
        </select>
    </div>


    <div class="form-group">
        <label for="post_content">Post Content</label>
        <!-- Textarea for CKEditor -->
        <textarea class="form-control" id="editor" name="post_content" rows="6"></textarea>
    </div>

    <div class="form-group">
        <label for="post_image">Upload Image</label>
        <input type="file" class="form-control-file" id="post_image" name="post_image" accept="image/*">
    </div>

    <div class="form-group">
        <label for="post_tags">Post Tags</label>
        <input type="text" class="form-control" id="post_tags" name="post_tags">
    </div>

    <div class="form-group">
        <label for="post_date">Post Date</label>
        <input type="date" class="form-control" id="post_date" name="post_date">
    </div>

    <button type="submit" name="create_post" class="btn btn-primary">Add Post</button>
</form>