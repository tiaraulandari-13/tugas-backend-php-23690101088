<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = htmlspecialchars(trim($_POST['name']));
    $message = htmlspecialchars(trim($_POST['message']));

    if (strlen($name) < 3) {
        echo "<h3>Error</h3>";
        echo "Nama minimal 3 karakter.<br>";
        echo "<a href='index.php'>Kembali ke Form</a>";
        exit;
    }

    if (strlen($message) < 10) {
        echo "<h3>Error</h3>";
        echo "Pesan minimal 10 karakter.<br>";
        echo "<a href='index.php'>Kembali ke Form</a>";
        exit;
    }

    echo "<h2>Data Berhasil Dikirim</h2>";
    echo "Terima kasih <b>$name</b>, pesan Anda:<br>";
    echo "<i>$message</i>";
}
?>
