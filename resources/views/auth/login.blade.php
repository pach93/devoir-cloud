@extends('layouts.guest')

@section('title', 'Connexion - UAHB Cloud Academy')

@section('content')
<div id="page-login">
    <div class="login-left">
        <div class="ll-deco">UAHB</div>
        <div class="ll-logo">
            <div class="ll-logo-mark">UA</div>
            <div>
                <div class="ll-logo-text">UAHB Cloud Academy</div>
                <div class="ll-logo-sub">Universite Hamadou Ampathe Ba · Plateforme Quiz</div>
            </div>
        </div>
        <div class="ll-tagline">Formez-vous au <em>Cloud &amp; DevOps</em><br>a l'universite.</div>
        <div class="ll-desc">
            Plateforme officielle de revision et d'evaluation Cloud & DevOps pour les etudiants de l'Universite Hamadou Ampathe Ba.
            Quiz adaptatifs par niveau, suivi de progression et tableau de bord enseignant.
        </div>
        <div class="ll-levels">
            <div class="ll-level ll-level-bachelor">Bachelor (L1-L3)</div>
            <div class="ll-level ll-level-master">Master (M1-M2)</div>
        </div>
        <div class="ll-topics">
            <span class="ll-topic">Cloud Public/Prive</span>
            <span class="ll-topic">IAM &amp; Securite</span>
            <span class="ll-topic">EC2 &amp; Compute</span>
            <span class="ll-topic">VPC &amp; Reseau</span>
            <span class="ll-topic">Docker &amp; Podman</span>
            <span class="ll-topic">Terraform &amp; IaC</span>
        </div>
    </div>

    <div class="login-right">
        <div class="login-box">
            <div class="lr-badge">UAHB · Cloud Academy</div>
            <div class="lr-title">Connexion</div>
            <div class="lr-sub">Entrez vos identifiants pour acceder a la plateforme de revision.</div>

            @if ($errors->any())
                <div class="login-err">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('login.attempt') }}">
                @csrf
                <div class="form-group">
                    <label class="form-label" for="login">Identifiant</label>
                    <input id="login" name="login" class="form-input" type="text" placeholder="prenom.nom ou admin" value="{{ old('login') }}" required autofocus>
                </div>
                <div class="form-group">
                    <label class="form-label" for="password">Mot de passe</label>
                    <input id="password" name="password" class="form-input" type="password" placeholder="********" required>
                </div>
                <button class="btn-login" type="submit">Se connecter</button>
            </form>

            <div class="login-hint">Compte admin par defaut : <b>admin</b> / <b>uahb2024</b></div>
        </div>
    </div>
</div>
@endsection
