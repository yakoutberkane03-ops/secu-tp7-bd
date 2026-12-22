<!DOCTYPE html>
<html>

<head>
    <title>Modifier une personne</title>
</head>

<body>
    <form action="updatePerson.php" method="POST">

        <label for="id">id:</label>
        <input type="number" id="form_id" name="valId"><br><br>

        <label for="nom">Nom:</label>
        <input type="text" id="form_nom" name="valNom"><br><br>

        <label for="prenom">Prénom:</label>
        <input type="text" id="form_prenom" name="valPrenom"><br><br>

        <label for="points">Points:</label>
        <input type="number" id="form_points" name="valPoints"><br><br>

        <div>
            <button type="submit" class="btn">edit</button>
            <a class="button cancel" href="index.php">Annuler</a>

        </div>
    </form>
</body>

</html>