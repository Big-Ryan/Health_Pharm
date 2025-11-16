<?php 

include("connexionDB.php");


if(isset($_POST["envoyer"])){
    $nom= $_POST['nom'];
    $dosage = $_POST['dosage'];
    $forme = $_POST['forme'];
    $unite = $_POST['unite'];
    $type = $_POST['type'];
    $date = $_POST['date'];
    $code = $_POST['code'];
    $quantite = $_POST['quantite'];
    $prix = $_POST['prix'];
    $fournisseur = $_POST['fournisseur'];

    $req = $con->query("select count(*) as cpt from medicaments where code_produit = '$code'");
    $cpt = $req->fetch();
    if($cpt["cpt"]!=0){
        ?> <script> //alert("Ce code existe déjà !!"); </script> <?php
        $req = $con->prepare("update medicaments set nom = '$nom', dosage= '$dosage', forme_pharmaceutique= '$forme', unite_stockage = '$unite', type_m= '$type', date_peremption= '$date', quantite_en_stock= $quantite, prix= $prix, code = '$fournisseur' where code_produit = '$code'");
        $req->execute();
    }else{
        $req = $con->query("select count(*) as cpt from fournisseurs where code = '$fournisseur'");
        $cpt = $req->fetch();
        if($cpt['cpt'] != 0){
            $req = $con->prepare("insert into medicaments(nom, dosage, forme_pharmaceutique, unite_stockage, type_m, date_peremption, code_produit, quantite_en_stock, prix, code, typ) values('$nom', '$dosage', '$forme', '$unite', '$type', '$date', '$code', $quantite, $prix, '$fournisseur', 'Approvisionnement')");
            $req->execute();
            
        }else{
            ?> <script> alert("Le code du fournisseur n'existe pas !!"); </script> <?php
        }
    }
}

if(isset($_POST["supr"])){
    $nom= $_POST['nom'];
    $dosage = $_POST['dosage'];
    $forme = $_POST['forme'];
    $unite = $_POST['unite'];
    $type = $_POST['type'];
    $date = $_POST['date'];
    $code = $_POST['code'];
    $quantite = $_POST['quantite'];
    $prix = $_POST['prix'];
    $fournisseur = $_POST['fournisseur'];

    $req = $con->query("select count(*) as cpt from medicaments where code_produit = '$code'");
    $cpt = $req->fetch();
    if($cpt["cpt"]==0){
        ?> <script> alert("Ce code existe déjà !!"); </script> <?php
    }else{
        $req = $con->query("select count(*) as cpt from fournisseurs where code = '$fournisseur'");
        $cpt = $req->fetch();
        if($cpt['cpt'] != 0){
            $req = $con->prepare("delete from medicaments where code_produit = '$code'");
            $req->execute();
            
        }else{
            ?> <script> alert("Le code du fournisseur n'existe pas !!"); </script> <?php
        }
    }
}


?>