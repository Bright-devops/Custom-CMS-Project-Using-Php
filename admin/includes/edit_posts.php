<?php
if (isset($_GET['p_id'])) {
    $the_post_id = $_GET['p_id'];

    // Get post by ID
    $query = "SELECT * FROM posts WHERE post_id = $the_post_id";
    $select_post_by_id = mysqli_query($connection, $query);

    if ($row = mysqli_fetch_assoc($select_post_by_id)) {
        $post_id = $row['post_id'];
        $post_title = $row['post_title'];
        $post_author = $row['post_author'];
        $post_category_id = $row['post_category_id'];
        $post_content = $row['post_content'];
        $post_status = $row['post_status'];
        $post_image = $row['post_image'];
        $post_tags = $row['post_tags'];
        $post_comment_count = $row['post_comment_count'];
        $post_date = $row['post_date'];
    }
}

// Handle Update
if (isset($_POST['create_post'])) {
    $post_title = $_POST['post_title'];
    $post_author = $_POST['post_author'];
    $post_status = $_POST['post_status'];
    $post_content = $_POST['post_content'];
    $post_tags = $_POST['post_tags'];
    $post_date = $_POST['post_date'];
    $post_category_id = $_POST['post_category_id'];

    $post_image = $_FILES['post_image']['name'];
    $post_image_temp = $_FILES['post_image']['tmp_name'];

    // If no new image uploaded, keep old image
    if (empty($post_image)) {
        $query = "SELECT post_image FROM posts WHERE post_id = $the_post_id";
        $select_image = mysqli_query($connection, $query);
        $row = mysqli_fetch_assoc($select_image);
        $post_image = $row['post_image'];
    } else {
        move_uploaded_file($post_image_temp, "../images/$post_image");
    }

    // Update Query
    $query = "UPDATE posts SET 
                post_title = '{$post_title}',
                post_author = '{$post_author}',
                post_category_id = '{$post_category_id}',
                post_status = '{$post_status}',
                post_content = '{$post_content}',
                post_tags = '{$post_tags}',
                post_date = '{$post_date}',
                post_image = '{$post_image}'
              WHERE post_id = {$the_post_id}";

    $update_post = mysqli_query($connection, $query);

    if (!$update_post) {
        die("QUERY FAILED " . mysqli_error($connection));
    } else {
        echo "<div class='alert alert-success'>Post Updated Successfully! <a href='../post.php?p_id={$the_post_id}'>View Posts</a> or <a href='posts.php'>Edit More Posts</a></div>";
    }
}
?>

<form action="" method="POST" enctype="multipart/form-data">
    <div class="form-group">
        <label for="post_title">Post Title</label>
        <input value="<?php echo $post_title; ?>" type="text" class="form-control" id="post_title" name="post_title">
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

                $selected = ($cat_id == $post_category_id) ? "selected" : "";
                echo "<option value='{$cat_id}' {$selected}>{$cat_title}</option>";
            }
            ?>
        </select>
    </div>

    <div class="form-group">
        <label for="post_author">Post Author</label>
        <input value="<?php echo $post_author; ?>" type="text" class="form-control" id="post_author" name="post_author">
    </div>

    <div class="form-group">
        <select name="post_status" id="">
            <option value='<?php echo $post_status ?>'><?php echo $post_status ?></option>
            <?php
            if ($post_status == 'published') {

                echo "<option value='draft'>Draft</option>";
            } else
                echo "<option value='published'>Published</option>";
            ?>
        </select>
    </div>

    <div class="form-group">
        <label for="post_content">Post Content</label>
        <textarea class="form-control" id="post_content" name="post_content"
            rows="6"><?php echo $post_content; ?></textarea>
    </div>

    <div class="form-group">
        <img width="100" src="../images/<?php echo $post_image; ?>" alt="Post Image"><br><br>
        <input type="file" name="post_image">
    </div>

    <div class="form-group">
        <label for="post_tags">Post Tags</label>
        <input type="text" class="form-control" id="post_tags" name="post_tags" value="<?php echo $post_tags; ?>">
    </div>

    <div class="form-group">
        <label for="post_date">Post Date</label>
        <input type="date" class="form-control" id="post_date" name="post_date" value="<?php echo $post_date; ?>">
    </div>

    <button type="submit" name="create_post" class="btn btn-primary">Update Post</button>
</form>