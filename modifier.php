<?php
// modifier.php — Modification d'une commande
// Guide Touristique Burkina Faso
include("connexion.php");

$message = "";
$type_message = "";

// Vérifier l'ID
if (!isset($_GET['id']) && !isset($_POST['id'])) {
    header("Location: liste.php");
    exit;
}

$id = intval($_GET['id'] ?? $_POST['id']);

// ============================================================
// TRAITEMENT MODIFICATION (POST)
// ============================================================
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom_client    = trim(mysqli_real_escape_string($conn, $_POST['nom_client']));
    $produit       = trim(mysqli_real_escape_string($conn, $_POST['produit']));
    $quantite      = intval($_POST['quantite']);
    $prix_unitaire = floatval($_POST['prix_unitaire']);
    $montant       = $quantite * $prix_unitaire;

    if (!empty($nom_client) && !empty($produit) && $quantite > 0 && $prix_unitaire > 0) {
        $sql = "UPDATE commande SET
                    nom_client    = '$nom_client',
                    produit       = '$produit',
                    quantite      = $quantite,
                    prix_unitaire = $prix_unitaire,
                    montant       = $montant
                WHERE id = $id";

        if (mysqli_query($conn, $sql)) {
            header("Location: liste.php?modifie=" . $id);
            exit;
        } else {
            $message = "❌ Erreur : " . mysqli_error($conn);
            $type_message = "error";
        }
    } else {
        $message = "⚠️ Veuillez remplir tous les champs.";
        $type_message = "error";
    }
}

// Récupérer la commande à modifier
$result = mysqli_query($conn, "SELECT * FROM commande WHERE id = $id");
if (mysqli_num_rows($result) == 0) {
    header("Location: liste.php");
    exit;
}
$commande = mysqli_fetch_assoc($result);

include("header.php");
include("menu.php");
?>

<h1 class="page-titre">✏️ Modifier la Commande #<?php echo $id; ?></h1>

<?php if (!empty($message)): ?>
    <div class="alert alert-<?php echo $type_message; ?>">
        <?php echo $message; ?>
    </div>
<?php endif; ?>

<div class="modifier-container">
    <h2 class="sous-titre" style="margin-top:0">📝 Modifier les informations</h2>

    <form method="POST" action="modifier.php">
        <input type="hidden" name="id" value="<?php echo $id; ?>">

        <div class="form-group">
            <label for="nom_client">👤 Nom du client</label>
            <input type="text" id="nom_client" name="nom_client"
                   value="<?php echo htmlspecialchars($commande['nom_client']); ?>" required>
        </div>

        <div class="form-group">
            <label for="produit">🗺️ Circuit / Produit touristique</label>
            <input type="text" id="produit" name="produit"
                   value="<?php echo htmlspecialchars($commande['produit']); ?>" required>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="quantite">👥 Nombre de personnes</label>
                <input type="number" id="quantite" name="quantite"
                       value="<?php echo $commande['quantite']; ?>"
                       min="1" required oninput="calculerMontant()">
            </div>
            <div class="form-group">
                <label for="prix_unitaire">💰 Prix unitaire (FCFA)</label>
                <input type="number" id="prix_unitaire" name="prix_unitaire"
                       value="<?php echo $commande['prix_unitaire']; ?>"
                       min="0" step="500" required oninput="calculerMontant()">
            </div>
        </div>

        <div class="form-group">
            <label for="montant">🧾 Montant total (FCFA)</label>
            <input type="number" id="montant" name="montant"
                   value="<?php echo $commande['montant']; ?>" readonly>
        </div>

        <div style="display:flex; gap:15px; margin-top:10px;">
            <button type="submit" class="btn-submit" style="flex:2">
                💾 Enregistrer les modifications
            </button>
            <a href="liste.php" class="btn-supprimer"
               style="flex:1; display:flex; align-items:center; justify-content:center; text-decoration:none; border-radius:8px; font-size:1rem; font-weight:700;">
                ❌ Annuler
            </a>
        </div>
    </form>
</div>

<script>
function calculerMontant() {
    var qte  = parseFloat(document.getElementById('quantite').value) || 0;
    var prix = parseFloat(document.getElementById('prix_unitaire').value) || 0;
    document.getElementById('montant').value = qte * prix;
}
</script>

<?php include("footer.php"); ?>
