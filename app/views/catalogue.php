<main class="PageMain">
    <section class="PageShell">
        <h1 class="PageTitle">Catalogue</h1>
        <div class="FilterBar">
            <a class="Button ButtonGradient"
               href="/catalogue?filtres=<?= $filtresState ? '' : '1' ?>">
                <?= $filtresState ? 'Fermer filtres' : 'Ouvrir filtres' ?>
            </a>
        </div>

        <?php if ($filtresState): ?>
        <div class="FiltersContainer">
            <h2 class="FiltersTitle">Filtres</h2>
            <div class="FiltersList">
                <?php foreach ($allCategories as $category): ?>
                <a class="FilterChip"
                   href="/catalogue?filtres=1&category=<?= urlencode($category) ?>">
                    <?= htmlspecialchars($category) ?>
                </a>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

        <div class="MediaGrid">
            <?php foreach ($allSongs as $song): ?>
            <a class="MediaCard" href="/produit?id=<?= $song->id ?>">
                <div class="MediaVisual MediaVisualLarge"><span class="MediaVisualIcon">&#9835;</span></div>
                <p class="MediaTitle"><?= htmlspecialchars($song->artist . ' - ' . $song->title) ?></p>
            </a>
            <?php endforeach; ?>
        </div>
    </section>
</main>
