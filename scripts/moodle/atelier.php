<?php
// Atelier déclaré. La boucle locale (validation_locale.php) ne prouve ni l'isolation ni l'absence
// de données réelles. Un assouplissement réservé à l'atelier exige donc l'option --atelier ET le
// fichier de déclaration déposé par la personne responsable de l'instance à la racine du dataroot.
const MCB_DECLARATION_ATELIER = 'concepteur-cours-moodle-atelier.txt';

/** Vrai si l'atelier est demandé et déclaré ; refus explicite s'il est demandé sans déclaration. */
function mcb_atelier(array $opts): bool {
    global $CFG;
    if (!array_key_exists('atelier', $opts)) { return false; }
    $racine = (string)($CFG->dataroot ?? '');
    $fichier = rtrim($racine, '/\\') . DIRECTORY_SEPARATOR . MCB_DECLARATION_ATELIER;
    if ($racine === '' || !is_file($fichier) || is_link($fichier)) {
        fwrite(STDERR, "Atelier non déclaré : la personne responsable de l'instance doit déposer "
            . MCB_DECLARATION_ATELIER . " à la racine de son dataroot.\n");
        exit(2);
    }
    return true;
}
