<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "cwipuffy";

$conn = new mysqli($servername, $username, $password, $dbname);

$search = '';
if (isset($_GET['search'])){
    $search = $_GET['search'];
}

$sql = "SELECT * FROM cust WHERE nama LIKE '%$search%' OR pesanan LIKE '%$search%'";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>table.site</title>
    <link rel="stylesheet" href="table.css">
</head>
<body>
    <div class="table-title">
        <h1>Customer</h1>
    </div>

    <form action="" method="GET">
        <input type="text" id="search" name="search" value="<?php echo htmlspecialchars($search);?>" placeholder="Cari data">
        <button type="submit">Search</button>
    </form>

    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Order</th>
            <th>Address</th>
        </tr>

        <?php
        if ($result->num_rows > 0){ //cek apakah baris lebih dari nol
            while ($row = $result->fetch_assoc()){ //cek baris untuk ambil hasil dari array asosiatif
                echo "<tr>
                        <td>" . $row['id'] . "</td>
                        <td>" . $row['nama'] . "</td>
                        <td>" . $row['pesanan'] . "</td>
                        <td>" . $row['alamat'] . "</td>";
            }
        }

        $conn->close(); 
        ?>
    </table>
</body>
</html>
