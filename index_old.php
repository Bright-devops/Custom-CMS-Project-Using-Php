<?php
include("includes/header.php");
include("includes/db.php");
include("includes/nav.php");
?>

<!-- Page Content -->
<div class="container-fluid">
    <div class="row">
        <!-- Blog Entries Column -->
        <div class="col-md-8">
            <h1 class="page-header">
                Page Heading
                <small>Secondary Text</small>
            </h1>

            <div class="row">
                <?php
                // First, get only published posts
                $query = "SELECT * FROM posts WHERE post_status = 'published' ORDER BY post_date DESC";
                $select_published_posts_query = mysqli_query($connection, $query);
                $published_posts_count = mysqli_num_rows($select_published_posts_query);

                if ($published_posts_count == 0) {
                    // Only show this message once if no published posts exist
                    echo "<div class='col-md-12'>";
                    echo "<div class='alert alert-info text-center'>";
                    echo "<h3>No Published Posts Available</h3>";
                    echo "<p>Please check back later for new content.</p>";
                    echo "</div>";
                    echo "</div>";
                } else {
                    $count = 0;

                    while ($row = mysqli_fetch_assoc($select_published_posts_query)) {
                        $post_id = $row['post_id'];
                        $post_title = $row['post_title'];
                        $post_author = $row['post_author'];
                        $post_date = $row['post_date'];
                        $post_image = $row['post_image'];
                        $post_content = substr($row['post_content'], 0, 100) . "..."; // Increased to 100 chars

                        // Start a new row every 2 posts except the first
                        if ($count % 2 == 0 && $count != 0) {
                            echo '</div><div class="row">';
                        }
                ?>
                        <div class="col-md-6 d-flex mb-4">
                            <div class="card w-100 h-100">
                                <a href="post.php?p_id=<?php echo $post_id; ?>">
                                    <?php if (!empty($post_image) && file_exists("images/" . $post_image)): ?>

                                        <img class="card-img-top img-fluid"
                                            src="images/<?php echo htmlspecialchars($post_image); ?>"
                                            alt="<?php echo htmlspecialchars($post_title); ?>"
                                            style="height: 200px; object-fit: cover;">
                                </a>
                            <?php else: ?>
                                <div class="card-img-top bg-light d-flex align-items-center justify-content-center"
                                    style="height: 200px;">
                                    <span class="text-muted">No Image Available</span>
                                </div>
                            <?php endif; ?>

                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title">
                                    <a href="post.php?p_id=<?php echo $post_id; ?>" class="text-decoration-none">
                                        <?php echo htmlspecialchars($post_title); ?>
                                    </a>
                                </h5>

                                <p class="card-text">
                                    <small class="text-muted">
                                        By <a
                                            href="author_post.php?author=<?php echo htmlspecialchars($post_author); ?>&p_id=<?php echo htmlspecialchars($post_id); ?>"><?php echo $post_author ?>
                                        </a>
                                        <br>
                                        <i class="fas fa-clock"></i>
                                        <?php echo date('F j, Y', strtotime($post_date)); ?>
                                    </small>
                                </p>

                                <p class="card-text flex-grow-1"><?php echo htmlspecialchars($post_content); ?></p>

                                <div class="mt-auto">
                                    <a class="btn btn-primary btn-sm" href="post.php?p_id=<?php echo $post_id; ?>">
                                        Read More <i class="fas fa-chevron-right"></i>
                                    </a>
                                </div>
                            </div>
                            </div>
                        </div>
                <?php
                        $count++;
                    }
                }
                ?>
            </div>

            <!-- Pagination -->
            <?php if ($published_posts_count > 0): ?>
                <nav aria-label="Blog pagination">
                    <ul class="pagination justify-content-center">
                        <li class="page-item">
                            <a class="page-link" href="#" aria-label="Previous">
                                <span aria-hidden="true">&laquo; Older</span>
                            </a>
                        </li>
                        <li class="page-item">
                            <a class="page-link" href="#" aria-label="Next">
                                <span aria-hidden="true">Newer &raquo;</span>
                            </a>
                        </li>
                    </ul>
                </nav>
            <?php endif; ?>
        </div>

        <!-- Sidebar Column -->
        <div class="col-md-4">
            <?php include("includes/sidebar.php"); ?>
        </div>
    </div> <!-- /.row -->

    <hr>

    <?php include("includes/footer.php"); ?>
</div> <!-- /.container-fluid -->