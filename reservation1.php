<?php include("connexion.php"); ?>
<?php include("header.php"); ?>
<?php include("menu.php"); ?>

<div class="contenu">

<h2>Ajouter une destination</h2>

<form method="POST">

<input type="text" name="lieu" placeholder="Lieu" required>

<input type="text" name="region" placeholder="Région" required>

<input type="text" name="culture" placeholder="Culture" required>

<input type="text" name="tradition" placeholder="Tradition" required>

<textarea name="description" placeholder="Description" required></textarea>

<button type="submit" name="valider">
Ajouter
</button>

</form>

<?php

if(isset($_POST['valider'])){

    $lieu=$_POST['lieu'];
    $region=$_POST['region'];
    $culture=$_POST['culture'];
    $tradition=$_POST['tradition'];
    $description=$_POST['description'];

    $req="INSERT INTO rercation(nom	emailtelephone	destination	date_depart	personnes	message,description)

    VALUES('$lieu','$region','$culture','$tradition','$description')";

    mysqli_query($conn,$req);

    echo "<p>Destination ajoutée avec succès</p>";
}

?>

</div>

<?php include("footer.php"); ?>