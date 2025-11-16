<?php 

include("connexionDB.php");


if(isset($_POST["envoyer"])){
    $email =  $_POST["email"];
    $password = $_POST["password"];

    $req = $con->query("select count(*) as cpt from administrateurs where email ='$email'");
    $cpt = $req->fetch();
    if($cpt["cpt"] == 0){
        ?> <script> alert("Aucun compte trouvé.."); </script> <?php
    }
    else{
        
        $req1 = $con->query("select nom from administrateurs where email = '$email' and mot_de_passe = '$password'"); 
        $nom = $req1->fetch();
        $_SESSION["email"] = $email;
        $_SESSION['auth'] = true;
        header("location:./home.php");
        exit;
    }
}

?>