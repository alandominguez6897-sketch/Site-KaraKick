<main class="PageMain">
    <section class="PageShell">
        <h1 class="PageTitle"><?= htmlspecialchars($songName) ?></h1>

        <div class="Panel ProductPanel">
            <div class="MediaVisual MediaVisualLarge"><span class="MediaVisualIcon">&#9835;</span></div>
            <?php if ($audioUrl): ?>
            <audio
                id="product-audio"
                class="ProductAudio"
                controls
                src="<?= htmlspecialchars($audioUrl) ?>"
                <?= !$isPurchased ? 'controlsList="nodownload" oncontextmenu="return false;"' : '' ?>
            ></audio>
            <p class="AudioNote">
                <?php if ($isPurchased): ?>
                Piste complète achetée
                <?php else: ?>
                Extrait showcase (téléchargement désactivé)
                <?php endif; ?>
            </p>
            <script>
            document.addEventListener('DOMContentLoaded', function(){
                var audio = document.getElementById('product-audio');
                var isPurchased = <?= json_encode($isPurchased) ?>;
                var showcaseUrl = <?= json_encode($audioShowcaseUrl) ?>;
                var noAssistUrl = <?= json_encode($audioNoAssistUrl) ?>;
                var assistUrl   = <?= json_encode($audioAssistUrl) ?>;
                var checkbox    = document.getElementById('vocal-assist-checkbox');

                function updateAudioSource() {
                    if (!isPurchased) {
                        if (showcaseUrl) {
                            audio.src = showcaseUrl;
                        }
                        return;
                    }

                    if (!checkbox) {
                        return;
                    }

                    var wanted = checkbox.checked ? assistUrl : noAssistUrl;
                    if (!wanted) {
                        wanted = noAssistUrl || assistUrl;
                    }

                    if (wanted && audio.src.indexOf(wanted) === -1) {
                        var wasPlaying = !audio.paused;
                        audio.src = wanted;
                        audio.currentTime = 0;
                        if (wasPlaying) {
                            audio.play().catch(function () {});
                        }
                    }
                }

                if (checkbox) {
                    checkbox.addEventListener('change', updateAudioSource);
                }
                updateAudioSource();
            });
            </script>
            <?php else: ?>
            <p class="MutedText">Aperçu audio non disponible.</p>
            <?php endif; ?>
        </div>

        <div class="Panel ProductPanel">
            <h2 class="SectionTitle">Description</h2>
            <p class="ProductDescription"><?= htmlspecialchars($description) ?></p>
        </div>

        <form method="POST" action="/panier/ajouter">
            <input type="hidden" name="song_id" value="<?= $songId ?>">
            <input type="hidden" name="vocal_surcout" value="<?= $surcoutVocal ?>">

            <div class="Panel ProductPanel ProductOptionsStart">
                <h2 class="SectionTitle">Options</h2>
                <label class="OptionLabel">
                    <input type="checkbox" id="vocal-assist-checkbox" name="vocal_assist" value="1"<?= $vocalPreChecked ? ' checked' : '' ?>>
                    <span id="vocal-assist-label">
                        <?php if ($hasPurchasedAssist): ?>
                        Avec assistance vocale
                        <?php else: ?>
                        Avec assistance vocale (+<?= number_format($surcoutVocal, 2, ',', '') ?>€)
                        <?php endif; ?>
                    </span>
                </label>
            </div>

            <div class="Panel ProductPanel" id="purchase-section">
                <div class="SummaryHeader">
                    <h2 class="SectionTitle" id="product-price-display"><?= number_format($prixBase, 2, ',', '') ?>€</h2>
                </div>
                <div class="PriceActionRow">
                    <button class="Button ButtonGradient" id="add-to-cart-btn" type="submit">Ajouter au Panier</button>
                    <a class="Button ButtonLight" href="/panier">Voir Panier</a>
                </div>
            </div>
        </form>

        <script>
        (function () {
            var checkbox  = document.getElementById('vocal-assist-checkbox');
            var display   = document.getElementById('product-price-display');
            var button    = document.getElementById('add-to-cart-btn');
            var section   = document.getElementById('purchase-section');
            var base      = <?= json_encode($prixBase) ?>;
            var surcout   = <?= json_encode($surcoutVocal) ?>;
            var hasPurchasedNoAssist = <?= json_encode($hasPurchasedNoAssist) ?>;
            var hasPurchasedAssist   = <?= json_encode($hasPurchasedAssist) ?>;
            var isInCart             = <?= json_encode($isInCart) ?>;
            var cartHasAssist        = <?= json_encode($cartHasAssist) ?>;

            function updatePrice() {
                var total;
                if (hasPurchasedNoAssist && checkbox.checked) {
                    total = surcout;
                } else {
                    total = checkbox.checked ? base + surcout : base;
                }

                display.textContent = total.toFixed(2).replace('.', ',') + '€';
            }

            function updateButtonState() {
                var checked = checkbox.checked;

                if (hasPurchasedAssist) {
                    button.disabled = true;
                    button.textContent = 'Article déjà acheté';
                    button.style.opacity = '0.6';
                    button.style.cursor = 'not-allowed';
                    return;
                }

                if (hasPurchasedNoAssist && !checked) {
                    button.disabled = true;
                    button.textContent = 'Article déjà acheté';
                    button.style.opacity = '0.6';
                    button.style.cursor = 'not-allowed';
                    return;
                }

                if (isInCart && cartHasAssist) {
                    button.disabled = true;
                    button.textContent = 'Déjà dans le panier';
                    button.style.opacity = '0.6';
                    button.style.cursor = 'not-allowed';
                    return;
                }

                if (isInCart && !cartHasAssist && !checked && !hasPurchasedNoAssist) {
                    button.disabled = true;
                    button.textContent = 'Déjà dans le panier';
                    button.style.opacity = '0.6';
                    button.style.cursor = 'not-allowed';
                    return;
                }

                if ((isInCart && checked) || (hasPurchasedNoAssist && checked)) {
                    button.disabled = false;
                    button.textContent = 'Mettre à jour avec assistance';
                    button.style.opacity = '1';
                    button.style.cursor = 'pointer';
                    return;
                }

                button.disabled = false;
                button.textContent = 'Ajouter au Panier';
                button.style.opacity = '1';
                button.style.cursor = 'pointer';
            }

            function updatePurchaseSection() {
                var checked = checkbox.checked;

                if (hasPurchasedAssist) {
                    section.style.display = 'none';
                    return;
                }

                if (hasPurchasedNoAssist && !checked) {
                    section.style.display = 'none';
                    return;
                }

                section.style.display = '';
            }

            checkbox.addEventListener('change', updatePrice);
            checkbox.addEventListener('change', updateButtonState);
            checkbox.addEventListener('change', updatePurchaseSection);
            updatePrice();
            updateButtonState();
            updatePurchaseSection();
        })();
        </script>

        <script>
        (function () {
            var storageKey = 'product-scroll-<?= (int) $songId ?>';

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

        <section class="ProductSimilar">
            <h2 class="SectionTitle">Produits similaires</h2>
            <div class="MediaGrid">
                <?php foreach ($similarSongs as $similar): ?>
                <a class="MediaCard" href="/produit?id=<?= $similar->id ?>">
                    <div class="MediaVisual MediaVisualLarge"><span class="MediaVisualIcon">&#9835;</span></div>
                    <p class="MediaTitle"><?= htmlspecialchars($similar->artist . ' - ' . $similar->title) ?></p>
                </a>
                <?php endforeach; ?>
            </div>
        </section>
    </section>
</main>
