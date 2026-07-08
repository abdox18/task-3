

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">

</head>
<body>
 <div class="container">
  <h2 class="mb-4">Check Age</h2>
  <form action="" method="POST" class="border p-4 rounded bg-light">
        <div class="form-group">
   
    <div class="form-group">
      <label for="quantity">Age</label>
      <input type="num" name="age" class="form-control" id="quantity"  min="1" required>
    </div>

    <input type="submit" name="submit" class="btn btn-primary" value="Submit">
  </form>
</div>

    </form>
</body>
</html>
<?php
if (isset($_POST["submit"])) {
$x = $_POST["age"];
if($x>18){
    echo "welcome ";
}else{
    echo "<h2>You must be at least 18 years old</h2>";
}
}
?>