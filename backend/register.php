<?php 

include("connexionDB.php");


if(isset($_POST["submit"])){
    $nom = $_POST["nom"];
    $prenom = $_POST["prenom"];
    $tel = $_POST["telephone"];
    $adresse = $_POST["adresse"];
    $password = $_POST["password"];
    $email = $_POST["email"];

    $req = $con->query("select count(*) as cpt from administrateurs where email = '$email'");
    $cpt = $req->fetch();
    if($cpt["cpt"]!=0){
        ?> <script> alert("Cet email existe déjà !!"); </script> <?php
    }else{
        
        $req = $con->prepare("insert into administrateurs(nom, prenom, telephone, adresse, email, mot_de_passe) values(?, ?, ?, ?, ?, ?)");
        $req->execute([$nom, $prenom, $tel, $adresse, $email, $password]);
        header("location:./login.php");
        
    }
}

?>