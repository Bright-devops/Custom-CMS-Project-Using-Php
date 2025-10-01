<table class="table table-bordered table-hover table-responsive">
    <thead>
        <tr>
            <th>id</th>
            <th>Comment Post Id</th>
            <th>Author</th>
            <th>Email</th>
            <th>Content</th>
            <th>Status</th>
            <th>Date</th>
            <th>In Response to</th>
            <th>Approve</th>
            <th>Unapprove</th>
            <th colspan="2">Action</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <?php
            $query = "SELECT * FROM comments ";
            $select_comments_admin = mysqli_query($connection, $query);
            while ($row = mysqli_fetch_assoc($select_comments_admin)) {
                $comment_id = $row['comment_id'];
                $comment_post_id = $row['comment_post_id'];
                $comment_author = $row['comment_author'];
                $comment_content = $row['comment_email'];
                $comment_email = $row['comment_content'];
                $comment_status = $row['comment_status'];
                $comment_date = $row['comment_date'];
                echo "<tr>";
                echo "<td>$comment_id</td>";
                echo "<td>$comment_post_id</td>";
                echo "<td>$comment_author</td>";
                echo "<td>$comment_content</td>";
                echo "<td>$comment_email</td>";

                echo "<td>$comment_status</td>";
                echo "<td>$comment_date</td>";

                // In response to the particular post. 
                $query = "SELECT * FROM posts WHERE post_id = $comment_post_id ";
                $select_post_id = mysqli_query($connection, $query);
                while ($row = mysqli_fetch_assoc($select_post_id)) {
                    $post_id = $row['post_id'];
                    $post_title = $row['post_title'];
                    echo "<td><a href='../post.php?p_id=$post_id'>$post_title</a></td>";
                }

                echo "<td><a href='comments.php?approve={$comment_id}'>Approve</a></td>";
                echo "<td><a href='comments.php?unapprove={$comment_id}'>Unapprove</a></td>";
                echo "<td><a href='comments.php?delete={$comment_id}'>Delete</a></td>";
                echo "<td><a href='comments.php?source=edit_posts&p_id={$comment_id}'>Edit</a></td>";
                echo "</tr>";
            }
            ?>
        </tr>
    </tbody>
</table>

<?php
if (isset($_GET['delete'])) {
    $the_comment_id = $_GET['delete'];
    $query = "DELETE from comments WHERE comment_id = $the_comment_id ";
    $delete_query = mysqli_query($connection, $query);
    header("Location: comments.php");
}

//Approve Comments

if (isset($_GET['approve'])) {
    $the_comment_id = $_GET['approve'];
    $query = "UPDATE comments SET comment_status = 'approved' WHERE comment_id = {$the_comment_id}";
    $approve_query = mysqli_query($connection, $query);
    header("Location: comments.php");
}


//Un-Approve Comments

if (isset($_GET['approve'])) {
    $the_comment_id = $_GET['approve'];
    $query = "UPDATE comments SET comment_status = 'approved' WHERE comment_id = {$the_comment_id}";
    $approve_query = mysqli_query($connection, $query);
    header("Location: comments.php");
}



if (isset($_GET['unapprove'])) {
    $the_comment_id = $_GET['unapprove'];
    $query = "UPDATE comments SET comment_status = 'unapproved' WHERE comment_id = {$the_comment_id}";
    $unapprove_query = mysqli_query($connection, $query);
    header("Location: comments.php");
}
?>