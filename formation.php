<?php 
//Pour créer une classe il faut ecrire class suivie du nom de la class
class Utilisateurs {
	//pour creer un attribut il faut ecrire public ou private(ne peut pas etre utilise en dehors de la classe) suivi du nom de l'attribut
    private $nom;
    private $prenom;
    private $age;
    private $email;

    //Creer une methode 
    public function seConnecter(){
    	echo "Je suis connecter au site";
    }

    //Methode pour se deconnecter
    public function seDeconnecter(){
    	echo "Je suis deconnecter";
    }
    // initialiser un objet private
    public function initialiserNom($nom){
    	$this->nom = $nom;
    }
    //Pour recupere la valeur d'une objet private on doit passe par une methode public
    //this : object en cours
    public function recupereNom(){
    	echo  'Nom : '.$this->nom;
    }
    //Methode d'initialisation
    public function initialiser($nom,$prenom,$age,$email){
    	$this->nom = $nom;
    	$this->prenom = $prenom;
    	$this->age = $age;
    	$this->email = $email;
    }
    //Recupere tous les informations
    public function recupererInfoUsers(){
    	echo 'Nom : '.$this->nom;
    	echo '<br>';
    	echo 'prenom : '.$this->prenom;
    	echo '<br>';
    	echo 'age : '.$this->age;
    	echo '<br>';
    	echo 'email : '.$this->email;
    }
}

//Creer un objet
// $utlisateur1 = new Utilisateurs();
// $utlisateur1->nom='ISSOUF';
// $utlisateur1->prenom='OUATTARA';
// $utlisateur1->age=18;
// $utlisateur1->email="soui@gmail.com";
//Affiche les valeurs
// echo 'Ton nom est '.$utlisateur1->nom;
// echo'<br>';
// echo 'Ton prénom est '.$utlisateur1->prenom;
// echo'<br>';
// echo 'Ton age est '.$utlisateur1->age;
// echo'<br>';
// echo 'Ton email est '.$utlisateur1->email;

class note{
	public $intero;
	public $devoir;
	private $plus;
    //Creer un methode
    public function moyenne(){
    	echo "J' ai la moyenne 10 😊😊";
    }
}




 ?>