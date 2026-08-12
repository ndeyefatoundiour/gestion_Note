<?php
require_once dirname (__DIR__)."/model/classeModel.php";
require_once dirname (__DIR__)."/model/matiereModel.php";
require_once dirname (__DIR__)."/model/periodeModel.php";
require_once dirname (__DIR__)."/model/evaluationModel.php";
require_once dirname (__DIR__)."/model/matiereClasseModel.php";

function afficherForm() : void {

    $classes=getAllClasse();
    $matieres=getAllMatiere();
    $periodes=getAllPeriode();

    require_once dirname(__DIR__)."/view/saisie-des-notes.html.php";
}


function validerFilter() : void {

    if($_SERVER["REQUEST_METHOD"]==="POST"){

        $classe_id=$_POST['classe'];


        $matiere_id=$_POST['matiere'];
        $periode_id=$_POST['periode'];

        $matiereClasse_id = getMatiereClasse( $id_classe,  $id_matiere);

        $evaluations=getNotesTableau( $id_classe,  $matiereClasse_id,  $id_periode);

       
    }
    header("Location: http://localhost:9000/afficher/Form");
}


function enregistreNotes() : void {
   header("Location: http://localhost:9000/afficher/Form");
    exit(); 

}