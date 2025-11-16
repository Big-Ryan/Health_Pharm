<?php 

include("connexionDB.php");



if(isset($_POST["envoyer"])){
    $nom = $_POST["nom"];
    $adresse = $_POST["adresse"];
    $email = $_POST["email"];
    $telephone = $_POST["telephone"];
    $duree_contrat = $_POST["duree_contrat"];
    $code = $_POST["code"];
    $req = $con->query("select count(*) as cpt from fournisseurs where code = '$code'");
    $cpt = $req->fetch();
    if($cpt["cpt"]!=0){
        ?> <script> alert("Ce code existe déjà !!"); </script> <?php
    }else{
       
        $req = $con->prepare("insert into fournisseurs values('$code', '$nom', '$adresse', '$email', '$telephone', $duree_contrat)");
        $req->execute();
        
    }
}

if(isset($_POST["supr"])){
    $nom = $_POST["nom"];
    $adresse = $_POST["adresse"];
    $email = $_POST["email"];
    $telephone = $_POST["telephone"];
    $duree_contrat = $_POST["duree_contrat"];
    $code = $_POST["code"];

    $req = $con->query("select count(*) as cpt from fournisseurs where code = '$code'");
    $cpt = $req->fetch();
    if($cpt["cpt"]==0){
        ?> <script> alert("Fournisseurs inexistant !!"); </script> <?php
    }else{
        
        $req = $con->prepare("delete from fournisseurs where code = '$code'");
        $req->execute();
            
    }
}




?>