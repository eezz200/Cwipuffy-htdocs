<?php

$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "cwipuffy";


$conn = new mysqli(
    $servername,
    $username,
    $password,
    $dbname
);


if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}


$conn->set_charset("utf8mb4");


// =========================
// SEARCH
// =========================

$search = trim(
    $_GET["search"] ?? ""
);


if ($search !== "") {

    $keyword = "%" . $search . "%";

    $stmt = $conn->prepare(
        "SELECT
            id,
            nama,
            pesanan,
            alamat,
            req,
            jumlah,
            total,
            created_at
         FROM cust
         WHERE
            nama LIKE ?
            OR pesanan LIKE ?
            OR alamat LIKE ?
         ORDER BY id DESC"
    );

    $stmt->bind_param(
        "sss",
        $keyword,
        $keyword,
        $keyword
    );

    $stmt->execute();

    $result = $stmt->get_result();

} else {

    $result = $conn->query(
        "SELECT
            id,
            nama,
            pesanan,
            alamat,
            req,
            jumlah,
            total,
            created_at
         FROM cust
         ORDER BY id DESC"
    );

}


// =========================
// STATISTICS
// =========================

$countResult = $conn->query(
    "SELECT
        COUNT(*) AS total_orders,
        COALESCE(SUM(jumlah), 0) AS total_items,
        COALESCE(SUM(total), 0) AS total_revenue
     FROM cust"
);

$stats = $countResult->fetch_assoc();

?>

<!DOCTYPE html>

<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Customers — Cwipuffy</title>

    <link
        rel="stylesheet"
        href="table.css"
    >

</head>


<body>


    <main class="admin-container">


        <!-- =========================
             HEADER
        ========================== -->

        <header class="page-header">

            <div>

                <a
                    href="home.html"
                    class="back-link"
                >
                    ← Back to Home
                </a>

                <p class="eyebrow">
                    CWIPUFFY ADMIN
                </p>

                <h1>
                    Customer Orders
                </h1>

            </div>

            <a
                href="order.php"
                class="new-order"
            >
                + New Order
            </a>

        </header>


        <!-- =========================
             STATISTICS
        ========================== -->

        <section class="stats-grid">

            <div class="stat-card">

                <span>
                    Total Orders
                </span>

                <strong>
                    <?= number_format(
                        $stats["total_orders"]
                    ) ?>
                </strong>

            </div>


            <div class="stat-card">

                <span>
                    Items Sold
                </span>

                <strong>
                    <?= number_format(
                        $stats["total_items"]
                    ) ?>
                </strong>

            </div>


            <div class="stat-card">

                <span>
                    Revenue
                </span>

                <strong>
                    Rp<?= number_format(
                        $stats["total_revenue"],
                        0,
                        ",",
                        "."
                    ) ?>
                </strong>

            </div>

        </section>


        <!-- =========================
             SEARCH
        ========================== -->

        <section class="table-card">

            <form
                action=""
                method="GET"
                class="search-form"
            >

                <input
                    type="search"
                    name="search"
                    value="<?= htmlspecialchars($search) ?>"
                    placeholder="Search customer, menu, or address..."
                >

                <button type="submit">
                    Search
                </button>

                <?php if ($search !== ""): ?>

                    <a
                        href="table.php"
                        class="clear-button"
                    >
                        Clear
                    </a>

                <?php endif; ?>

            </form>


            <!-- =========================
                 TABLE
            ========================== -->

            <div class="table-wrapper">

                <table>

                    <thead>

                        <tr>

                            <th>ID</th>

                            <th>Customer</th>

                            <th>Order</th>

                            <th>Qty</th>

                            <th>Total</th>

                            <th>Address</th>

                            <th>Request</th>

                            <th>Date</th>

                        </tr>

                    </thead>


                    <tbody>

                    <?php if ($result && $result->num_rows > 0): ?>

                        <?php while ($row = $result->fetch_assoc()): ?>

                            <tr>

                                <td>
                                    #<?= (int) $row["id"] ?>
                                </td>

                                <td>
                                    <strong>
                                        <?= htmlspecialchars(
                                            $row["nama"]
                                        ) ?>
                                    </strong>
                                </td>

                                <td>
                                    <?= htmlspecialchars(
                                        $row["pesanan"]
                                    ) ?>
                                </td>

                                <td>
                                    <?= (int) $row["jumlah"] ?>
                                </td>

                                <td class="price">

                                    Rp<?= number_format(
                                        $row["total"],
                                        0,
                                        ",",
                                        "."
                                    ) ?>

                                </td>

                                <td>
                                    <?= htmlspecialchars(
                                        $row["alamat"]
                                    ) ?>
                                </td>

                                <td>

                                    <?php if (!empty($row["req"])): ?>

                                        <?= htmlspecialchars(
                                            $row["req"]
                                        ) ?>

                                    <?php else: ?>

                                        <span class="muted">
                                            —
                                        </span>

                                    <?php endif; ?>

                                </td>

                                <td>
                                    <?= date(
                                        "d/m/Y H:i",
                                        strtotime(
                                            $row["created_at"]
                                        )
                                    ) ?>
                                </td>

                            </tr>

                        <?php endwhile; ?>

                    <?php else: ?>

                        <tr>

                            <td
                                colspan="8"
                                class="empty"
                            >

                                <?php if ($search !== ""): ?>

                                    No orders found for
                                    "<strong><?= htmlspecialchars($search) ?></strong>".

                                <?php else: ?>

                                    No orders yet.

                                <?php endif; ?>

                            </td>

                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </section>


    </main>


</body>

</html>

<?php

$conn->close();

?>