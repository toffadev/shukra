@extends('composants.layouts.app')
@section('content')
    <div class="container text-center py-5">
        <i class="fa fa-check-circle fa-5x text-success mb-3"></i>
        <h1>Donation réussi</h1>
        <p class="lead">Votre donation a été recu et traité avec succès.</p>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <p>Merci pour votre don. Vous recevrez une confirmation par e-mail.</p>
        <p>Si vous avez des questions, contactez-nous à <a href="mailto:support@example.com">support@example.com</a>.</p>

        <a href="{{ url('/') }}" class="btn btn-primary mt-4">Retour à l'accueil</a>
    </div>

    <script>
        setTimeout(function() {
            window.location.href = "{{ url('/') }}";
        }, 5000);
    </script>
@endsection
