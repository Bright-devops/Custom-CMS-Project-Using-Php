<?php
include("includes/header.php");
include("includes/db.php");
include("includes/nav.php");

// Check and sanitize post ID from query string
if (isset($_GET['p_id']) && isset($_GET['author'])) {
    $the_post_id = intval($_GET['p_id']);
    $the_post_author = mysqli_real_escape_string($connection, $_GET['author']);
} else {
    echo "<h2>No post selected.</h2>";
    exit;
}


// Fetch post data securely
$query = "SELECT * FROM posts WHERE post_author = '{$the_post_author}' AND post_id = {$the_post_id} ";
$select_post_query = mysqli_query($connection, $query);

if ($select_post_query && mysqli_num_rows($select_post_query) > 0) {
    $row = mysqli_fetch_assoc($select_post_query);
    $post_title = $row['post_title'];
    $post_author = $row['post_author'];
    $post_date = $row['post_date'];
    $post_image = $row['post_image'];
    $post_content = $row['post_content'];
} else {
    echo "<h2>Post not found.</h2>";
    exit;
}

// // Handle comment submission
// if (isset($_POST['create_comment'])) {
//     $comment_author = mysqli_real_escape_string($connection, $_POST['comment_author']);
//     $comment_email = mysqli_real_escape_string($connection, $_POST['comment_email']);
//     $comment_content = mysqli_real_escape_string($connection, $_POST['comment_content']);

//     if (!empty($comment_author) && !empty($comment_email) && !empty($comment_content)) {
//         $query = "INSERT INTO comments (comment_post_id, comment_author, comment_email, comment_content, comment_status, comment_date) ";
//         $query .= "VALUES ($the_post_id, '{$comment_author}', '{$comment_email}', '{$comment_content}', 'unapproved', now())";
//         $create_comment_query = mysqli_query($connection, $query);

//         if (!$create_comment_query) {
//             die('QUERY FAILED: ' . mysqli_error($connection));
//         }

//         // Update comment count only if comment added successfully
//         mysqli_query(
//             $connection,
//             "UPDATE posts SET post_comment_count = post_comment_count + 1 WHERE post_id = $the_post_id"
//         );
//     } else {
//         echo "<script>alert('Please fill in all fields before submitting your comment.');</script>";
//     }
// }

?>

<div class="container">
    <div class="row">
        <div class="col-lg-8">
            <!-- Blog Post -->
            <h1><a href="post.php?p_id=<?php echo $the_post_id; ?>"><?php echo htmlspecialchars($post_title); ?></a>
            </h1>

            <p class="lead">
                All Post by <a
                    href="author_post.php?author=<?php echo htmlspecialchars($post_author); ?>&p_id=<?php echo htmlspecialchars($post_id); ?>">
                    <?php echo htmlspecialchars($post_author); ?>
                </a>
            </p>


            <hr>

            <p><span class="glyphicon glyphicon-time"></span> Posted on <?php echo htmlspecialchars($post_date); ?></p>

            <hr>

            <a href="post.php?p_id=<?php echo $the_post_id; ?>">
                <img class="img-responsive" src="images/<?php echo htmlspecialchars($post_image); ?>" alt="Post image">
            </a>

            <hr>

            <p class="lead"><?php echo nl2br(htmlspecialchars($post_content)); ?></p>

            <hr>


            <hr>
        </div> <!-- End of Blog Post Column -->

        <!-- Sidebar -->
        <div class="col-md-4">
            <?php include('includes/sidebar.php'); ?>
        </div>
    </div> <!-- /.row -->

    <hr>

    <?php include('includes/footer.php'); ?>
</div> <!-- /.container -->