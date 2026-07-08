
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
  <h2 class="mb-4">Order Form</h2>
  <form action="product.php" method="POST" class="border p-4 rounded bg-light">
    <div class="form-group">
      <label for="price">Price (per item in USD)</label>
      <input type="text" name="price"class="form-control" id="price"  required>
   

    <div class="form-group">
      <label for="quantity">Quantity</label>
      <input type="text" name="num" class="form-control" id="quantity"  min="1" required>
    </div>

    <button type="submit" name="submit" class="btn btn-primary">Calculate Total</button>
  </form>
</div>
</body>
</html>
<?php
if(isset($_POST['submit'])){
    $p = $_POST['price'];
    $n = $_POST['num'];

    //check input type 
    if(!is_numeric( $p)||!is_numeric( $n)){
        echo "Please enter valid numbers";
    }
    //check number if not positive
    elseif($p<0||$n<0){
        echo "Please enter positive numbers";
    }else{
    $total = $p*$n;
    if($total < 1000){
        $d = $total * .10;

    }else{
        $d= $total * .15;
        }
        $f = $total - $d;
        echo "price before discount " . $total;
        echo "<br> discount " . $d;
        echo "<br>final price " . $f;
        

    }
}
?>