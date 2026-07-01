<?php
require 'utils/functions.php';
require 'model/database.php';

require 'service/produitService.php';
require 'view/produitView.php';
require 'controller/produitController.php';

require 'service/clientService.php';
require 'view/clientView.php';
require 'controller/clientController.php';

require 'service/commandeService.php';
require 'view/commandeView.php';
require 'controller/commandeController.php';

require 'service/paiementService.php';
require 'view/paiementView.php';
require 'controller/paiementController.php';

function menu() {
    do {
        echo "\n=== MENU PRINCIPAL - GESTION COMMERCIALE ===\n";
        echo "1. Enregistrer un produit\n";
        echo "2. Archiver un produit\n";
        echo "3. Lister les produits (non archivés ou archivés)\n";
        echo "4. Enregistrer un client\n";
        echo "5. Lister les clients sans commandes\n";
        echo "6. Enregistrer une commande\n";
        echo "7. Lister les commandes\n";
        echo "8. Enregistrer un paiement\n";
        echo "9. Lister les paiements\n";
        echo "10. Quitter\n";
        $choix = saisie("Choisissez une option: ");
        echo "\n";

        switch ($choix) {
            case '1':
                saveProduct();
                break;
            case '2':
                archiverProduit();
                break;
            case '3':
                listerProduitsNonArchivesOrArchivesController();
                break;
            case '4':
                saveClient();
                break;
            case '5':
                listerClientsSansCommandesController();
                break;
            case '6':
                saveCommande();
                break;
            case '7':
                listerCommandesController();
                break;
            case '8':
                savePaiement();
                break;
            case '9':
                listerPaiementsController();
                break;
            case '10':
                echo "Au revoir !\n";
                break;
            default:
                echo "Option invalide.\n";
                break;
        }
    } while ($choix !== '10');
}

// Lancer le menu si exécuté depuis la CLI
if (php_sapi_name() === 'cli') {
    menu();
}
