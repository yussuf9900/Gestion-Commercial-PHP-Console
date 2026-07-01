<?php
function obtenirClientsSansCommandes(array $clients, array $commandes): array {
    $clientsAvecCommandes = [];
    foreach ($commandes as $commande) {
        $clientsAvecCommandes[] = $commande['client'];
    }
    $clientsSansCommandes = [];
    foreach ($clients as $index => $client) {
        if (!in_array($index, $clientsAvecCommandes)) {
            $clientsSansCommandes[$index] = $client;
        }
    }
    return $clientsSansCommandes;
}
