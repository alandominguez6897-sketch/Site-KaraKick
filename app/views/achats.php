<main class="PageMain">
    <section class="PageShell">
        <h1 class="PageTitle">Mes Achats</h1>
        <div class="Panel">
            <?php if (empty($purchases)): ?>
            <p class="MutedText">Aucun achat pour le moment.</p>
            <?php else: ?>
            <?php foreach ($purchases as $item): ?>
            <a class="PurchaseLink" href="/produit?id=<?= (int) $item['songId'] ?>">
                <div class="PurchaseCard">
                    <div class="PurchaseThumb"><span class="MediaVisualIcon">&#9835;</span></div>
                    <div class="PurchaseText">
                        <span class="PurchaseTitle"><?= htmlspecialchars($item['song']) ?></span>
                        <span class="PurchaseMeta">Acheté le <?= htmlspecialchars($item['date']) ?></span>
                    </div>
                </div>
            </a>
            <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </section>
</main>
