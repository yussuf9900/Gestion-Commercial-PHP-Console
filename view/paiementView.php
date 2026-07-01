<?php
function listerPaiements(array $paiements): void {
    foreach ($paiements as $p) {
        echo "Paiement Réf: {$p['reference']} | Date: {$p['date']} | Facture Réf: {$p['facture']['reference']}\n";
    }
}
