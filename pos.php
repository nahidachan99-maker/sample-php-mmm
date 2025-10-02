<?php
// Configure Server
$servername = "localhost";
$username = "root";
$password = "";
$database = "mayheang";

// Create connection 
$connection = new  mysqli($servername, $username, $password, $database);

// Check connection
if (!$connection) {
    // die("Connection failed: ", $connection->connect_error);
    echo "Connnection failed";
}

// showing data from db Select All
$select = "select * from `items`";
$result = $connection->query($select);

// Process form submission
if (isset($_POST['addcart'])) {
    $item_id = intval($_POST['item_id']);
    $price = floatval($_POST['price']);
    $qty = intval($_POST['qty']);
    $total = $price * $qty;
    $status = 1;

    $stmt = $connection->prepare("INSERT INTO cart(item_id, price, qty, amount, status) VALUES(?,?,?,?,?)");
    $stmt->bind_param("iiidi", $item_id, $price, $qty, $total, $status);

    if ($stmt->execute()) {
        echo "<script>window.location.href='pos.php'</script>";
        exit();
    } else {
        error_log("Database error: " . $stmt->error);
    }
    $stmt->close();
}

// Fetch cart items
$cart_sql = "SELECT c.id, c.item_id, c.price, c.qty, c.total as total FROM cart c JOIN items i ON c.item_id WHERE status=1";
$cart_result = $connection->query($cart_sql);
$cart_total = 0;
if (!$cart_result) {
    error_log("Cart query failed: " . $connection->error);
    $cart_result = [];
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>POS SYSTEM</title>
    <link rel="stylesheet" href="../assets/bootstrap-5.3.3-dist/bootstrap-5.3.3-dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/fontawesome-free-6.7.2/fontawesome-free-6.7.2-web/css/all.min.css">
    <link rel="stylesheet" href="../styles/style.css">
</head>

<body>

    <div class="container-fluid text-white">
        <div class="row align-items-center logo-bar">
            <div class="col-lg-1 col-sm-2 col-md-5">
                <i class="fa-brands fa-amazon fa-8x"></i>
            </div>
            <div class="col-lg-2 col-sm-4 col-md-5">
                <h1>Amazon</h1>
            </div>
            <div class="col-lg-9 col-sm-6 col-md-2"></div>
        </div>
    </div>

    <nav class="navbar navbar-expand-sm navbar-dark navbar-menu">
        <div class="container-fluid">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a href="home.php" class="nav-link">Home</a>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link active" aria-current="page">POS</a>
                </li>
                <li class="nav-item">
                    <a href="item.php" class="nav-link ">Item</a>
                </li>
                <li class="nav-item">
                    <a href="report.php" class="nav-link">Report</a>
                </li>
                <li class="nav-item">
                    <a href="user.php" class="nav-link">User</a>
                </li>
            </ul>
            <ul class="navbar-nav mx-auto">
                <!-- option select to filter category -->
                <li class="nav-item">
                    <span>
                        <select name="category" id="category">
                        <option value="" selected></option>
                        <option value="Bag">Bag</option>
                        <option value="Book">Book</option>
                        <option value="Accessory">Accessory</option>
                        </select>
                    </span>
                </li>
            </ul>
            <ul class="navbar-nav ms-auto ">
                <li class="nav-item btn btn-sm logout-btn">
                    <a href="login.php" class="nav-link ">Logout</a>
                </li>
            </ul>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-9 col-sm-9 col-md-9 vh-100 ">
                <!-- left side -->
                <div class="row my-3 d-flex">
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <div class="col-lg-3 col-md-4 col-sm-6 mb-3">
                            <div class="card shadow-lg shadow-md shadow-sm">
                                <div class="card-header text-center">
                                    <h3 class="text-truncate"><?= $row['name'] ?></h3>
                                </div>
                                <div class="card-body text-center">
                                    <img src="../img/<?= $row['photo'] ?>" alt="<?= $row['description'] ?>" srcset="" class="img-fluid card-img">
                                </div>
                                <div class="card-footer">
                                    <h5>Price: <?= $row['price'] ?>$</h5>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
                <!-- end of left side -->
            </div>
            <div class="col-lg-3 col-sm-3 col-md-3 sidebar">
                <!-- right side -->
                <?php
                $sql = "SELECT * FROM cart WHERE status=1";
                $result = $connection->query($sql);
                $total = 0;
                ?>
                <h3 class="text-center p-3 text-white">POS System</h3>
                <table class="table table-bordered">
                    <tr>
                        <th>Item_Name</th>
                        <th>Price</th>
                        <th>QTY</th>
                        <th>Total</th>
                        <th>Action</th>
                    </tr>
                    <?php while ($row = $result->fetch_assoc()) {
                        $total += $row['total'];
                    ?>
                        <tr>
                            <td><?php echo $row['item_name'] ?></td>
                            <td><?php echo $row['price'] ?></td>
                            <td><?php echo $row['qty'] ?></td>
                            <td><?php echo $row['total'] ?></td>
                            <td><a href="delete_cart.php?id=<?php echo $row['id'] ?>" class="btn btn-danger btn-sm">
                                    <i class="fa-solid fa-trash"></i>
                                </a></td>
                        </tr>
                    <?php
                    }
                    ?>
                    <tr>
                        <td colspan="3" class="text-center">Total</td>
                        <td colspan="2"><?php echo $total ?></td>
                    </tr>
                </table>
                <div class="d-flex justify-content-center">
                    <button class="btn btn-primary m-2">Payment</button>
                    <button class="btn btn-danger m-2">Cancel</button>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12 col-sm-12 col-md-12 p-5 footer">
                <h1>My footer</h1>
            </div>
        </div>
    </div>
    <script src="../assets/bootstrap-5.3.3-dist/bootstrap-5.3.3-dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/fontawesome-free-6.7.2/fontawesome-free-6.7.2-web/js/all.min.js"></script>
</body>

</html>