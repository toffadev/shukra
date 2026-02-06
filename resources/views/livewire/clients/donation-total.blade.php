{{--<div>
    <h3>Montant collecté jusqu'à présent : <span id="fund-amount">{{ number_format($totalDonations, 2) }}</span>€</h3>
</div>--}}
<div class="card shadow-sm border-0 mt-4">
    <div class="card-body text-center">
        <h3 class="card-title text-primary fw-bold mb-3">Montant collecté jusqu'à présent</h3>
        <p class="display-4 text-success fw-bold mb-0">
            <span id="fund-amount">{{ number_format($totalDonations, 2) }}</span> €
        </p>
        <p class="text-muted">Merci pour votre soutien continu !</p>
    </div>
</div>
