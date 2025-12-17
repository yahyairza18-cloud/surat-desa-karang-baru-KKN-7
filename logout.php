<?php
session_start();
session_destroy();
// Mengarahkan pengguna ke halaman beranda (index.html)
header("Location: index.html");
exit;
?>