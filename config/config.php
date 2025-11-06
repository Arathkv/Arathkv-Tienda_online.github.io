<?php

define("CLIENT_ID", "AdUZAJ5w8qqWnpibrGsBs6kvE6tQY_hrVlmIYAm0c2N9l_kRRs7lasL6jnHzIfnlELPwJ4_My7CKsHnC");
define("CURRENCY", "MXN");
define("KEY_TOKEN", "XCA.ret-902*");
define("MONEDA", "$");

session_start();

$num_cart = 0;
if (isset($_SESSION['carrito']['productos'])) {
    $num_cart = count($_SESSION['carrito']['productos']);
}

?>