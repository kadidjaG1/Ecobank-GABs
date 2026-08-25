<?php

require_once 'models/Gab.php';
$gab = new GAB('127.0.0.1', 'GAB Test', 'test', '001', 14.5, -17.0);
$gab->verifierStatut('journal-vide.txt');
echo $gab->getStatutGab() . ' | ' . $gab->getRaisonHS();
// $gab->verifierStatut('20260810.journal.txt');
// echo $gab->getStatutGab() . ' | ' . $gab->getRaisonHS();