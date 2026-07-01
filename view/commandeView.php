<?php
function listerCommandes(array $commandes): void {
    foreach ($commandes as $index => $commande) {
        echo "Commande N°: $index | Date: {$commande['date']} | Montant: {$commande['montant']} | État: {$commande['etat']} | Paiement: {$commande['paiement']}\n";
    }
}
