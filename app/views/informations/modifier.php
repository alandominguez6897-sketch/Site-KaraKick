<main class="PageMain">
    <section class="AuthWrap">
        <div class="Panel AuthCard">
            <h1 class="AuthTitle">Modifier mes informations</h1>
            <?php if (!empty($error)): ?>
            <p class="AuthError"><?= htmlspecialchars($error) ?></p>
            <?php endif; ?>
            <form method="POST" action="/informations/modifier">
                <div class="FieldStack">
                    <div>
                        <label for="identity-prenom">Prénom <span class="RequiredStar">*</span></label>
                        <input id="identity-prenom" name="prenom" type="text" value="<?= htmlspecialchars(explode(' ', $user->name, 2)[0]) ?>" required>
                    </div>
                    <div>
                        <label for="identity-nom">Nom <span class="RequiredStar">*</span></label>
                        <input id="identity-nom" name="nom" type="text" value="<?= htmlspecialchars(explode(' ', $user->name, 2)[1] ?? '') ?>" required>
                    </div>
                    <div>
                        <label for="identity-email">Email <span class="RequiredStar">*</span></label>
                        <input id="identity-email" name="email" type="email" value="<?= htmlspecialchars($user->email) ?>" required>
                    </div>
                    <div class="PasswordField">
                        <label for="identity-password">Mot de passe</label>
                        <div class="PasswordWrap">
                            <input id="identity-password" name="password" type="password" placeholder="Laisser vide pour ne pas changer">
                            <button type="button" class="EyeBtn" onclick="(function(){var i=document.getElementById('identity-password');i.type=i.type==='password'?'text':'password'})()" aria-label="Afficher/Masquer">&#128065;</button>
                        </div>
                    </div>
                    <?php if ($showPhone): ?>
                    <div>
                        <label for="identity-phone">Téléphone</label>
                        <input id="identity-phone" name="phone" type="text" value="<?= htmlspecialchars($user->phone) ?>">
                    </div>
                    <?php endif; ?>
                    <?php if ($showCompany): ?>
                    <div>
                        <label for="identity-company">Entreprise</label>
                        <input id="identity-company" name="company" type="text" value="<?= htmlspecialchars($user->company) ?>" placeholder="-">
                    </div>
                    <?php endif; ?>
                </div>
                <div class="FieldActions">
                    <button class="FullButton ButtonGradient" type="submit">Valider les modifications</button>
                    <a class="FullButton ButtonLight" href="/informations">Annuler</a>
                </div>
            </form>
        </div>
    </section>
</main>
