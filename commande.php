<?php
// commande.php — Formulaire de réservation + liste sous le formulaire
// Guide Touristique Burkina Faso
include("connexion.php");

$message = "";
$type_message = "";

// ============================================================
// TRAITEMENT DU FORMULAIRE (POST)
// ============================================================
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] == 'ajouter') {

    $nom_client   = trim(mysqli_real_escape_string($conn, $_POST['nom_client']));
    $produit      = trim(mysqli_real_escape_string($conn, $_POST['produit']));
    $quantite     = intval($_POST['quantite']);
    $prix_unitaire = floatval($_POST['prix_unitaire']);

    // Calcul automatique du montant
    $montant = $quantite * $prix_unitaire;

    if (!empty($nom_client) && !empty($produit) && $quantite > 0 && $prix_unitaire > 0) {

        $sql = "INSERT INTO commande (nom_client, produit, quantite, prix_unitaire, montant)
                VALUES ('$nom_client', '$produit', $quantite, $prix_unitaire, $montant)";

        if (mysqli_query($conn, $sql)) {
            $message = "✅ Réservation de <strong>" . htmlspecialchars($nom_client) . "</strong> enregistrée avec succès ! Montant : " . number_format($montant, 0, ',', ' ') . " FCFA";
            $type_message = "success";
        } else {
            $message = "❌ Erreur lors de l'enregistrement : " . mysqli_error($conn);
            $type_message = "error";
        }
    } else {
        $message = "⚠️ Veuillez remplir tous les champs correctement.";
        $type_message = "error";
    }
}

// ============================================================
// SUPPRESSION
// ============================================================
if (isset($_GET['supprimer'])) {
    $id = intval($_GET['supprimer']);
    $sql_del = "DELETE FROM commande WHERE id = $id";
    if (mysqli_query($conn, $sql_del)) {
        $message = "🗑️ Commande #$id supprimée avec succès.";
        $type_message = "success";
    } else {
        $message = "❌ Erreur de suppression : " . mysqli_error($conn);
        $type_message = "error";
    }
}

include("header.php");
include("menu.php");
?>

<h1 class="page-titre">📋 Réservation de Circuit</h1>

<?php if (!empty($message)): ?>
    <div class="alert alert-<?php echo $type_message; ?>">
        <?php echo $message; ?>
    </div>
<?php endif; ?>

<!-- ============================================================
     FORMULAIRE DE RÉSERVATION
     ============================================================ -->
<div class="form-container">
    <h2 class="sous-titre" style="margin-top:0">✍️ Nouvelle Réservation</h2>

    <form method="POST" action="commande.php">
        <input type="hidden" name="action" value="ajouter">

        <!-- Champ 1 : Nom du client -->
        <div class="form-group">
            <label for="nom_client">👤 Nom du client</label>
            <input type="text" id="nom_client" name="nom_client"
                   placeholder="Ex : Ouédraogo Idrissa" required>
        </div>

        <!-- Champ 2 : Produit / Circuit -->
        <div class="form-group">
            <label for="produit">🗺️ Circuit / Produit touristique</label>
            <input type="text" id="produit" name="produit"
                   placeholder="Ex : Circuit Ouagadougou 3 jours" required>
        </div>

        <!-- Champs 3 & 4 : Quantité + Prix unitaire -->
        <div class="form-row">
            <div class="form-group">
                <label for="quantite">👥 Nombre de personnes</label>
                <input type="number" id="quantite" name="quantite"
                       min="1" placeholder="Ex : 2" required
                       oninput="calculerMontant()">
            </div>
            <div class="form-group">
                <label for="prix_unitaire">💰 Prix unitaire (FCFA)</label>
                <input type="number" id="prix_unitaire" name="prix_unitaire"
                       min="0" step="500" placeholder="Ex : 45000" required
                       oninput="calculerMontant()">
            </div>
        </div>

        <!-- Champ 5 : Montant calculé automatiquement -->
        <div class="form-group">
            <label for="montant">🧾 Montant total (FCFA) — calculé automatiquement</label>
            <input type="number" id="montant" name="montant"
                   placeholder="0 FCFA" readonly>
        </div>

        <button type="submit" class="btn-submit">
            ✅ Enregistrer la Réservation
        </button>
    </form>
</div>

<!-- ============================================================
     TABLEAU DES COMMANDES (sous le formulaire)
     ============================================================ -->
<?php
$result = mysqli_query($conn, "SELECT * FROM commande ORDER BY id DESC");
$nb_commandes = mysqli_num_rows($result);
?>

<div class="tableau-container">
    <div class="tableau-header">
        <h3>📊 Commandes enregistrées</h3>
        <span class="badge-count"><?php echo $nb_commandes; ?> commande(s)</span>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Client</th>
                <th>Produit</th>
                <th>Qté</th>
                <th>Prix Unit.</th>
                <th>Montant</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        <?php if ($nb_commandes == 0): ?>
            <tr>
                <td colspan="7" style="text-align:center; padding:30px; color:var(--gris);">
                    Aucune commande enregistrée pour le moment.
                </td>
            </tr>
        <?php else: ?>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td class="td-id">#<?php echo $row['id']; ?></td>
                <td><?php echo htmlspecialchars($row['nom_client']); ?></td>
                <td class="td-produit"><?php echo htmlspecialchars($row['produit']); ?></td>
                <td><?php echo $row['quantite']; ?></td>
                <td><?php echo number_format($row['prix_unitaire'], 0, ',', ' '); ?> F</td>
                <td class="td-montant"><?php echo number_format($row['montant'], 0, ',', ' '); ?> FCFA</td>
                <td>
                    <a href="modifier.php?id=<?php echo $row['id']; ?>" class="btn-modifier">✏️ Modifier</a>
                    <a href="commande.php?supprimer=<?php echo $row['id']; ?>"
                       class="btn-supprimer"
                       onclick="return confirm('Supprimer cette commande ?')">🗑️ Supprimer</a>
                </td>
            </tr>
            <?php endwhile; ?>
        <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- Calcul JavaScript automatique -->
<script>
function calculerMontant() {
    var qte  = parseFloat(document.getElementById('quantite').value) || 0;
    var prix = parseFloat(document.getElementById('prix_unitaire').value) || 0;
    document.getElementById('montant').value = qte * prix;
}
</script>

<?php include("footer.php"); ?>
