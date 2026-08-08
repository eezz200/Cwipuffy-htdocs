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
// AMBIL DATA MENU
// =========================

$menuItems = [];

$menuQuery = $conn->query(
    "SELECT id, dessert, harga
     FROM menu
     ORDER BY id ASC"
);

if ($menuQuery) {

    while ($row = $menuQuery->fetch_assoc()) {
        $menuItems[] = $row;
    }

}


// =========================
// DEFAULT PRODUCT
// =========================

$selectedProduct = "";

if (isset($_GET['product'])) {
    $selectedProduct = trim($_GET['product']);
}


// =========================
// STATUS
// =========================

$success = "";
$error = "";


// =========================
// HANDLE ORDER
// =========================

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nama = trim($_POST["nama"] ?? "");
    $pesanan = trim($_POST["pesanan"] ?? "");
    $alamat = trim($_POST["alamat"] ?? "");
    $req = trim($_POST["req"] ?? "");

    $jumlah = (int) ($_POST["jumlah"] ?? 1);


    // Validasi
    if ($nama === "") {

        $error = "Nama wajib diisi.";

    } elseif ($pesanan === "") {

        $error = "Silakan pilih menu.";

    } elseif ($alamat === "") {

        $error = "Alamat wajib diisi.";

    } elseif ($jumlah < 1 || $jumlah > 100) {

        $error = "Jumlah pesanan tidak valid.";

    } else {

        // =========================
        // AMBIL HARGA MENU
        // =========================

        $stmt = $conn->prepare(
            "SELECT dessert, harga
             FROM menu
             WHERE dessert = ?
             LIMIT 1"
        );

        $stmt->bind_param("s", $pesanan);

        $stmt->execute();

        $result = $stmt->get_result();

        $product = $result->fetch_assoc();

        $stmt->close();


        if (!$product) {

            $error = "Menu yang dipilih tidak tersedia.";

        } else {

            $harga = (float) $product["harga"];

            $total = $harga * $jumlah;


            // =========================
            // SIMPAN ORDER
            // =========================

            $stmt = $conn->prepare(
                "INSERT INTO cust
                (nama, pesanan, alamat, req, jumlah, total)
                VALUES (?, ?, ?, ?, ?, ?)"
            );

            $stmt->bind_param(
                "ssssid",
                $nama,
                $pesanan,
                $alamat,
                $req,
                $jumlah,
                $total
            );


            if ($stmt->execute()) {

                $success =
                    "Order berhasil dibuat! " .
                    "Terima kasih, " .
                    htmlspecialchars($nama) .
                    " 💗";

                // Reset form
                $selectedProduct = "";

            } else {

                $error =
                    "Order gagal disimpan. Silakan coba lagi.";

            }

            $stmt->close();

        }

    }

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Order — Cwipuffy</title>

    <link rel="stylesheet" href="order.css">

</head>


<body>

    <main class="order-page">

        <div class="order-card">


            <!-- =========================
                 HEADER
            ========================== -->

            <div class="order-header">

                <a
                    href="home.html"
                    class="back-link"
                >
                    ← Back to Home
                </a>

                <p class="eyebrow">
                    CWIPUFFY ORDER
                </p>

                <h1>
                    What's your favorite?
                </h1>

                <p>
                    Fill in the details below and
                    we'll prepare your favorite bite.
                </p>

            </div>


            <!-- =========================
                 MESSAGE
            ========================== -->

            <?php if ($success !== ""): ?>

                <div class="message success">
                    <?= $success ?>
                </div>

            <?php endif; ?>


            <?php if ($error !== ""): ?>

                <div class="message error">
                    <?= htmlspecialchars($error) ?>
                </div>

            <?php endif; ?>


            <!-- =========================
                 FORM
            ========================== -->

            <form
                method="POST"
                action=""
                class="order-form"
            >


                <!-- NAME -->

                <div class="form-group">

                    <label for="nama">
                        Name
                    </label>

                    <input
                        type="text"
                        id="nama"
                        name="nama"
                        placeholder="Your name"
                        maxlength="100"
                        required
                    >

                </div>


                <!-- PRODUCT -->

                <div class="form-group">

                    <label for="pesanan">
                        Choose your menu
                    </label>

                    <select
                        id="pesanan"
                        name="pesanan"
                        required
                    >

                        <option value="">
                            -- Select Menu --
                        </option>

                        <?php foreach ($menuItems as $item): ?>

                            <option
                                value="<?= htmlspecialchars($item['dessert']) ?>"
                                data-price="<?= htmlspecialchars($item['harga']) ?>"
                                <?= $selectedProduct === $item['dessert'] ? 'selected' : '' ?>
                            >

                                <?= htmlspecialchars($item['dessert']) ?>

                                —
                                Rp<?= number_format(
                                    $item['harga'],
                                    0,
                                    ',',
                                    '.'
                                ) ?>

                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>


                <!-- QUANTITY -->

                <div class="form-group">

                    <label for="jumlah">
                        Quantity
                    </label>

                    <div class="quantity-control">

                        <button
                            type="button"
                            id="minusBtn"
                            class="quantity-button"
                        >
                            −
                        </button>

                        <input
                            type="number"
                            id="jumlah"
                            name="jumlah"
                            value="1"
                            min="1"
                            max="100"
                            required
                        >

                        <button
                            type="button"
                            id="plusBtn"
                            class="quantity-button"
                        >
                            +
                        </button>

                    </div>

                </div>


                <!-- TOTAL -->

                <div class="total-box">

                    <span>
                        Estimated Total
                    </span>

                    <strong id="totalPrice">
                        Rp0
                    </strong>

                </div>


                <!-- ADDRESS -->

                <div class="form-group">

                    <label for="alamat">
                        Address
                    </label>

                    <textarea
                        id="alamat"
                        name="alamat"
                        rows="4"
                        maxlength="255"
                        placeholder="Where should we deliver your order?"
                        required
                    ></textarea>

                </div>


                <!-- REQUEST -->

                <div class="form-group">

                    <label for="req">
                        Special Request
                        <span>(optional)</span>
                    </label>

                    <textarea
                        id="req"
                        name="req"
                        rows="3"
                        maxlength="255"
                        placeholder="Extra sauce, less sweet, etc."
                    ></textarea>

                </div>


                <!-- SUBMIT -->

                <button
                    type="submit"
                    class="submit-button"
                >
                    Place My Order
                </button>

            </form>


        </div>

    </main>


    <!-- =========================
         JAVASCRIPT
    ========================== -->

    <script>

        const productSelect =
            document.getElementById("pesanan");

        const quantityInput =
            document.getElementById("jumlah");

        const totalPrice =
            document.getElementById("totalPrice");

        const minusBtn =
            document.getElementById("minusBtn");

        const plusBtn =
            document.getElementById("plusBtn");


        function updateTotal() {

            const selected =
                productSelect.options[
                    productSelect.selectedIndex
                ];

            const price =
                Number(
                    selected.dataset.price || 0
                );

            const quantity =
                Number(quantityInput.value || 1);

            const total =
                price * quantity;


            totalPrice.textContent =
                new Intl.NumberFormat(
                    "id-ID",
                    {
                        style: "currency",
                        currency: "IDR",
                        maximumFractionDigits: 0
                    }
                ).format(total);

        }


        productSelect.addEventListener(
            "change",
            updateTotal
        );


        quantityInput.addEventListener(
            "input",
            updateTotal
        );


        minusBtn.addEventListener(
            "click",
            function () {

                let value =
                    Number(quantityInput.value);

                if (value > 1) {
                    value--;
                }

                quantityInput.value = value;

                updateTotal();

            }
        );


        plusBtn.addEventListener(
            "click",
            function () {

                let value =
                    Number(quantityInput.value);

                if (value < 100) {
                    value++;
                }

                quantityInput.value = value;

                updateTotal();

            }
        );


        updateTotal();

    </script>

</body>

</html>

<?php

$conn->close();

?>