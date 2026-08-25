<?php
require_once __DIR__ . '/../utils/Validation.php';

class GAB {
    private $id;
    private $adresse_ip;
    private $nom_gab;
    private $Description;
    private $numero_dossierATM;
    private $statut_gab;
    private $raison_hs;
    private $last_update;
    private $latitude;
    private $longitude;

    public function __construct( $adresse_ip, $nom_gab, $Description, $numero_dossierATM , $latitude, $longitude , $statut_gab = "Operationnel", $raison_hs = null ) { 
        $this->adresse_ip = $adresse_ip;
        $this->nom_gab = $nom_gab;
        $this->Description = $Description;
        $this->numero_dossierATM = $numero_dossierATM;
        $this->statut_gab = $statut_gab;
        $this->raison_hs = $raison_hs;
        $this->latitude = $latitude;
        $this->longitude = $longitude;
        
    }

    public function getId() {
        return $this->id;
    }
    public function getAdresseIp() {
        return $this->adresse_ip;
    }
    public function getNomGab() {
        return $this->nom_gab;
    }
    public function getDescription() {
        return $this->Description;
    }
    public function getNumeroDossierATM() {
        return $this->numero_dossierATM;
    }
    public function getStatutGab() {
        return $this->statut_gab;
    }
    public function getRaisonHS() {
        return $this->raison_hs;
    }
    public function getLastUpdate() {
        return $this->last_update;
    }
    public function getLatitude() {
        return $this->latitude;
    }
    public function getLongitude() {
        return $this->longitude;
    }

    public function setNomGab($nom_gab){
        if (estVide($nom_gab)) {
            throw new Exception("Le nom du GAB ne peut pas être vide.");
        }else{
        $this->nom_gab = $nom_gab;
        }
    }
    public function setStatutGab($statut_gab){
        $this->statut_gab = $statut_gab;
    }
    public function setRaisonHS($raison_hs){
        $this->raison_hs = $raison_hs;
    }
    public function setLatitude($latitude){
        if (estVide($latitude) || !estLatitudeValide($latitude)) {
            throw new Exception("Latitude invalide ou vide. veuillez saisir une latitude valide.");
        }else{
            $this->latitude = $latitude;
        }
    }
    public function setLongitude($longitude){
        if (estVide($longitude) || !estLongitudeValide($longitude)) {
            throw new Exception("Longitude invalide ou vide. veuillez saisir une longitude valide.");
        }else{
            $this->longitude = $longitude;
        }
    }
    public function setDescription($Description){
        if (estVide($Description)) {
            throw new Exception("La description du GAB ne peut pas être vide.");
        }else{
            $this->Description = $Description;
        }
    }
    public function setNumeroDossierATM($numero_dossierATM){
        if (estVide($numero_dossierATM)) {
            throw new Exception("Le numéro de dossier ATM ne peut pas être vide.");
        }else{
            $this->numero_dossierATM = $numero_dossierATM;
        }
    }
    public function setAdresseIp($adresse_ip){
        if (!estAdresseIpValide($adresse_ip) || estVide($adresse_ip)) {
            throw new Exception("L'adresse IP n'est pas valide.");
        }else{
        $this->adresse_ip = $adresse_ip;
        }
    }



public function verifierStatut($cheminJournal) {
    $resultat = shell_exec("ping ". $this->adresse_ip);
    if (str_contains($resultat, "Délais d'attente" )) {
        $this->statut_gab = "Hors Service";
        $this->raison_hs = "Problème de connectivité réseau";
   return ;
    }

    $lignes = file($cheminJournal);      // toutes les lignes dans un tableau
    $lignes = array_reverse($lignes);    // de la plus récente à la plus ancienne

    $totalBillets = 0;
    foreach ($lignes as $ligne) {
        if (str_starts_with(trim($ligne), 'REMAINING')) {
            $nombres = preg_split('/\s+/', trim($ligne));
            array_shift($nombres);                         // retire le mot "REMAINING"
            $totalBillets = array_sum($nombres);
            break;                                        // stop à la première (= la plus récente)
        }
    }
    
    if ($totalBillets == 0) {
        $this->statut_gab = "Hors Service";
        $this->raison_hs  = "Cash insuffisant";
        return;
    }

    $lignes = array_reverse($lignes);   // retour à l'ordre chronologique

    $attenteAtr = false;
    foreach ($lignes as $ligne) {
        $l = trim($ligne);
        if (str_contains($l, 'CARD INSERTED')) {
            $attenteAtr = true;
        } elseif (str_contains($l, 'ATR RECEIVED') || str_contains($l, 'CARD INITIALISE')) {
            $attenteAtr = false;

        } elseif (str_contains($l, 'TRANSACTION START') && $attenteAtr) {
            break;   // nouvelle transaction sans lecture de la carte précédente
        }
    }

    if ($attenteAtr) {
        $this->statut_gab = "Hors Service";
        $this->raison_hs  = "Lecteur carte en panne";
        return;
    }
    $this->statut_gab = "Operationnel";

}
}
