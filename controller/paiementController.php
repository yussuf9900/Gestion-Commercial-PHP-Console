<?php
function savePaiement() {
    global $commandes, $paiements;
    $cmdIndex = (int)saisie("Entrez l'index de la commande à payer : ");
    if (!isset($commandes[$cmdIndex])) {
        echo "Commande introuvable.\n";
        return;
    }
    if ($commandes[$cmdIndex]['etat'] === 'PAYER') {
        echo "Cette commande est déjà réglée.\n";
        return;
    }
    $ref = genererReferencePaiement($paiements);
    $commandes[$cmdIndex]['etat'] = 'PAYER';
    $commandes[$cmdIndex]['paiement'] = $ref;
    
    $paiements[] = [
        'date' => date('d/m/Y'),
        'reference' => $ref,
        'facture' => [
            'date' => date('d/m/Y'),
            'reference' => count($paiements) + 1
        ]
    ];
    echo "Paiement enregistré avec succès. Réf: " . $ref . "\n";
}

function listerPaiementsController(): void {
    global $paiements;
    listerPaiements($paiements);
}
