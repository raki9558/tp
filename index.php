<!DOCTYPE html>
<html>
<head>
    <title>Mon Blog</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<h2>Mon Blog</h2>

<?
//page d'accueil
$messages = [];

if(isset($_POST['publier'])){
    $titre = $_POST['titre'];
    $contenu = $_POST['contenu'];

    $message = [
        "titre" => $titre,
        "contenu" => $contenu
    ];

    $messages[] = $message;
}
?>

<form method="POST">
    <label>Titre :</label><br>
    <input type="text" name="titre"><br><br>

    <label>Contenu :</label><br>
    <textarea name="contenu"></textarea><br><br>

    <button name="publier">Publier</button>
</form>

<hr>

<h3>Messages :</h3>

<?php
foreach($messages as $msg){
    echo "<div class='post'>";
    echo "<h4>" . $msg['titre'] . "</h4>";
    echo "<p>" . $msg['contenu'] . "</p>";
    echo "</div>";
}
?>

</body>
</html>