<style>
    /* ...à placer dans <style> ... */
body {
    background: #f6f8fa;
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 0;
}

h2 {
    text-align: center;
    color: #1976d2;
    margin-top: 40px;
    margin-bottom: 28px;
    font-size: 2rem;
    letter-spacing: 1px;
}

form {
    max-width: 350px;
    margin: 0 auto;
    background: #fff;
    border: #125ea7 solid;
    padding: 28px 32px 22px 32px;
    border-radius: 8px;
    box-shadow: 0 2px 12px rgba(0,0,0,0.08);
    display: flex;
    flex-direction: column;
    gap: 16px;
}

input[type="email"],
input[type="password"] {
    padding: 10px 12px;
    border: 1px solid #cfd8dc;
    border-radius: 4px;
    font-size: 15px;
    background: #f6f8fa;
    margin-bottom: 8px;
    transition: border 0.2s;
}

input[type="email"]:focus,
input[type="password"]:focus {
    border-color: #1976d2;
    outline: none;
    background: #fff;
}

button[type="submit"] {
    background: #1976d2;
    color: #fff;
    border: none;
    padding: 11px 0;
    border-radius: 5px;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
    margin-top: 10px;
    transition: background 0.2s;
}

button[type="submit"]:hover {
    background: #125ea7;
}

a {
    display: block;
    text-align: center;
    margin-top: 18px;
    color: #1976d2;
    text-decoration: none;
    font-weight: bold;
    font-size: 15px;
}

a:hover {
    text-decoration: underline;
}
</style>

@extends('layouts.app')

@section('title', 'Connexion')

@section('content')
    <h2>Connexion</h2>
    <form method="POST" action="{{ route('login') }}">
        @csrf
        <input name="email" placeholder="Email" type="email"><br>
        <input name="password" placeholder="Mot de passe" type="password"><br>
        <button type="submit">Se connecter</button>
    </form>
    <a href="{{ route('register') }}">Pas encore inscrit ?</a>
@endsection
