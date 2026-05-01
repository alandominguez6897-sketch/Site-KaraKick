<main class="PageMain">
    <section class="HeroBanner">
        <div class="HeroContent">
            <h1 class="HeroTitle">Kick the Music,<span class="HeroTitleAccent">Sing the Hit</span></h1>
            <p class="HeroLead">Plonge dans l'univers du karaoké avec des milliers de chansons, et une ambiance de concert unique.</p>
            <div class="HeroButtonRow">
                <a class="Button ButtonLight HeroButton" href="/catalogue"><span>&#9655;</span><span>Découvrir le catalogue</span></a>
            </div>
        </div>
    </section>

    <section class="PageShell HomePopular">
        <h2 class="PageTitle">Produits Populaires</h2>
        <div class="MediaGrid">
            <?php foreach ($popularSongs as $song): ?>
            <a class="MediaCard" href="/produit?id=<?= $song->id ?>">
                <div class="MediaVisual MediaVisualLarge"><span class="MediaVisualIcon">&#9835;</span></div>
                <p class="MediaTitle"><?= htmlspecialchars($song->artist . ' - ' . $song->title) ?></p>
            </a>
            <?php endforeach; ?>
        </div>
        <div class="CenterAction">
            <a class="Button ButtonGradient" href="/catalogue">Voir catalogue</a>
        </div>
    </section>
</main>
