<style>
    
body {
    background: linear-gradient(120deg, #1976d2 0%, #43a047 100%);
    font-family: 'Segoe UI', Arial, sans-serif;
    margin: 0;
    padding: 0;
    min-height: 100vh;
}

.container-welcome {
    max-width: 480px;
    margin: 80px auto 0 auto;
    background: #fff;
    border-radius: 14px;
    box-shadow: 0 4px 24px rgba(25, 118, 210, 0.10);
    padding: 48px 36px 36px 36px;
    text-align: center;
}

h1 {
    color: #1976d2;
    font-size: 2.3rem;
    margin-bottom: 22px;
    letter-spacing: 1px;
    font-weight: 700;
}

p {
    color: #333;
    font-size: 1.15rem;
    margin-bottom: 0;
}

@media (max-width: 600px) {
    .container-welcome {
        padding: 28px 10px 24px 10px;
        margin-top: 40px;
    }
    h1 {
        font-size: 1.4rem;
    }
    p {
        font-size: 1rem;
    }
}
</style>

@extends('layouts.app')

@section('title', 'Page d’accueil')

@section('content')
    <h1>Bienvenue sur ton application de Football</h1>

    <p>Cliquez sur les liens ci-dessus pour vous connecter ou vous inscrire.</p>

@endsection
