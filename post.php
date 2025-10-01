<?php
include("includes/header.php");
include("includes/db.php");
include("includes/nav.php");

// Check and sanitize post ID from query string
if (isset($_GET['p_id'])) {
    $the_post_id = intval($_GET['p_id']);
} else {
    echo "<h2>No post selected.</h2>";
    exit;
}

// Increment post views count safely
$update_views_query = "UPDATE posts SET post_views_count = post_views_count + 1 WHERE post_id = $the_post_id";
mysqli_query($connection, $update_views_query);

// Fetch post data securely
$query = "SELECT * FROM posts WHERE post_id = $the_post_id LIMIT 1";
$select_post_query = mysqli_query($connection, $query);

if ($select_post_query && mysqli_num_rows($select_post_query) > 0) {
    $row = mysqli_fetch_assoc($select_post_query);
    $post_title = $row['post_title'];
    $post_author = $row['post_author'];
    $post_date = $row['post_date'];
    $post_image = $row['post_image'];
    $post_content = $row['post_content'];
    $post_views_count = $row['post_views_count'];
} else {
    echo "<h2>Post not found.</h2>";
    exit;
}
?>

<div class="container">
    <div class="row">
        <div class="col-lg-8">
            <!-- Blog Post -->
            <h1><a href="post.php?p_id=<?php echo $the_post_id; ?>"><?php echo htmlspecialchars($post_title); ?></a>
            </h1>

            <p class="lead">
                by <a href="#"><?php echo htmlspecialchars($post_author); ?></a>
            </p>

            <hr>

            <p><span class="glyphicon glyphicon-time"></span> Posted on <?php echo htmlspecialchars($post_date); ?></p>
            <p><strong>Views:</strong> <?php echo htmlspecialchars($post_views_count); ?></p>

            <hr>

            <a href="post.php?p_id=<?php echo $the_post_id; ?>">
                <img class="img-responsive" src="images/<?php echo htmlspecialchars($post_image); ?>" alt="Post image">
            </a>

            <hr>

            <p class="lead"><?php echo nl2br(htmlspecialchars($post_content)); ?></p>

            <hr>

            <!-- Comments Form -->
            <div class="well">
                <h4>Leave a Comment:</h4>
                <form method="post" role="form">
                    <div class="form-group">
                        <label for="Author">Author</label>
                        <input type="text" class="form-control" name="comment_author" required>
                    </div>
                    <div class="form-group">
                        <label for="Email">Email</label>
                        <input type="email" class="form-control" name="comment_email" required>
                    </div>
                    <div class="form-group">
                        <label for="comment">Comment</label>
                        <textarea class="form-control" rows="3" name="comment_content" required></textarea>
                    </div>
                    <button type="submit" name="create_comment" class="btn btn-primary">Submit</button>
                </form>
            </div>

            <hr>

            <!-- Comments Display -->

            <?php
            // Handle comment submission
            if (isset($_POST['create_comment'])) {
                $comment_author = mysqli_real_escape_string($connection, $_POST['comment_author']);
                $comment_email = mysqli_real_escape_string($connection, $_POST['comment_email']);
                $comment_content = mysqli_real_escape_string($connection, $_POST['comment_content']);

                if (!empty($comment_author) && !empty($comment_email) && !empty($comment_content)) {
                    $query = "INSERT INTO comments (comment_post_id, comment_author, comment_email, comment_content, comment_status, comment_date) ";
                    $query .= "VALUES ($the_post_id, '{$comment_author}', '{$comment_email}', '{$comment_content}', 'unapproved', now())";
                    $create_comment_query = mysqli_query($connection, $query);

                    if (!$create_comment_query) {
                        die('QUERY FAILED: ' . mysqli_error($connection));
                    }

                    // Update comment count only if comment added successfully
                    mysqli_query(
                        $connection,
                        "UPDATE posts SET post_comment_count = post_comment_count + 1 WHERE post_id = $the_post_id"
                    );
                } else {
                    echo "<script>alert('Please fill in all fields before submitting your comment.');</script>";
                }
            }
            ?>
            <div class="media">
                <?php
                $query_comments = "SELECT * FROM comments WHERE comment_post_id = {$the_post_id} AND comment_status = 'approved' ORDER BY comment_id DESC";
                $select_comment_query = mysqli_query($connection, $query_comments);

                if (!$select_comment_query) {
                    die('QUERY FAILED: ' . mysqli_error($connection));
                }

                while ($row = mysqli_fetch_assoc($select_comment_query)) {
                    $comment_date = $row['comment_date'];
                    $comment_content = $row['comment_content'];
                    $comment_author = $row['comment_author'];
                ?>
                <div class="media">
                    <a class="pull-left" href="#">
                        <img class="media-object" src="https://via.placeholder.com/64x64" alt="User Avatar">
                    </a>
                    <div class="media-body">
                        <h4 class="media-heading"><?php echo htmlspecialchars($comment_author); ?>
                            <small><?php echo htmlspecialchars($comment_date); ?></small>
                        </h4>
                        <?php echo nl2br(htmlspecialchars($comment_content)); ?>
                    </div>
                </div>
                <hr>
                <?php } ?>
            </div>

        </div> <!-- End of Blog Post Column -->

        <!-- Sidebar -->
        <div class="col-md-4">
            <?php include('includes/sidebar.php'); ?>
        </div>
    </div> <!-- /.row -->

    <hr>

    <?php include('includes/footer.php'); ?>
</div> <!-- /.container -->