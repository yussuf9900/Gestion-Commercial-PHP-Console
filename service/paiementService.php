<?php
function genererReferencePaiement(array $paiements): string {
    return "REF" . str_pad(count($paiements) + 1, 3, "0", STR_PAD_LEFT);
}
