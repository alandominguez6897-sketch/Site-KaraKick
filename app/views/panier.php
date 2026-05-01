<main class="PageMain">
    <section class="PageShell">
        <h1 class="PageTitle">Mon Panier</h1>

        <div class="Panel CartPanel">
            <h2 class="SectionTitle">Articles</h2>
            <div class="CartRows">
                <?php if (empty($cartItems)): ?>
                <p class="MutedText">Votre panier est vide.</p>
                <?php else: ?>
                <?php foreach ($cartItems as $index => $item): ?>
                <article class="CartRow">
                    <a class="CartProductLink" href="/produit?id=<?= $item['SongId'] ?><?= $item['VocalAssist'] ? '&vocal=1' : '' ?>">
                        <div class="CartMeta">
                            <span class="ItemTitle"><?= htmlspecialchars($item['titre']) ?> - <?= htmlspecialchars($item['artiste']) ?></span>
                            <span class="ItemSubtext"><?= $item['VocalAssist'] ? htmlspecialchars($item['optionLibelle'] ?? 'Avec assistance vocale') : 'Sans assistance vocale' ?></span>
                        </div>
                        <span class="CartPrice"><?= number_format($item['prixTotal'], 2, ',', '') ?>€</span>
                    </a>
                    <div class="CartSide">
                        <form method="POST" action="/panier/supprimer">
                            <input type="hidden" name="index" value="<?= $index ?>">
                            <button class="DeleteButton" type="submit"
                                    aria-label="Supprimer <?= htmlspecialchars($item['titre']) ?> du panier">
                                <span class="DeleteIcon">&#128465;</span>
                            </button>
                        </form>
                    </div>
                </article>
                <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

        <div class="Panel">
            <div class="SummaryHeader">
                <h2 class="SectionTitle">Total</h2>
                <span class="TotalPrice"><?= number_format($cartTotal, 2, ',', '') ?>€</span>
            </div>
            <?php if (empty($cartItems)): ?>
            <span class="FullButton ButtonMuted DisabledButton" aria-disabled="true">Aucun article à payer</span>
            <?php else: ?>
            <a class="FullButton ButtonGradient" href="/paiement">Passer au paiement</a>
            <?php endif; ?>
        </div>

        <script>
        (function () {
            var storageKey = 'cart-scroll';

            function saveScroll() {
                sessionStorage.setItem(storageKey, String(window.scrollY || 0));
            }

            var saved = sessionStorage.getItem(storageKey);
            if (saved !== null) {
                window.scrollTo(0, parseInt(saved, 10) || 0);
            }

            window.addEventListener('beforeunload', saveScroll);
            window.addEventListener('scroll', saveScroll, { passive: true });
        })();
        </script>
    </section>
</main>
