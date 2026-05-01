<main class="PageMain">
    <section class="NarrowShell">
        <h1 class="PageTitle">Informations Personnelles</h1>
        <div class="Panel InfoPanel">
            <div class="InfoStack">
                <div class="InfoItem">
                    <span class="InfoLabel">Nom Prénom</span>
                    <span class="InfoValue"><?= htmlspecialchars($user->name) ?></span>
                </div>
                <div class="InfoItem">
                    <span class="InfoLabel">Email</span>
                    <span class="InfoValue"><?= htmlspecialchars($user->email) ?></span>
                </div>
                <div class="InfoItem">
                    <span class="InfoLabel">Mot de passe</span>
                    <span class="InfoValue">********</span>
                </div>
                <?php if ($showPhone): ?>
                <div class="InfoItem">
                    <span class="InfoLabel">Téléphone</span>
                    <span class="InfoValue"><?= htmlspecialchars($user->phone ?: '-') ?></span>
                </div>
                <?php endif; ?>
                <?php if ($showCompany): ?>
                <div class="InfoItem">
                    <span class="InfoLabel">Entreprise</span>
                    <span class="InfoValue"><?= htmlspecialchars($user->company ?: '-') ?></span>
                </div>
                <?php endif; ?>
            </div>
        </div>
        <div class="InfoActions">
            <a class="FullButton ButtonGradient" href="/informations/modifier">Modifier mes informations</a>
        </div>
    </section>
</main>
