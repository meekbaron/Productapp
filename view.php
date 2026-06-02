<?php

//echo $_GET['id'];
require('dp.php');


if(isset($_GET['id'])){ //checking if id exist in request
    $id = $_GET['id']; //store in $id

    // database query for product id 
    $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->bind_param("i",$id);
    $stmt->execute();
    $result = $stmt->get_result();
    $product = $result->fetch_assoc();

    // echo '<pre>';
    // var_dump($product);
    // echo '</pre>';


    // //if product is null
    // if(!$product){
    //     //action
    //     die('Product Not Found!');

    // }


}
else {
    //redirect to index.php
   header('location: index.php');
   exit;
}
?>





<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Details</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="container">
        <header>
            <h1>Product Details</h1>
            <a class="btn btn-gray" href="./index.php">Back to list</a>
        </header>

        <?php if($product){ ?>
           <div class="card view-card">
            <div class="view-image">
                <img src="./uploads/<?php echo $product['image'] ?>" alt="">

            </div>

            <div class="view-details">
                <div class="group">
                    <p class="label">Product Name</p>
                    <h1 class="value"><?php echo $product['name'] ?></h1>
                </div>

                <div class="group">
                    <p class="label">Price</p>
                    <h2 class="value price-tag">$<?php echo $product['price'] ?></h2>
                </div>

                <div class="group">
                    <p class="label">Quantity in stock</p>
                    <p class="value"><?php echo $product['quantity'] ?></p>
                </div>
                <div class="group">
                    <p class="label">Description</p>
                    <p class="value"><?php echo $product['description'] ?></p>
                </div>
                <div class="action">
                    <a href="./edit.php?id=<?php echo $product['id'] ?>"class="btn btn-warning">Edit Product</a>
                    <a href="./delete.php?id=<?php echo $product['id'] ?>" onclick="return confirm('Are You Sure You Want To Delete This Product?');" class="btn btn-danger">Delete Product</a>
                </div>

            </div>    

           </div>
        <?php } else{ ?>
            <div class="card not-found">
                <p>Product Not Found!</p>
                <a href="./index.php " class="btn btn-primary">Explore More</a>

            </div>


        <?php } ?>

    </div>





    <script src="script.js"></script>

</body>

</html>