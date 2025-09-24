<?php include('header.php'); ?>
<?php include('dbcon.php'); ?>

<?php

  if(isset($_GET['id'])) {
    $id = $_GET['id'];

    $query = "select * from `students` where `id` = '$id'";
    $result = mysqli_query($connection, $query);

    if(!$result) {
      die("Query failed". mysqli_error($connection));
    }

    $row = mysqli_fetch_assoc($result);
  }

  if(isset($_POST['update_student'])) {

    if(isset($_GET['idnew'])) {
      $id = $_GET['idnew'];
    }
    $f_name = $_POST['f_name'];
    $l_name = $_POST['l_name'];
    $age = $_POST['age'];

    $query = "update `students` set `first_name` = '$f_name', `last_name` = '$l_name', `age` = '$age' where `id` = '$id'";

    $result = mysqli_query($connection, $query);
    if(!$result) {
      die("Query failed". mysqli_error($connection));
    }else {
      header('location:index.php?update_msg=You have successfully updated the data.');
    }

  }

?>

  <form action="update_page.php?idnew=<?php echo $id ?>" method="POST">
    <div class="form-group">
      <label for="f_name">First Name</label>
      <input type="text" name="f_name" class="form-control" value="<?php echo $row['first_name'] ?>">
    </div>
    <div class="form-group">
      <label for="l_name">Last Name</label>
      <input type="text" name="l_name" class="form-control" value="<?php echo $row['last_name'] ?>">
    </div>
    <div class="form-group">
      <label for="age">Age</label>
      <input type="text" name="age" class="form-control" value="<?php echo $row['age'] ?>">
    </div>

    <input type="submit" class="btn btn-success" name="update_student" value="UPDATE" />
  </form>



<?php include('footer.php'); ?>
