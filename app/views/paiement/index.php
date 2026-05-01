<main class="PageMain">
    <section class="PaymentWrap">
        <h1 class="PageTitle">Paiement</h1>
        <div class="Panel PaymentPanel">
            <h2 class="SectionTitle">Informations de paiement</h2>
            <div class="PaymentGrid">
                <div class="PaymentField PaymentFieldFull">
                    <label for="card-number">Numéro de carte</label>
                    <input id="card-number" type="text" placeholder="1234 5678 9012 3456">
                </div>
                <div class="PaymentField">
                    <label for="card-expiration">Date d'expiration</label>
                    <input id="card-expiration" type="text" placeholder="MM/AA">
                </div>
                <div class="PaymentField">
                    <label for="card-cvv">CVV</label>
                    <input id="card-cvv" type="text" placeholder="123">
                </div>
                <div class="PaymentField PaymentFieldFull">
                    <label for="card-name">Nom sur la carte</label>
                    <input id="card-name" type="text" placeholder="Jean Dupont">
                </div>
            </div>
        </div>
        <div class="Panel">
            <div class="SummaryHeader">
                <h2 class="SectionTitle">Total</h2>
                <span class="TotalPrice"><?= number_format((float) $cartTotal, 2, ',', '') ?>€</span>
            </div>
            <a class="FullButton ButtonGradient" href="/paiement/confirmation">Payer</a>
        </div>
    </section>
</main>
