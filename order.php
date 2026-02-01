<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "cwipuffy";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($_SERVER['REQUEST_METHOD'] == 'POST'){ 
    $nama = $_POST['nama'];
    $pesanan = $_POST['pesanan'];
    $alamat = $_POST['alamat'];

    $sql = "INSERT INTO cust (nama, pesanan, alamat) VALUES ('$nama', '$pesanan', '$alamat')";

    if ($conn->query($sql)){ 
        echo "Wait sweettie, i'll cook for you!"; 
    } else {
        echo $sql . "<br>" . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>order.site</title>
    <link rel="stylesheet" href="order.css">
</head>
<body>
    <div class="order">
        <div class="title">
            <h1>What's your favorite. . . </h1>
        </div>
        <form method="POST" action="">
            <div class="page">
                <div class="box">
                    <label for="nama">Name</label>
                    <input type="text" id="nama" name="nama" placeholder="Who are you" required>
                </div>

                <label for="pesanan">Order</label>
                <textarea id="pesanan" name="pesanan" placeholder="Choose your meal" required></textarea>

                <label for="alamat">Address</label>
                <textarea id="alamat" name="alamat" placeholder="Where your house" required></textarea>

                <input type="submit" value="Send">
            </div>
        </form>
    </div>
</body>
</html>
