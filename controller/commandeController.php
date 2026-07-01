<?php
function saveCommande() {
    global $commandes, $clients, $products;
    $clientIndex = (int)saisie("Entrez l'index du client : ");
    if (!isset($clients[$clientIndex])) {
        echo "Client non trouvé.\n";
        return;
    }
    $panier = [];
    do {
        $prodIndex = (int)saisie("Entrez l'index du produit : ");
        if (!isset($products[$prodIndex])) {
            echo "Produit non trouvé.\n";
            continue;
        }
        $qte = (int)saisie("Entrez la quantité : ");
        if ($qte <= 0 || $qte > $products[$prodIndex]['quantite']) {
            echo "Quantité insuffisante ou incorrecte.\n";
            continue;
        }
        $products[$prodIndex]['quantite'] -= $qte;
        $panier[] = ['quantite' => $qte, 'productIndex' => $prodIndex];
        $choix = saisie("Ajouter un autre produit ? (o/n) : ");
    } while ($choix === 'o');

    if (count($panier) > 0) {
        $montant = calculerMontant($panier, $products);
        $commandes[] = [
            'client' => $clientIndex,
            'date' => date('d/m/Y'),
            'montant' => $montant,
            'etat' => 'IMPAYER',
            'product' => $panier,
            'paiement' => null
        ];
        echo "Commande enregistrée avec succès. Montant total: " . $montant . "\n";
    }
}

function listerCommandesController(): void {
    global $commandes;
    listerCommandes($commandes);
}
