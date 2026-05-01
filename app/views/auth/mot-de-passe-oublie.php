<main class="PageMain">
    <section class="AuthWrap">
        <div class="Panel AuthCard">
            <h1 class="AuthTitle">Accès au compte</h1>
            <?php if (!empty($error)): ?>
            <p class="AuthError"><?= htmlspecialchars($error) ?></p>
            <?php endif; ?>
            <p class="BodyText" style="margin-bottom:24px;text-align:center">Renseignez votre adresse email, votre nom et votre prénom pour accéder à votre compte.</p>
            <form method="POST" action="/mot-de-passe-oublie">
                <div class="FieldStack">
                    <div>
                        <label for="forgot-email">Email</label>
                        <input id="forgot-email" name="email" type="email" placeholder="votre@email.com" required>
                    </div>
                    <div>
                        <label for="forgot-nom">Nom</label>
                        <input id="forgot-nom" name="nom" type="text" placeholder="Dupont" required>
                    </div>
                    <div>
                        <label for="forgot-prenom">Prénom</label>
                        <input id="forgot-prenom" name="prenom" type="text" placeholder="Jean" required>
                    </div>
                </div>
                <div class="FieldActions">
                    <button class="FullButton ButtonGradient" type="submit">Accéder à mon compte</button>
                    <a class="FullButton ButtonMuted" href="/connexion">Retour à la connexion</a>
                </div>
            </form>
        </div>
    </section>
</main>
