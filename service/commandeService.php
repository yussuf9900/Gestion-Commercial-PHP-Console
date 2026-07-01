<?php
function calculerMontant(array $panier, array $products): float {
    $total = 0;
    foreach ($panier as $item) {
        $indexProd = $item['productIndex'];
        $total += $products[$indexProd]['prix'] * $item['quantite'];
    }
    return $total;
}
