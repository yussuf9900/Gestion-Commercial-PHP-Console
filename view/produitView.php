<?php
function listerProduits(array $products) : void {
    foreach ($products as $product){
        echo "Référence: {$product["ref"]} | Libellé: {$product["libele"]} | Prix: {$product["prix"]} | Quantité: {$product["quantite"]}\n";
    }
}
