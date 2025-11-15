<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
// Configuration de la base de données
$host = 'localhost';
$dbname = 'c2684227c_empirebuilder';
$username = 'c2684227c_ahmed';
$password = 'Admin@93';

$erreur = []; 

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    // Connexion à la base de données
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // On récupère les infos envoyées
    extract($_POST);

    if (!empty($gname) && !empty($gmobil) && !empty($gmessage)) {
        // On hydrate l'objet etudiant

        if (filter_var($gemail, FILTER_VALIDATE_EMAIL)) 
        {
            if (mb_strlen($gname) >= 3)
            {
                if (mb_strlen($gmobil) >= 3)
                {

                    if (mb_strlen($gmessage) >= 3)
                    {

                        $statement = $pdo->prepare("INSERT INTO tbl_contact(visitor_name,visitor_email,
                                        visitor_phone,visitor_sujet,contact_social,visitor_message) VALUES (?,?,?,?,?,?)");
                        $statement->execute(array($gname,$gemail,$gmobil,$gservice,$greferral,$gmessage));

                        if ($statement) {
                            $erreur['message'] = "OK";
                        } else {
                            $erreur['message'] = "La prise de contact a échoué" ;
                        }

                    }
                    else
                    {
                        $erreur['message'] = "Desolé votre message est faible (minimum 3 caracteurs)!";
                    }

                }
                else
                {
                    $erreur['message'] = "Desolé le numéro de téléphone est faible (minimum 3 caracteurs)!";
                }
            }
            else
            {
                $erreur['message'] = "Desolé votre nom est faible (minimum 3 caracteurs)!";
            }
        }
        else
        {
            $erreur['message'] = "S'il vous plaît, mettez une adresse email valide";
        }
        
    } else {
        $erreur['message'] = "Les données ne sont pas au complet";
    }


} else {

    $erreur['message'] = "La méthode n'est pas autorisée";
}

echo json_encode($erreur);
