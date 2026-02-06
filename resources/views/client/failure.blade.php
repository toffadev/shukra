@extends('composants.layouts.app')
@section('content')
    <div class="container text-center py-5">
        <i class="fa fa-times-circle fa-5x text-danger mb-3"></i>
        <h1>Échec du paiement</h1>

        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        <p class="lead">Une erreur est survenue lors du traitement de votre paiement.</p>
        <p>Veuillez essayer à nouveau ou contacter notre support si le problème persiste.</p>
        <p>Contactez-nous à <a href="mailto:support@example.com">support@example.com</a>.</p>

        <a href="{{ route('checkout') }}" class="btn btn-warning mt-4">Réessayer</a>
        <a href="{{ route('index') }}" class="btn btn-secondary mt-4">Retour à l'accueil</a>
    </div>

    <script>
        setTimeout(function() {
            window.location.href = "{{ url('/') }}";
        }, 5000);
    </script>
@endsection
