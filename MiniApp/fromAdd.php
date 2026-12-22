<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>

<body>
  <form action="addPerson.php" method="post">

    <label for="nom">Nom:</label>
    <input type="text" id="form_nom" name="valNom"><br><br>

    <label for="prenom">Prénom:</label>
    <input type="text" id="form_prenom" name="valPrenom"><br><br>

    <label for="points">Points:</label>
    <input type="number" id="form_points" name="valPoints"><br><br>

    <div>
      <button type="submit" class="btn">Inserer</button>
      <a class="button cancel" href="index.php">Annuler</a>

    </div>
  </form>
</body>

</html>