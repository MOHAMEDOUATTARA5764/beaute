<?php
// liste.php — Liste complète des commandes + montant total
// Guide Touristique Burkina Faso
include("connexion.php");

$message = "";
$type_message = "";

// ============================================================
// SUPPRESSION depuis cette page aussi
// ============================================================
if (isset($_GET['supprimer'])) {
    $id = intval($_GET['supprimer']);
    $sql_del = "DELETE FROM commande WHERE id = $id";
    if (mysqli_query($conn, $sql_del)) {
        $message = "🗑️ Commande #$id supprimée avec succès.";
        $type_message = "success";
    } else {
        $message = "❌ Erreur : " . mysqli_error($conn);
        $type_message = "error";
    }
}

// Récupérer toutes les commandes
$result = mysqli_query($conn, "SELECT * FROM commande ORDER BY id DESC");
$nb_commandes = mysqli_num_rows($result);

// Calcul du montant total depuis la BDD
$result_total = mysqli_query($conn, "SELECT SUM(montant) AS total FROM commande");
$row_total    = mysqli_fetch_assoc($result_total);
$total        = $row_total['total'] ? $row_total['total'] : 0;

include("header.php");
include("menu.php");
?>

<h1 class="page-titre">📊 Liste des Commandes</h1>

<?php if (!empty($message)): ?>
    <div class="alert alert-<?php echo $type_message; ?>">
        <?php echo $message; ?>
    </div>
<?php endif; ?>

<!-- ============================================================
     ENCADRÉ MONTANT TOTAL
     ============================================================ -->
<div class="total-box">
    <div>
        <div class="total-label">Montant Total des Ventes</div>
        <div class="total-montant">
            <?php
                // Affichage avec concaténation
                echo number_format($total, 0, ',', ' ') . " FCFA";
            ?>
        </div>
        <div style="color:rgba(255,255,255,0.5); font-size:0.8rem; margin-top:4px;">
            <?php echo $nb_commandes; ?> réservation(s) au total
        </div>
    </div>
    <div class="total-icon">💰</div>
</div>

<!-- ============================================================
     TABLEAU COMPLET
     ============================================================ -->
<div class="tableau-container">
    <div class="tableau-header">
        <h3>📋 Toutes les Réservations</h3>
        <span class="badge-count"><?php echo $nb_commandes; ?> commande(s)</span>
    </div>

    <table border="1" style="border-color:#e8f5e9">
        <thead>
            <tr>
                <th>ID</th>
                <th>Client</th>
                <th>Produit</th>
                <th>Quantité</th>
                <th>Prix Unitaire</th>
                <th>Montant</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        <?php if ($nb_commandes == 0): ?>
            <tr>
                <td colspan="7" style="text-align:center; padding:40px; color:var(--gris);">
                    <p style="font-size:2rem; margin-bottom:10px;">📭</p>
                    Aucune commande enregistrée.<br>
                    <a href="commande.php" style="color:var(--vert); font-weight:700;">
                        Ajouter une réservation →
                    </a>
                </td>
            </tr>
        <?php else: ?>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td class="td-id">#<?php echo $row['id']; ?></td>
                <td><strong><?php echo htmlspecialchars($row['nom_client']); ?></strong></td>
                <td class="td-produit"><?php echo htmlspecialchars($row['produit']); ?></td>
                <td style="text-align:center"><?php echo $row['quantite']; ?> pers.</td>
                <td><?php echo number_format($row['prix_unitaire'], 0, ',', ' '); ?> FCFA</td>
                <td class="td-montant"><?php echo number_format($row['montant'], 0, ',', ' '); ?> FCFA</td>
                <td>
                    <a href="modifier.php?id=<?php echo $row['id']; ?>" class="btn-modifier">✏️ Modifier</a>
                    <a href="liste.php?supprimer=<?php echo $row['id']; ?>"
                       class="btn-supprimer"
                       onclick="return confirm('Confirmer la suppression de la commande #<?php echo $row[\'id\']; ?> ?')">🗑️ Supprimer</a>
                </td>
            </tr>
            <?php endwhile; ?>

            <!-- Ligne total -->
            <tr style="background:#f0f7f3; font-weight:700; border-top:2px solid var(--vert-clair);">
                <td colspan="5" style="text-align:right; padding:14px 16px; color:var(--vert); font-size:0.9rem; text-transform:uppercase; letter-spacing:1px;">
                    💰 TOTAL GÉNÉRAL
                </td>
                <td class="td-montant" style="font-size:1.1rem;">
                    <?php echo number_format($total, 0, ',', ' '); ?> FCFA
                </td>
                <td></td>
            </tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- Affichage du total avec concaténation PHP comme demandé -->
<div style="background:var(--blanc); border-radius:10px; padding:18px 25px; box-shadow:var(--shadow); color:var(--vert); font-size:1rem; margin-bottom:20px; border-left:5px solid var(--or);">
    <?php echo "Le montant total des ventes est : " . number_format($total, 0, ',', ' ') . " FCFA"; ?>
</div>

<div style="text-align:center; margin-bottom:20px;">
    <a href="commande.php" class="btn-submit" style="display:inline-block; width:auto; padding:12px 30px; text-decoration:none;">
        ➕ Nouvelle Réservation
    </a>
</div>

<?php include("footer.php"); ?>
