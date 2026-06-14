<?php
require_once 'setup.php';

if (isset($_GET['id'])) {
    $id_hapus = $_GET['id'];
    foreach ($_SESSION['data_pasien'] as $key => $pasien) {
        if ($pasien['id'] === $id_hapus) {
            unset($_SESSION['data_pasien'][$key]);
            break;
        }
    }
    // Merapikan ulang index array
    $_SESSION['data_pasien'] = array_values($_SESSION['data_pasien']);
}

header("Location: index.php");
exit;