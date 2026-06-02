<?php
    
    ///connect to dp.php


    // echo $_GET['id'];


    require('dp.php');

    if(isset($_GET['id'])){
        $id = $_GET['id'];


        $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->bind_param("i",$id);
        $stmt->execute();
        $result = $stmt->get_result();
        $product = $result->fetch_assoc();

        // echo '<pre>';
        // var_dump($product);
        // echo '</pre>';
    }


    ///fetch the product using the id


    ///update the product data on post request
    if($_SERVER['REQUEST_METHOD'] === 'POST'){
        $id = $_GET['id'];
        $name = $_POST['name'];
        $description = $_POST['description'];
        $price = $_POST['price'];
        $quantity = $_POST['quantity'];

        $fileName = $_POST['current_image'];


        if($id && $name && $price && $quantity){
            //Handle image upload 

            if(isset($_FILES['image']) && $_FILES['image']['name']){ // if image upload 

                $uploadDir ='uploads/';

                //check if there's an uploads folder and make one if not 
                if(!is_dir($uploadDir)){
                    mkdir($uploadDir);
                }

                $fileName = $_FILES ['image']['name'];
                $uploadsPath = $uploadDir. $fileName; //uploads/product.jpg, uploads/product23.jpg

                $allowedTypes = ['jpg', 'png', 'jpeg', 'gif'];
                $fileExt = pathinfo($_FILES['image']['name'],PATHINFO_EXTENSION); //JPG. MP3. mp3

                if(in_array(strtolower($fileExt), $allowedTypes)){
                    move_uploaded_file($_FILES['image']['tmp_name'],$uploadsPath); //upload to storage

                }
                else{
                    //message file type is invalid
                }


            }
            
            //update the database
            $stmt = $conn->prepare('UPDATE products SET name=?, description=?, price=?, quantity=?, image=? WHERE id =?');
            $stmt->bind_param('ssiisi',$name, $description, $price, $quantity,$fileName ,$id);
            if( $stmt->execute()){

                //redirect to index.php
                header('Location: index.php');
                exit;
            }
        
        }
    }




?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="container">
        <header>
            <h1>Add New Product</h1>
            <a  class="btn btn-gray" href="./index.php">Back to list</a>
        </header>


        <div class="card">
            <form action="" enctype="multipart/form-data" method='post'>
                <div class="form-group">
                    <label for="">Product Name*</label>
                    <input type="text" name="name" id="name" value="<?php echo $product['name'] ?>">
                </div>
                <div class="form-group">
                    <label for="">Product Image</label>
                    <img class="edit-image" src="./uploads/<?php echo $product['image']?>" alt="">
                    <input type="file" name="image" id="image">

                    <input type= "hidden" name="current_image"  value="<?php echo $product['image']  ?>">
                    <span>Leave empty to keep current image</span>
                </div>
                <div class="form-group">
                    <label for="">Description</label>
                    <textarea name="description" id="Description"><?php echo $product['description']?></textarea>
                </div>
                <div class="form-group">
                    <label for="">Price*</label>
                    <input type="number" value="<?php echo $product['price']?>" id="price" name="price">
                </div>
                <div class="form-group">
                    <label for="">Quantity*</label>
                    <input type="number" value="<?php echo $product['quantity']?>" name="quantity" id="quantity">
                </div>

                <button type="submit" class="btn btn-warning">Update product</button>
            </form>
        </div>


    </div>





<script src="script.js"></script>
    
</body>
</html>