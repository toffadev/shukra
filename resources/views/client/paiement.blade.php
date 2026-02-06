<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stripe Payment</title>
    <script src="https://js.stripe.com/v3/"></script>

</head>
<body>
<style>
    #payment-request-button {
        width: 200px; /* Ajuste la largeur selon tes besoins */
        height: 50px; /* Ajuste la hauteur selon tes besoins */
        /* Autres styles selon tes besoins */
    }

</style>
<form id="payment-form" action="{{ route('payment.process', ['reference' => $order->reference]) }}" method="POST">
    @csrf

    <div>
        <label for="card-element">
            Credit or Debit Card
        </label>
        <div id="card-element">
            <!-- A Stripe Element will be inserted here. -->
        </div>

        <!-- Used to display form errors. -->
        <div id="card-errors" role="alert"></div>
    </div>
    <button type="submit">Pay Now</button>
</form>

<!-- Bouton pour portefeuille électronique (Apple Pay / Google Pay) -->
<div id="payment-request-button-container">
    <button id="payment-request-button"></button>
</div>
<script>
    // Initialize Stripe with your publishable key
    //var stripe = Stripe('{{ env('STRIPE_KEY') }}');
    var stripe = Stripe('pk_test_51NjQxsJdpxiVKv8FIhBZSX6NAlKXtxlip09yHVmY5duQzh3dmE50wxCmDshuzSGPuOvHgpqLhk8pKG5yIpZ15OxG00tWZbxXGp');
    var elements = stripe.elements();

    // Create an instance of the card Element
    var card = elements.create('card');

    // Add an instance of the card Element into the `card-element` div
    card.mount('#card-element');
    var totalAmountInCents = {{ $order->total_amount * 100 }};

    // Handle real-time validation errors from the card Element
    card.addEventListener('change', function(event) {
        var displayError = document.getElementById('card-errors');
        if (event.error) {
            displayError.textContent = event.error.message;
        } else {
            displayError.textContent = '';
        }
    });

    // Gestion du formulaire de soumission pour la carte
    var form = document.getElementById('payment-form');
    form.addEventListener('submit', function(event) {
        event.preventDefault();

        stripe.createPaymentMethod({
            type: 'card',
            card: card,
        }).then(function(result) {
            if (result.error) {
                var errorElement = document.getElementById('card-errors');
                errorElement.textContent = result.error.message;
            } else {
                stripePaymentMethodHandler(result.paymentMethod.id);
            }
        });

    });

    // Submit the form with the token ID
    function stripePaymentMethodHandler(paymentMethodId) {
        var form = document.getElementById('payment-form');
        var hiddenInput = document.createElement('input');
        hiddenInput.setAttribute('type', 'hidden');
        hiddenInput.setAttribute('name', 'paymentMethodId');
        hiddenInput.setAttribute('value', paymentMethodId);
        form.appendChild(hiddenInput);
        form.submit();
    }

    // Gestion des portefeuilles électroniques avec PaymentRequest API
    var paymentRequest = stripe.paymentRequest({
        country: 'US',
        currency: 'usd',
        total: {
            label: 'Total',
            amount: totalAmountInCents,
        },
        requestPayerName: true,
        requestPayerEmail: true,
    });

    var prButton = elements.create('paymentRequestButton', {
        paymentRequest: paymentRequest,
    });

    // Vérifier si Payment Request Button est disponible
    paymentRequest.canMakePayment().then(function(result) {
        if (result) {
            prButton.mount('#payment-request-button');
        } else {
            document.getElementById('payment-request-button').style.display = 'none';
        }
    });

    // Gérer la demande de paiement
    paymentRequest.on('paymentmethod', function(ev) {
        stripe.confirmCardPayment(
            clientSecret, {
                payment_method: ev.paymentMethod.id
            }
        ).then(function(confirmResult) {
            if (confirmResult.error) {
                ev.complete('fail');
            } else {
                ev.complete('success');
                window.location.href = "/payment/success";
            }
        });
    });

</script>
</body>
</html>
