<?php

require('dp.php');
$stmt = $conn->query('SELECT * FROM products');


// while ($products = $stmt->fetch_assoc()){
//     echo '<pre>'
//     var_dump($products);
//     echo '</pre>'
// }





?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Management App</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="container">
        <header>
            <h1>Products</h1>
            <a  class="btn btn-primary" href="./Create.php">Add New Product</a>
        </header>


        <div class="card">
            <table>
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Description</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Actions</th>

                    </tr>
                </thead>
                <tbody>
                    <?php while ($product = $stmt->fetch_assoc()) {  ///opening while loop ?>
                        <tr>
                            <td><img class="product-img" src="./uploads/<?php echo $product['image'] ?>" alt=""></td>
                            <td><?php echo $product['name'] ?></td>
                            <td><?php echo $product['description'] ?></td>
                            <td><?php echo '$'. $product['price'] ?></td>
                            <!-- <td>$<?php echo $product['price'] ?></td> -->
                            <td><?php echo $product['quantity'] ?></td>
                            <td>
                                <a  class="btn btn-primary" href="./view.php?id=<?php echo $product['id'] ?>">View</a>
                                <a  class="btn btn-warning" href="./edit.php?id=<?php echo $product['id'] ?>">Edit</a>
                                <a  class="btn btn-danger" onclick="return confirm('Are You Sure You Want To Delete This Product?');" href="./delete.php?id=<?php echo $product['id'] ?>">Delete</a>
                            </td>
                        </tr>
                    <?php } ///opening while loop ?>

                </tbody>
            </table>

        </div>


    </div>





<script src="script.js"></script>
    
</body>
</html>