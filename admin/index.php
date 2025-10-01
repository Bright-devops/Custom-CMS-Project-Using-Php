<?php
include("includes/admin_header.php");

// ✅ Check if user is admin
if (!isset($_SESSION['user_role']) || strtolower($_SESSION['user_role']) !== 'admin') {
    header('Location: ../index.php?error=access_denied');
    exit();
}

// ✅ Function to get dashboard counts with detailed breakdown
function getDashboardCounts($connection)
{
    $counts = [];

    // --- Posts ---
    $query = "SELECT 
                SUM(CASE WHEN post_status = 'published' THEN 1 ELSE 0 END) AS published,
                SUM(CASE WHEN post_status = 'draft' THEN 1 ELSE 0 END) AS draft
              FROM posts";
    $result = mysqli_query($connection, $query);
    $row = mysqli_fetch_assoc($result);
    $counts['posts_published'] = $row['published'] ?? 0;
    $counts['posts_draft'] = $row['draft'] ?? 0;
    $counts['posts_total'] = $counts['posts_published'] + $counts['posts_draft'];

    // --- Comments ---
    $query = "SELECT 
                SUM(CASE WHEN comment_status = 'approved' THEN 1 ELSE 0 END) AS approved,
                SUM(CASE WHEN comment_status = 'unapproved' THEN 1 ELSE 0 END) AS unapproved
              FROM comments";
    $result = mysqli_query($connection, $query);
    $row = mysqli_fetch_assoc($result);
    $counts['comments_approved'] = $row['approved'] ?? 0;
    $counts['comments_unapproved'] = $row['unapproved'] ?? 0;
    $counts['comments_total'] = $counts['comments_approved'] + $counts['comments_unapproved'];

    // --- Users ---
    $query = "SELECT 
                SUM(CASE WHEN user_role = 'admin' THEN 1 ELSE 0 END) AS admins,
                SUM(CASE WHEN user_role = 'subscriber' THEN 1 ELSE 0 END) AS subscribers
              FROM users";
    $result = mysqli_query($connection, $query);
    $row = mysqli_fetch_assoc($result);
    $counts['users_admin'] = $row['admins'] ?? 0;
    $counts['users_subscriber'] = $row['subscribers'] ?? 0;
    $counts['users_total'] = $counts['users_admin'] + $counts['users_subscriber'];

    // --- Categories ---
    $query = "SELECT COUNT(*) as count FROM categories";
    $result = mysqli_query($connection, $query);
    $counts['categories'] = mysqli_fetch_assoc($result)['count'] ?? 0;

    return $counts;
}

$counts = getDashboardCounts($connection);
?>

<div id="wrapper">
    <?php include("includes/navigation.php"); ?>

    <?php



    ?>

    <div id="page-wrapper">
        <div class="container-fluid">

            <!-- Page Heading -->
            <div class="row">
                <div class="col-lg-12">
                    <h1 class="page-header">
                        Welcome to Admin
                        <small><?php echo htmlspecialchars($_SESSION['username'] ?? 'Admin'); ?></small>
                    </h1>

                </div>
            </div>

            <!-- Dashboard Stats Cards -->
            <div class="row">
                <!-- Posts -->
                <div class="col-lg-3 col-md-6">
                    <div class="panel panel-primary">
                        <div class="panel-heading">
                            <div class="row">
                                <div class="col-xs-3">
                                    <i class="fa fa-file-text fa-5x"></i>
                                </div>
                                <div class="col-xs-9 text-right">
                                    <div class="huge"><?php echo number_format($counts['posts_total']); ?></div>
                                    <div>Posts</div>
                                </div>
                            </div>
                        </div>
                        <a href="posts.php">
                            <div class="panel-footer">
                                <span class="pull-left">
                                    Published: <?php echo $counts['posts_published']; ?> |
                                    Draft: <?php echo $counts['posts_draft']; ?>
                                </span>
                                <span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>
                                <div class="clearfix"></div>
                            </div>
                        </a>
                    </div>
                </div>

                <!-- Comments -->
                <div class="col-lg-3 col-md-6">
                    <div class="panel panel-green">
                        <div class="panel-heading">
                            <div class="row">
                                <div class="col-xs-3">
                                    <i class="fa fa-comments fa-5x"></i>
                                </div>
                                <div class="col-xs-9 text-right">
                                    <div class="huge"><?php echo number_format($counts['comments_total']); ?></div>
                                    <div>Comments</div>
                                </div>
                            </div>
                        </div>
                        <a href="comments.php">
                            <div class="panel-footer">
                                <span class="pull-left">
                                    Approved: <?php echo $counts['comments_approved']; ?> |
                                    Unapproved: <?php echo $counts['comments_unapproved']; ?>
                                </span>
                                <span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>
                                <div class="clearfix"></div>
                            </div>
                        </a>
                    </div>
                </div>

                <!-- Users -->
                <div class="col-lg-3 col-md-6">
                    <div class="panel panel-yellow">
                        <div class="panel-heading">
                            <div class="row">
                                <div class="col-xs-3">
                                    <i class="fa fa-user fa-5x"></i>
                                </div>
                                <div class="col-xs-9 text-right">
                                    <div class="huge"><?php echo number_format($counts['users_total']); ?></div>
                                    <div>Users</div>
                                </div>
                            </div>
                        </div>
                        <a href="users.php">
                            <div class="panel-footer">
                                <span class="pull-left">
                                    Admins: <?php echo $counts['users_admin']; ?> |
                                    Subscribers: <?php echo $counts['users_subscriber']; ?>
                                </span>
                                <span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>
                                <div class="clearfix"></div>
                            </div>
                        </a>
                    </div>
                </div>

                <!-- Categories -->
                <div class="col-lg-3 col-md-6">
                    <div class="panel panel-red">
                        <div class="panel-heading">
                            <div class="row">
                                <div class="col-xs-3">
                                    <i class="fa fa-list fa-5x"></i>
                                </div>
                                <div class="col-xs-9 text-right">
                                    <div class="huge"><?php echo number_format($counts['categories']); ?></div>
                                    <div>Categories</div>
                                </div>
                            </div>
                        </div>
                        <a href="categories.php">
                            <div class="panel-footer">
                                <span class="pull-left">View Details</span>
                                <span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>
                                <div class="clearfix"></div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Google Charts Section -->
            <div class="row">
                <div class="col-lg-12">
                    <div id="columnchart_material" style="width: 100%; height: 400px;"></div>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- Google Charts Script -->
<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
<script>
    google.charts.load('current', {
        packages: ['corechart']
    });
    google.charts.setOnLoadCallback(drawChart);

    function drawChart() {
        var data = google.visualization.arrayToDataTable([
            ['Category', 'Count'],
            ['Published Posts', <?php echo $counts['posts_published']; ?>],
            ['Draft Posts', <?php echo $counts['posts_draft']; ?>],
            ['Approved Comments', <?php echo $counts['comments_approved']; ?>],
            ['Unapproved Comments', <?php echo $counts['comments_unapproved']; ?>],
            ['Admins', <?php echo $counts['users_admin']; ?>],
            ['Subscribers', <?php echo $counts['users_subscriber']; ?>],
            ['Categories', <?php echo $counts['categories']; ?>]
        ]);

        var options = {
            title: 'Detailed Dashboard Statistics',
            chartArea: {
                width: '80%',
                height: '70%'
            },
            hAxis: {
                title: 'Category',
                slantedText: true,
                slantedTextAngle: 30
            },
            vAxis: {
                title: 'Count',
                minValue: 0
            },
            colors: ['#337ab7', '#5cb85c', '#f0ad4e', '#d9534f', '#777', '#f39c12', '#c0392b'],
            legend: {
                position: 'none'
            },
            bar: {
                groupWidth: '60%'
            }
        };

        // ✅ Vertical Column Chart
        var chart = new google.visualization.ColumnChart(document.getElementById('columnchart_material'));
        chart.draw(data, options);
    }

    // ✅ Make chart responsive
    window.addEventListener('resize', drawChart);
</script>

<?php include("includes/footer.php"); ?>