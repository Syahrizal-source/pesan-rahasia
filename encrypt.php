<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $message = $_POST['message'];
    
    // Fungsi untuk mengenkripsi pesan
    function encryptMessage($text) {
        $encrypted = '';
        for ($i = 0; $i < strlen($text); $i++) {
            $encrypted .= chr(ord($text[$i]) + 3); // Menggeser karakter
        }
        return $encrypted;
    }
    $encryptedMessage = encryptMessage($message);
    echo "<h1>Pesan Rahasia</h1>";
    echo "<p>Pesan yang dienkripsi: <strong>" . htmlspecialchars($encryptedMessage) . "</strong></p>";
    echo '<a href="index.html">Kembali</a>';
} else {
    echo "Tidak ada pesan yang diterima.";
}
?><?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $message = $_POST['message'];
    
    // Fungsi untuk mengenkripsi pesan
    function encryptMessage($text) {
        $encrypted = '';
        for ($i = 0; $i < strlen($text); $i++) {
            $encrypted .= chr(ord($text[$i]) + 3); // Menggeser karakter
        }
        return $encrypted;
    }
    $encryptedMessage = encryptMessage($message);
    echo "<h1>Pesan Rahasia</h1>";
    echo "<p>Pesan yang dienkripsi: <strong>" . htmlspecialchars($encryptedMessage) . "</strong></p>";
    echo '<a href="index.html">Kembali</a>';
} else {
    echo "Tidak ada pesan yang diterima.";
}
?>