<?php


///connect dp
require('dp.php');




// echo '<pre>';
// var_dump($product);
// echo '</pre>';

if($_SERVER['REQUEST_METHOD'] ==='POST'){
    
    //store post variable
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];
    // $image = $_POST['image'];


    // echo '<pre>';
    // var_dump($_FILE);
    // echo '</pre>';

//    <br></br>


    
    //check if name, price and quantity are provided before inserting to database
    if($name && $price && $quantity){


        //Handle image upload
        if(isset($_FILES['image'])){  // if image upload

            $uploadDir = 'uploads/';

            //check if there an uploads folder and make one if not 
            if(!is_dir($uploadDir)){
                mkdir($uploadDir);
            }

            $fileName =$_FILES['image']['name'];
            $uploadPath = $uploadDir. $fileName;  //uploads/product.jpg

            //checking the type of image uploaded
            $allowedTypes = ['jpg', 'png', 'jpeg', 'gif'];
            $fileExt = pathinfo ($_FILES['image']['name'], PATHINFO_EXTENSION);  //.jpg


         
            if(in_array(strtolower($fileExt), $allowedTypes)){
                move_uploaded_file($_FILES['image']['tmp_name'], $uploadPath); // upload to storage
            }

            else{
                //message file type is invalid
            }
        }
        
        
        //prepare query 
        $stmt = $conn->prepare("INSERT INTO products (name, description, price, quantity, image) VALUES (?,?,?,?,?)");
        $stmt->bind_param("ssiis", $name,$description,$price,$quantity,$fileName);
        // $stmt->execute();
    
        // $stmt->close();


        if($stmt->execute()){
            //redirect to index.php
            header('Location: index.php');
            exit;

        }else{

        }
    
     
    }
    else{
        //action
    }



}


?>





<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Product</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="container">
        <header>
            <h1>Add New Product</h1>
            <a  class="btn btn-gray" href="./index.html">Back to list</a>
        </header>


        <div class="card">
            <form action="" enctype="multipart/form-data" method="post">
                <div class="form-group">
                    <label for="">Product Name*</label>
                    <input type="text" id="name" name="name">
                </div>
                <div class="form-group">
                    <label for="">Product Image</label>
                    <input type="file" id="image" name="image">
                </div>
                <div class="form-group">
                    <label for="">Description</label>
                    <textarea name="description" id="Description"></textarea>
                </div>
                <div class="form-group">
                    <label for="">Price*</label>
                    <input type="number" id="price" name="price">
                </div>
                <div class="form-group">
                    <label for="">Quantity*</label>
                    <input type="number" id="quantity" name="quantity">
                </div>

                <button type="submit" class="btn btn-primary">create product</button>
            </form>
        </div>


    </div>





<script src="script.js"></script>
    
</body>
</html>