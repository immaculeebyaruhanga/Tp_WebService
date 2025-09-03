<?php
// Récupération de la liste des utilisateurs
$route = "http://127.0.0.1:5000/gestion_etudiant";
$response = @file_get_contents($route);
$users = $response ? json_decode($response) : [];

// Enregistrement d'un nouvel utilisateur
if (isset($_POST['ajouter'])) {
    $data = [
        'postnom' => $_POST['postnom'],
        'noms' => $_POST['noms'],
        'adresse' => $_POST['adresse'],
        'username' => $_POST['username'],
    ];

    $url = "http://127.0.0.1:5000/gestion_etudiant";

    $options = [
        'http' => [
            'header'  => "Content-type: application/json\r\n",
            'method'  => 'POST',
            'content' => json_encode($data),
        ],
    ];

    $context  = stream_context_create($options);
    $result = file_get_contents($url, false, $context);

    if ($result === FALSE) {
        echo " Erreur lors de l'enregistrement.";
    } else {
        echo " Utilisateur ajouté avec succès.";
        // Recharge la page pour actualiser la liste
        header("Location: " . $_SERVER['PHP_SELF']);
        exit();
    }
}
?>
