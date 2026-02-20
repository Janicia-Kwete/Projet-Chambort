<?php
require_once("connexion.php");

function getLesSalaries(){
try {
    /*Sélectionne toutes les valeurs dans la table contact*/
global $conn ;
$sql = "SELECT * FROM salaries";
$stmt = $conn->prepare($sql);
$stmt->execute();

    /*Retourne un tableau associatif pour chaque entrée de notre table
    *avec le nom des colonnes sélectionnées en clefs*/
$resultat = $stmt->fetchAll(PDO::FETCH_ASSOC);
return $resultat ;
}
catch(PDOException $e){
    echo "Erreur : " . $e->getMessage();
}

}

function getNbSalaries(){
    try {
        /*Sélectionne toutes les valeurs dans la table contact*/
    global $conn ;
    $sql = "SELECT count(*) as nb FROM salaries";
    $stmt = $conn->prepare($sql);
    $stmt->execute();

        /*Retourne un tableau associatif pour chaque entrée de notre table
        *avec le nom des colonnes sélectionnées en clefs*/
    $resultat = $stmt->fetch(PDO::FETCH_ASSOC);
    return $resultat ['nb'];
    }
    catch(PDOException $e){
        echo "Erreur : " . $e->getMessage();
    }

}

function getSalarieMoyen(){
    try {
        /*Sélectionne toutes les valeurs dans la table contact*/
    global $conn ;
    $sql = "SELECT AVG(salaire) as moyen FROM salaries";
    $stmt = $conn->prepare($sql);
    $stmt->execute();

        /*Retourne un tableau associatif pour chaque entrée de notre table
        *avec le nom des colonnes sélectionnées en clefs*/
    $resultat = $stmt->fetch(PDO::FETCH_ASSOC);
    return $resultat ['moyen'];
    }
    catch(PDOException $e){
        echo "Erreur : " . $e->getMessage();
    }

}

function getSalarieMax(){
    try {
        /*Sélectionne toutes les valeurs dans la table contact*/
    global $conn ;
    $sql = "SELECT MAX(salaire) as max FROM salaries";
    $stmt = $conn->prepare($sql);
    $stmt->execute();

        /*Retourne un tableau associatif pour chaque entrée de notre table
        *avec le nom des colonnes sélectionnées en clefs*/
    $resultat = $stmt->fetch(PDO::FETCH_ASSOC);
    return $resultat ['max'];
    }
    catch(PDOException $e){
        echo "Erreur : " . $e->getMessage();
    }

}

function getSalarieMin(){
    try {
        /*Sélectionne toutes les valeurs dans la table contact*/
    global $conn ;
    $sql = "SELECT MIN(salaire) as min FROM salaries";
    $stmt = $conn->prepare($sql);
    $stmt->execute();

        /*Retourne un tableau associatif pour chaque entrée de notre table
        *avec le nom des colonnes sélectionnées en clefs*/
    $resultat = $stmt->fetch(PDO::FETCH_ASSOC);
    return $resultat ['min'];
    }
    catch(PDOException $e){
        echo "Erreur : " . $e->getMessage();
    }

}

function getNbSalariesrv(){
    try {
        /*Sélectionne toutes les valeurs dans la table contact*/
    global $conn ;
    $sql = "SELECT service,count(*) as nbs FROM salaries GROUP BY service";
    $stmt = $conn->prepare($sql);
    $stmt->execute();

        /*Retourne un tableau associatif pour chaque entrée de notre table
        *avec le nom des colonnes sélectionnées en clefs*/
    $resultat = $stmt->fetchAll(PDO::FETCH_ASSOC);
    return $resultat;
    }
    catch(PDOException $e){
        echo "Erreur : " . $e->getMessage();
    }

}




?>