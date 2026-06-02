<?php


//connect the dp.php

echo $_GET['id'];

require('dp.php');


if(isset($_GET['id'])){ 
    $id = $_GET['id']; 

    $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->bind_param("i",$id);
    $stmt->execute();
    $result = $stmt->get_result();
    $product = $result->fetch_assoc();

    echo '<pre>';
    var_dump($product);
    echo '</pre>';
}


if ($product && $product['image'] && file_exists('./uploads'.$product['image'])){
    unlink('./uploads/'.$product['image']);
}

//delete product data in the database 
    $stmt = $conn->prepare('DELETE FROM products WHERE id=?');
    $stmt->bind_param('i',$id);

    $stmt->execute();
    $stmt->close();


    //redirect to index.php
    header('Location: index.php');
    exit;
    


