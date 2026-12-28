<?php
$pseudo   = htmlspecialchars($_GET['pseudo'] ?? '', ENT_QUOTES, 'UTF-8');
$ecoutes  = max(0, (int) ($_GET['ecoutes'] ?? 0));
$revenus  = $ecoutes * 0.004;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Résultat</title>
  <style>
    body {
  margin: 0;
  min-height: 100vh;
  box-sizing: border-box;
  padding: 20px;

  display: grid;
  place-content: center;
  justify-items: start;
  gap: 16px;

  font-family: sans-serif;
  background: #f4f4f4;
}
    .cadre {
      background: #ffffff;
      padding: 32px 40px;
      border: 1px solid #ddd;
      border-radius: 30px;
      text-align: center;
    }
    #Accueil {
    display: inline-block;
    text-decoration: none;
    background-color: #fa2d48;
    color: white;
    border-radius: 30px;
    padding: 12px 35px;
    font-size: 16px;
    margin: 0;
}

  </style>
</head>
<body>
  <a href="../index.html" id="Accueil">Accueil</a>
  <div class="cadre">
    <p>Les informations transmises au serveur sont :</p>
    <p>Pseudo : <strong><?= $pseudo ?></strong></p>
    <p>Écoutes : <strong><?= $ecoutes ?></strong></p>
    <p>Revenus estimés : <strong><?= $revenus ?> €</strong></p>
  </div>
  
</body>
</html>