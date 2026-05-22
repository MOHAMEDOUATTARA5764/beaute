<?php
// contact.php — Page de contact
// Guide Touristique Burkina Faso

$message_envoye = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['envoyer'])) {
    $nom     = htmlspecialchars(trim($_POST['nom']));
    $email   = htmlspecialchars(trim($_POST['email']));
    $sujet   = htmlspecialchars(trim($_POST['sujet']));
    $msg_txt = htmlspecialchars(trim($_POST['message']));

    if (!empty($nom) && !empty($email) && !empty($msg_txt)) {
        // En production : mail($destinataire, $sujet, $msg_txt);
        $message_envoye = "✅ Merci <strong>" . $nom . "</strong> ! Votre message a été envoyé. Nous vous répondrons sous 48h.";
    } else {
        $message_envoye = "error:⚠️ Veuillez remplir tous les champs obligatoires.";
    }
}

include("header.php");
include("menu.php");
?>

<h1 class="page-titre">✉️ Contactez-nous</h1>

<?php if (!empty($message_envoye)): ?>
    <?php
    $type_c = "success";
    $texte_c = $message_envoye;
    if (strpos($message_envoye, "error:") === 0) {
        $type_c  = "error";
        $texte_c = substr($message_envoye, 6);
    }
    ?>
    <div class="alert alert-<?php echo $type_c; ?>">
        <?php echo $texte_c; ?>
    </div>
<?php endif; ?>

<!-- Cartes d'information -->
<div class="contact-grid">

    <div class="contact-card">
        <div class="contact-icon">📍</div>
        <h3>Adresse</h3>
        <p>
            Agence BF Tourisme<br>
            Avenue Kwame N'Krumah<br>
            01 BP 2345 — Ouagadougou<br>
            <strong>Burkina Faso</strong>
        </p>
    </div>

    <div class="contact-card">
        <div class="contact-icon">📞</div>
        <h3>Téléphone</h3>
        <p>
            Réservations :<br>
            <strong>+226 25 30 XX XX</strong><br><br>
            WhatsApp :<br>
            <strong>+226 70 XX XX XX</strong>
        </p>
    </div>

    <div class="contact-card">
        <div class="contact-icon">📧</div>
        <h3>Email</h3>
        <p>
            Informations :<br>
            <strong>info@bftourisme.bf</strong><br><br>
            Réservations :<br>
            <strong>reservation@bftourisme.bf</strong>
        </p>
    </div>

    <div class="contact-card">
        <div class="contact-icon">🕐</div>
        <h3>Horaires d'ouverture</h3>
        <p>
            Lundi – Vendredi :<br>
            <strong>07h30 – 12h30 / 15h00 – 18h00</strong><br><br>
            Samedi :<br>
            <strong>08h00 – 13h00</strong>
        </p>
    </div>

    <!-- Formulaire de contact -->
    <div class="contact-form-box">
        <h3>📨 Envoyer un message</h3>

        <form method="POST" action="contact.php">
            <div class="form-row">
                <div class="form-group">
                    <label for="nom">👤 Nom complet *</label>
                    <input type="text" id="nom" name="nom"
                           placeholder="Votre nom et prénom" required>
                </div>
                <div class="form-group">
                    <label for="email">📧 Email *</label>
                    <input type="email" id="email" name="email"
                           placeholder="votre@email.com" required>
                </div>
            </div>

            <div class="form-group">
                <label for="sujet">📌 Sujet</label>
                <input type="text" id="sujet" name="sujet"
                       placeholder="Ex : Demande d'information circuit">
            </div>

            <div class="form-group">
                <label for="message">💬 Message *</label>
                <textarea id="message" name="message"
                          placeholder="Décrivez votre demande, vos dates de voyage, le nombre de personnes..."
                          required></textarea>
            </div>

            <button type="submit" name="envoyer" class="btn-submit">
                📤 Envoyer le Message
            </button>
        </form>
    </div>

</div>

<!-- Réseaux sociaux -->
<div style="background:var(--blanc); border-radius:12px; padding:25px; box-shadow:var(--shadow); text-align:center; margin-bottom:20px;">
    <h3 class="sous-titre" style="justify-content:center">🌐 Suivez-nous</h3>
    <p style="color:var(--gris); margin-bottom:15px;">Restez informés de nos offres et découvrez le Burkina en images</p>
    <div style="display:flex; gap:15px; justify-content:center; flex-wrap:wrap;">
        <span style="background:var(--vert); color:#fff; padding:10px 20px; border-radius:25px; font-size:0.9rem;">
            📘 Facebook : @BFTourisme
        </span>
        <span style="background:var(--or); color:#fff; padding:10px 20px; border-radius:25px; font-size:0.9rem;">
            📸 Instagram : @burkina_tourisme
        </span>
        <span style="background:var(--rouge); color:#fff; padding:10px 20px; border-radius:25px; font-size:0.9rem;">
            🎬 YouTube : BF Tourisme Officiel
        </span>
    </div>
</div>

<?php include("footer.php"); ?>
