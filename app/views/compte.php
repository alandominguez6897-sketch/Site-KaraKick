<main class="PageMain">
    <section class="PageShell">
        <h1 class="PageTitle">Mon Compte</h1>

        <div class="Panel PurchasePanel">
            <h2 class="PanelHeading"><span class="IconMark">&#128717;</span><span>Vos achats</span></h2>
            <?php if (empty($recentPurchases)): ?>
            <p class="MutedText">Aucun achat pour le moment.</p>
            <?php else: ?>
            <?php foreach ($recentPurchases as $purchase): ?>
            <a class="PurchaseLink" href="/produit?id=<?= (int) $purchase['songId'] ?>">
                <div class="PurchaseCard">
                    <div class="PurchaseThumb"><span class="MediaVisualIcon">&#9835;</span></div>
                    <div class="PurchaseText">
                        <span class="PurchaseTitle"><?= htmlspecialchars($purchase['song']) ?></span>
                        <span class="PurchaseMeta">Acheté</span>
                    </div>
                </div>
            </a>
            <?php endforeach; ?>
            <?php endif; ?>
            <a class="FullButton ButtonGradient" href="/achats">Voir tous les achats</a>
        </div>

        <div class="ShortcutGrid">
            <a class="ShortcutCard" href="/panier"><span class="SmallIcon">&#128722;</span><span>Voir mon panier</span></a>
            <a class="ShortcutCard" href="/informations"><span class="SmallIcon">&#9711;</span><span>Informations personnelles</span></a>
            <a class="ShortcutCard" href="/catalogue"><span class="SmallIcon">&#9835;</span><span>Voir le catalogue</span></a>
        </div>

        <div class="Panel" style="margin-top:40px;border-color:#7a2030">
            <h2 class="SectionTitle" style="font-size:1.3rem;color:#ff6b6b">Zone de danger</h2>
            <p class="BodyText" style="margin-bottom:22px">La suppression de votre compte est définitive. Toutes vos données personnelles seront effacées conformément à la RGPD.</p>
            <form method="POST" action="/compte/supprimer" onsubmit="return confirm('Supprimer définitivement votre compte\u00a0? Cette action est irréversible.')">
                <button class="Button ButtonMuted" type="submit" style="background:#7a2030;color:#ffffff">Supprimer mon compte</button>
            </form>
        </div>
    </section>
</main>
