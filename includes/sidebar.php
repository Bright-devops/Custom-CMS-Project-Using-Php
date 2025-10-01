  <div class="col-md-12">



      <!-- Login  -->
      <div class="well">
          <h4>Login As a Username</h4>

          <form action="includes/login.php" method="post">
              <div class="form-group">
                  <input type="text" class="form-control" name="username" placeholder="Enter Username">
              </div>
              <br>
              <div class="input-group">
                  <input type="password" class="form-control" name="password" placeholder="Enter Password">
                  <span class="input-group-btn">
                      <button class="btn btn-primary" name="login" type="submit">Submit</button>
                  </span>
              </div>
          </form>
          <!-- /.input-group -->
      </div>

      <!-- Blog Search Well -->
      <div class="well">
          <h4>Blog Search</h4>

          <form action="search.php" method="post">
              <div class="input-group">
                  <input type="text" class="form-control" name="search">
                  <span class="input-group-btn">
                      <button name="submit" class="btn btn-default" type="submit">
                          <span class="glyphicon glyphicon-search"></span>
                      </button>
                  </span>
              </div>
          </form>
          <!-- /.input-group -->
      </div>

      <!-- Blog Categories Well -->
      <div class="well">
          <h4>Blog Categories</h4>
          <div class="row">
              <div class="col-lg-6">
                  <ul class="list-unstyled">
                      <?php

                        $query = "select * from categories";
                        $select_all_categories_query = mysqli_query($connection, $query);

                        while ($row = mysqli_fetch_assoc($select_all_categories_query)) {
                            $cat_title = $row['cat_title'];
                            $cat_id = $row['cat_id'];

                            echo "<li><a href='category.php?category=$cat_id'>{$cat_title}</a></li>";
                        }
                        ?>
                  </ul>
              </div>
              <!-- /.col-lg-6 -->
          </div>
          <!-- /.row -->
      </div>

      <!-- Side Widget Well -->
      <?php include('includes/widget.php'); ?>

  </div>