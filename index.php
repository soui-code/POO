<?php 

require 'formation.php';
//Creer un nouveau utlisateur
// $menbre1 = new Utilisateurs();
// $menbre1->initialiserNom("Yao");
// $menbre1->prenom="DAVID";
// // affiche le valeur
// $menbre1->recupereNom();
// echo '<br>';
// echo 'menbre1 prénom : '.$menbre1->prenom;
// echo '<br>';
$menbre = new Utilisateurs();
$menbre->initialiser("Coulibaly","Moussa",19, "Moussa@gmail.com");
$menbre->recupererInfoUsers();
//Faire appelle a une methode
// $menbre1->seConnecter();
// echo '<br>';
// $menbre1->seDeconnecter();

// $eleve = new note();
// echo '<br>';
// $eleve->moyenne();





 ?>