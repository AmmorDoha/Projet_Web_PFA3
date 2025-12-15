<?php 
        if(isset($_POST)){
            include_once('C:/xampp/htdocs/Projet_Web_TP-main/Metier/categorie.php');
            if(extract($_POST)){
                $c = new Categorie($idCategorie, $nomCategorie);
                $c->save();
                session_start();
            $_SESSION['succes']=true;
            unset($_POST);
            }
        }

        header('location: ajouterCategorie.php');
    ?>