<!DOCTYPE html>
<html>

<head>
    <title>Supprimer une personne</title>
</head>

<body>

    <form action="deletePerson.php" method="POST">

        <label for="id">id:</label>
        <input type="number" id="form_id" name="valId"><br><br>

        <div>
            <button type="submit" class="btn">Supprimer</button>
            <a class="button cancel" href="index.php">Annuler</a>

        </div>
    </form>

</body>

</html>