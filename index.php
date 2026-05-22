<?php
// index.php — Page d'accueil
// Guide Touristique Burkina Faso
include("header.php");
include("menu.php");
?>

<h1 class="page-titre">Bienvenue au Burkina Faso</h1>

<!-- HERO BANNER -->
<div class="hero-banner">
    <div class="hero-content">
        <h2>Le Pays des Hommes Intègres</h2>
        <p>
            Situé au cœur de l'Afrique de l'Ouest, le Burkina Faso vous invite à découvrir
            ses paysages grandioses, ses cultures millénaires et la chaleur légendaire
            de ses habitants. Partez à l'aventure !
        </p>
        <a href="commande.php" class="hero-btn">Réserver un circuit →</a>
    </div>
</div>

<!-- DESTINATIONS -->
<h2 class="sous-titre"> Destinations incontournables</h2>
<div class="destinations-grid">

    <div class="destination-card">
        <div class="card-img-wrap">
            <img src="C:\wamp64\www\burkina_tourisme\images\burkina-faso-fxp.jpg"
                 alt="Ouagadougou" class="card-img">
            <span class="card-tag">Capitale</span>
        </div>
        <div class="card-body">
            <h3>Ouagadougou</h3>
            <p>La capitale vibrante, ville du FESPACO, festival mondial du cinéma africain. Marchés colorés, mosquée centrale, musée national.</p>
        </div>
    </div>

    <div class="destination-card">
        <div class="card-img-wrap">
            <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/6/6e/Loropeni_ruins.jpg/800px-Loropeni_ruins.jpg"
                 alt="Ruines de Loropéni" class="card-img"
                 onerror="this.src='https://images.unsplash.com/photo-1547471080-7cc2caa01a7e?w=400&q=80'">
            <span class="card-tag">UNESCO</span>
        </div>
        <div class="card-body">
            <h3>Ruines de Loropéni</h3>
            <p>Patrimoine mondial UNESCO. Ces ruines de pierres mystérieuses datent du IXe siècle, témoins d'un empire disparu au cœur de la savane.</p>
        </div>
    </div>

    <div class="destination-card">
        <div class="card-img-wrap">
            <img src="https://brendanvanson.com/wp-content/uploads/2012/01/Burkina-Faso-Nazinga-Wildlife-Reserve-Elephant-4.jpg"
                 alt="Ranch de Nazinga" class="card-img"
                 onerror="this.src='https://images.unsplash.com/photo-1564760055775-d63b17a55c44?w=400&q=80'">
            <span class="card-tag">Safari</span>
        </div>
        <div class="card-body">
            <h3>Ranch de Nazinga</h3>
            <p>Réserve faunique exceptionnelle abritant les plus grandes populations d'éléphants d'Afrique de l'Ouest. Safari inoubliable.</p>
        </div>
    </div>

    <div class="destination-card">
        <div class="card-img-wrap">
            <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/2/2e/Karfiguéla_Falls.jpg/800px-Karfiguéla_Falls.jpg"
                 alt="Cascades de Karfiguéla" class="card-img"
                 onerror="this.src='https://images.unsplash.com/photo-1518020382113-a7e8fc38eac9?w=400&q=80'">
            <span class="card-tag">Nature</span>
        </div>
        <div class="card-body">
            <h3>Cascades de Karfiguéla</h3>
            <p>Près de Banfora, ces cascades spectaculaires dans un écrin de verdure tropicale offrent un contraste saisissant avec le Sahel.</p>
        </div>
    </div>

    <div class="destination-card">
        <div class="card-img-wrap">
            <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/5/5e/Sindou_peaks.jpg/800px-Sindou_peaks.jpg"
                 alt="Pics de Sindou" class="card-img"
                 onerror="this.src='https://images.unsplash.com/photo-1509316785289-025f5b846b35?w=400&q=80'">
            <span class="card-tag">Géologie</span>
        </div>
        <div class="card-body">
            <h3>Pics de Sindou</h3>
            <p>Formations rocheuses extraordinaires sculptées par l'érosion. Un paysage lunaire et mystique dans la région des Cascades.</p>
        </div>
    </div>

    <div class="destination-card">
        <div class="card-img-wrap">
            <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/e/e2/Bobo-Dioulasso_Grande_Mosquée.jpg/800px-Bobo-Dioulasso_Grande_Mosquée.jpg"
                 alt="Bobo-Dioulasso" class="card-img"
                 onerror="this.src='https://images.unsplash.com/photo-1577083552431-6e5fd01988ec?w=400&q=80'">
            <span class="card-tag">Culture</span>
        </div>
        <div class="card-body">
            <h3>Bobo-Dioulasso</h3>
            <p>Deuxième ville du pays, capitale culturelle avec sa célèbre mosquée soudano-sahélienne et son ambiance artistique unique.</p>
        </div>
    </div>

</div>

<!-- TRADITIONS -->
<h2 class="sous-titre">🎭 Cultures & Traditions</h2>
<div class="traditions-section">
    <p style="color:var(--gris); margin-bottom:20px;">
        Le Burkina Faso compte plus de <strong>60 ethnies</strong>, chacune portant un patrimoine culturel riche et vivant.
    </p>
    <div class="traditions-grid">

        <div class="tradition-item">
            <img src="https://www.fespaco.bf/wp-content/uploads/2023/02/fespaco-2023.jpg"
                 alt="FESPACO" class="trad-img"
                 onerror="this.style.display='none'">
            <h4>🎪 FESPACO</h4>
            <p>Festival Panafricain du Cinéma de Ouagadougou. Biennale de renommée mondiale depuis 1969.</p>
        </div>

        <div class="tradition-item">
            <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/3/3e/Masque_Mossi.jpg/400px-Masque_Mossi.jpg"
                 alt="Art Mossi" class="trad-img"
                 onerror="this.style.display='none'">
            <h4>🎨 Art Mossi</h4>
            <p>Masques sacrés, sculptures en bois, bronzes et poteries. L'art Mossi est reconnu pour sa symbolique spirituelle profonde.</p>
        </div>

        <div class="tradition-item">
            <img src="https://newstories.fr/wp-content/uploads/2021/09/faso-dan-fani.jpg"
                 alt="Faso Dan Fani" class="trad-img"
                 onerror="this.style.display='none'">
            <h4>👘 Faso Dan Fani</h4>
            <p>Tissu traditionnel tissé à la main. Symbole de l'identité burkinabè, porté lors des cérémonies.</p>
        </div>

        <div class="tradition-item">
            <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/b/b1/Balafon.jpg/400px-Balafon.jpg"
                 alt="Balafon" class="trad-img"
                 onerror="this.style.display='none'">
            <h4>🥁 Balafon & Djembé</h4>
            <p>Instruments traditionnels emblématiques. La musique accompagne chaque cérémonie : mariage, initiation, funérailles.</p>
        </div>

        <div class="tradition-item">
            <img src="https://images.unsplash.com/photo-1604329760661-e71dc83f8f26?w=400&q=80"
                 alt="Cuisine burkinabè" class="trad-img"
                 onerror="this.style.display='none'">
            <h4>🍲 Cuisine locale</h4>
            <p>Tô (pâte de mil), riz gras, poulet bicyclette, dolo (bière de mil). Une gastronomie généreuse et savoureuse.</p>
        </div>

        <div class="tradition-item">
            <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/9/9c/Architecture_soudanaise_Burkina.jpg/400px-Architecture_soudanaise_Burkina.jpg"
                 alt="Architecture soudanaise" class="trad-img"
                 onerror="this.style.display='none'">
            <h4>🏘️ Architecture soudanaise</h4>
            <p>Mosquées en banco (argile), cases rondes, greniers à mil ornés. Un patrimoine architectural vivant à préserver.</p>
        </div>

    </div>
</div>

<?php include("footer.php"); ?>
