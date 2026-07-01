<?php
function showError(array $errors){
    foreach($errors as $errorField){
        foreach($errorField as $error)
            echo "$error \n";
    }
}

function saisie(string $message):string{
    return readline($message);
}

function required(string $value,array &$errors,string $errorRequired, string $fieledName="libele"):void{
   if(empty($value)){
        $errors[$fieledName]['required'] = $errorRequired;
   }
}

function unique(array $datas,string $value,array &$errors,string $errorUnique,string $key='libele'):void{
    foreach ($datas as $data) {
        if ($data[$key] === $value) {
            $errors[$key]['unique'] = $errorUnique;
        }
    }
}

function positive(mixed $value, array &$errors, string $errorPositive, string $fieldName): void {
    if (!is_numeric($value) || $value <= 0) {
        $errors[$fieldName]['positive'] = $errorPositive;
    }
}
