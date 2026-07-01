<?php
function saveProduct(){
    global $products;
    do {
        $errors = [];
        $libelle = saisie("Entrez le libellé: ");
        required($libelle,$errors,"Le libellé est obligatoire");
        unique($products,$libelle,$errors,"Ce libellé existe déjà");
        
        $prix = saisie("Entrez le prix: ");
        required($prix,$errors,"Le prix est obligatoire", "prix");
        positive($prix,$errors,"Le prix doit être positif", "prix");
        
        $quantite = saisie("Entrez la quantité: ");
        required($quantite,$errors,"La quantité est obligatoire", "quantite");
        positive($quantite,$errors,"La quantité doit être positive", "quantite");
        
        showError($errors);
    } while (count($errors)!= 0);
    
    $newProduct=[
        "ref"=>genererReference($products),
        "libele" => $libelle,
        "prix" => $prix,
        "quantite" => $quantite
    ];
    $products[] = $newProduct;
}

function archiverProduit(): void {
    global $productsArchived , $products;
    $value = saisie("Veuillez renseigner le libellé \n");
    $indexArchived = getProductByLibele($products, $value);
    if ($indexArchived !== -1){
        $productArchived = supprimerProduit($indexArchived, $products);
        $productsArchived[] = $productArchived;
    } else {
        echo "Produit non trouvé\n";
    }
}

function listerProduitsNonArchivesOrArchivesController() {
    global $products, $productsArchived;
    $choix = saisie("Voulez-vous lister les produits (1: Non-archivés, 2: Archivés) ? : ");
    if ($choix === '2') {
        echo "--- Produits Archivés ---\n";
        listerProduits($productsArchived);
    } else {
        echo "--- Produits Non-Archivés ---\n";
        listerProduits($products);
    }
}
