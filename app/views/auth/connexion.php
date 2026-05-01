<main class="PageMain">
    <section class="AuthWrap">
        <div class="Panel AuthCard">
            <h1 class="AuthTitle">Connectez-vous</h1>
            <?php if (!empty($error)): ?>
            <p class="AuthError"><?= htmlspecialchars($error) ?></p>
            <?php endif; ?>
            <form method="POST" action="/connexion">
                <div class="FieldStack">
                    <div>
                        <label for="login-email">Email</label>
                        <input id="login-email" name="email" type="email" placeholder="votre@email.com" required>
                    </div>
                    <div>
                        <label for="login-password">Mot de passe</label>
                        <input id="login-password" name="password" type="password" placeholder="........" required>
                    </div>
                </div>
                <div class="FieldActions">
                    <a class="ForgotLink" href="/mot-de-passe-oublie">Mot de passe oublié ?</a>
                    <button class="FullButton ButtonGradient" type="submit">Connexion</button>
                    <a class="FullButton ButtonLight" href="/inscription">Inscription</a>
                </div>
            </form>
        </div>
    </section>
</main>
