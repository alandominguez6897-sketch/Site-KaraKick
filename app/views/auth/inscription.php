<main class="PageMain">
    <section class="AuthWrap">
        <div class="Panel AuthCard">
            <h1 class="AuthTitle">Inscrivez-vous</h1>
            <?php if (!empty($error)): ?>
            <p class="AuthError"><?= htmlspecialchars($error) ?></p>
            <?php endif; ?>
            <form method="POST" action="/inscription">
                <div class="FieldStack">
                    <div>
                        <label for="signup-prenom">Prénom</label>
                        <input id="signup-prenom" name="prenom" type="text" placeholder="Jean" required>
                    </div>
                    <div>
                        <label for="signup-nom">Nom</label>
                        <input id="signup-nom" name="nom" type="text" placeholder="Dupont" required>
                    </div>
                    <div>
                        <label for="signup-email">Email</label>
                        <input id="signup-email" name="email" type="email" placeholder="votre@email.com" required>
                    </div>
                    <div>
                        <label for="signup-password">Mot de passe</label>
                        <input id="signup-password" name="password" type="password" placeholder="........" required>
                    </div>
                </div>
                <div style="margin-top:18px;display:flex;align-items:flex-start;gap:12px">
                    <input id="cgv-consent" name="cgv_consent" type="checkbox" style="width:20px;height:20px;margin-top:2px;flex-shrink:0" required>
                    <label for="cgv-consent" style="font-size:0.95rem;font-weight:400;color:var(--muted);line-height:1.5">
                        J'ai lu et j'accepte les <a href="/legal/cgv" target="_blank" style="color:var(--title-start);text-decoration:underline">Conditions Générales de Vente</a>
                        et la <a href="/legal/politique-confidentialite" target="_blank" style="color:var(--title-start);text-decoration:underline">Politique de Confidentialité</a>.
                    </label>
                </div>
                <div class="FieldActions">
                    <button class="FullButton ButtonGradient" type="submit">S'inscrire</button>
                    <a class="FullButton ButtonLight" href="/connexion">Déjà un compte ?</a>
                </div>
            </form>
        </div>
    </section>
</main>
