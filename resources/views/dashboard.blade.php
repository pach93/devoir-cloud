@extends('layouts.app')

@section('title', 'Dashboard - UAHB Cloud Academy')

@section('content')
<div id="app">
  <aside class="sidebar">
    <div class="sb-logo">
      <div class="sb-logo-mark">UA</div>
      <div>
        <div class="sb-logo-text">UAHB Cloud</div>
        <div class="sb-logo-sub">Academy · Hamadou Ampathé Ba</div>
      </div>
    </div>
    <div class="sb-user">
      <div class="sb-avatar" id="sb-av">{{ strtoupper(substr(auth()->user()->firstname, 0, 1).substr(auth()->user()->lastname, 0, 1)) }}</div>
      <div style="flex:1;overflow:hidden">
        <div class="sb-uname" id="sb-name">{{ auth()->user()->firstname }} {{ auth()->user()->lastname }}</div>
        <div style="font-size:10px;color:var(--text3)" id="sb-class">{{ auth()->user()->classe ?? '—' }}</div>
      </div>
      <div class="sb-role {{ auth()->user()->role === 'admin' ? 'admin' : (auth()->user()->niveau === 'master' ? 'master' : 'bachelor') }}" id="sb-role-badge">
        {{ auth()->user()->role === 'admin' ? 'Admin' : (auth()->user()->niveau === 'master' ? 'Master' : 'Bachelor') }}
      </div>
    </div>
    <div class="nav-sec">
      <div class="nav-lbl">Étudiant</div>
      <div class="nav-item active" id="nav-dashboard"><span class="nav-icon">📊</span>Tableau de bord</div>
      <div class="nav-item" id="nav-quiz"><span class="nav-icon">🎯</span>Passer un quiz</div>
      <div class="nav-item" id="nav-history"><span class="nav-icon">📋</span>Mes résultats</div>
    </div>
    <div class="nav-sec" id="nav-admin-sec" style="display:{{ auth()->user()->role === 'admin' ? 'block' : 'none' }}">
      <div class="nav-lbl">Administration</div>
      <a class="nav-item" id="nav-admin-users" href="{{ route('admin.users') }}"><span class="nav-icon">👥</span>Étudiants</a>
      <div class="nav-item" id="nav-admin-perf"><span class="nav-icon">📈</span>Performances</div>
      <div class="nav-item" id="nav-admin-sessions"><span class="nav-icon">🗃️</span>Toutes sessions</div>
    </div>
    <div class="sb-bottom">
      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button class="btn-logout" type="submit">↩ Déconnexion</button>
      </form>
    </div>
  </aside>

  <main class="main">
    <div class="topbar">
      <div class="topbar-title" id="page-title">Tableau de bord</div>
      <div class="topbar-right">
        <div class="xp-badge">Niv. <span id="hdr-lvl">{{ floor((auth()->user()->xp ?? 0) / 500) + 1 }}</span></div>
        <div class="xp-badge"><span id="hdr-xp">{{ auth()->user()->xp ?? 0 }}</span> XP</div>
      </div>
    </div>

    <div id="screen-dashboard" class="screen active">
      <div class="sec-title" id="dash-title">Bonjour 👋</div>
      <div class="sec-sub" id="dash-sub">Bienvenue sur UAHB Cloud Academy.</div>
      <div class="grid-4" id="dash-stats"></div>
      <div class="grid-2">
        <div class="card"><div class="card-title">Progression par thème</div><div id="dash-topics"></div></div>
        <div class="card"><div class="card-title">Sessions récentes</div><div id="dash-recent"></div></div>
      </div>
    </div>

    <div id="screen-quiz" class="screen">
      <div id="qz-setup">
        <div class="quiz-config-card">
          <div class="qcfg-title">Configurer votre quiz</div>
          <div class="qcfg-sub">Sélectionnez les thèmes, votre niveau et les paramètres de session</div>
          <div class="card-title" style="margin-bottom:.6rem">Thèmes <span style="color:var(--text3);font-weight:400;text-transform:none;letter-spacing:0;font-size:11px">(cliquez pour sélectionner / désélectionner)</span></div>
          <div class="topic-grid" id="topic-chips"></div>
          <div class="cfg-row">
            <div>
              <div class="cfg-lbl">Nb de questions</div>
              <select class="cfg-sel" id="cfg-n">
                <option value="10">10 questions (~15 min)</option>
                <option value="20" selected>20 questions (~30 min)</option>
                <option value="30">30 questions (~1h)</option>
                <option value="40">40 questions (2h exam)</option>
              </select>
            </div>
            <div>
              <div class="cfg-lbl">Durée</div>
              <select class="cfg-sel" id="cfg-t">
                <option value="900">15 minutes</option>
                <option value="1800">30 minutes</option>
                <option value="3600">1 heure</option>
                <option value="7200" selected>2 heures</option>
                <option value="0">Sans limite</option>
              </select>
            </div>
            <div>
              <div class="cfg-lbl">Mode</div>
              <select class="cfg-sel" id="cfg-m">
                <option value="train" selected>Entraînement (correction immédiate)</option>
                <option value="exam">Examen (correction à la fin)</option>
              </select>
            </div>
          </div>
          <div class="cfg-row" style="margin-bottom:1.5rem">
            <div>
              <div class="cfg-lbl">Niveau</div>
              <select class="cfg-sel" id="cfg-lvl">
                <option value="all" selected>Tous niveaux</option>
                <option value="easy">Bachelor — Fondamentaux</option>
                <option value="medium">Bachelor/Master — Intermédiaire</option>
                <option value="hard">Master — Avancé</option>
              </select>
            </div>
            <div>
              <div class="cfg-lbl">Ordre</div>
              <select class="cfg-sel" id="cfg-ord">
                <option value="random" selected>Aléatoire</option>
                <option value="topic">Par thème</option>
              </select>
            </div>
            <div style="display:flex;align-items:flex-end">
              <div id="qz-count-info" style="font-size:13px;color:var(--text2);padding-bottom:9px;font-weight:500">— questions disponibles</div>
            </div>
          </div>
          <button class="btn-launch" type="button">🚀 Démarrer le quiz</button>
        </div>
      </div>
      <div id="qz-active" style="display:none">
        <div class="quiz-hdr">
          <span class="qh-counter" id="qh-ctr">1/20</span>
          <div class="qh-prog"><div class="qh-fill" id="qh-fill" style="width:5%"></div></div>
          <div class="qh-timer" id="qh-timer">—</div>
          <span class="qh-score" id="qh-score">0 pts</span>
        </div>
        <div class="q-wrap">
          <div id="q-render"></div>
          <div class="quiz-nav">
            <button class="btn btn-secondary" id="btn-prev" type="button">← Précédent</button>
            <button class="btn btn-primary" id="btn-next" type="button">Suivant →</button>
          </div>
        </div>
      </div>
    </div>

    <div id="screen-history" class="screen">
      <div class="sec-title">Mes résultats</div>
      <div class="sec-sub">Historique complet de vos sessions de quiz</div>
      <div class="card"><div id="hist-tbl"></div></div>
    </div>

    <div id="screen-result" class="screen">
      <div class="res-hero">
        <div style="display:inline-block;background:var(--uahb-light);color:var(--uahb);font-size:11px;font-weight:700;padding:4px 14px;border-radius:20px;margin-bottom:1rem;letter-spacing:.5px;border:1px solid rgba(26,138,74,0.2)">UAHB CLOUD ACADEMY · RÉSULTATS</div>
        <div class="res-grade" id="rg"></div>
        <div class="res-mention" id="rm"></div>
        <div class="res-detail" id="rd"></div>
        <div class="res-stats">
          <div class="rs-box"><div class="rs-val" id="rs-c" style="color:var(--green)">0</div><div class="rs-lbl">Correctes</div></div>
          <div class="rs-box"><div class="rs-val" id="rs-w" style="color:var(--red)">0</div><div class="rs-lbl">Incorrectes</div></div>
          <div class="rs-box"><div class="rs-val" id="rs-t">—</div><div class="rs-lbl">Temps</div></div>
          <div class="rs-box"><div class="rs-val" id="rs-xp" style="color:var(--uahb)">+0</div><div class="rs-lbl">XP gagnés</div></div>
        </div>
      </div>
      <div class="card" style="max-width:760px;margin:0 auto 1.25rem"><div class="card-title">Performance par thème</div><div id="res-topics"></div></div>
      <div style="max-width:760px;margin:0 auto;display:flex;gap:10px">
        <button class="btn btn-primary" type="button">🔄 Nouveau quiz</button>
        <button class="btn btn-secondary" type="button">📊 Tableau de bord</button>
      </div>
    </div>

    <div id="screen-admin-users" class="screen">
      <div class="sec-title">Gestion des étudiants</div>
      <div class="sec-sub">Inscrire et gérer les comptes Bachelor &amp; Master</div>
      <div class="toolbar">
        <input id="user-search" class="search-bar" type="text" placeholder="🔍 Rechercher un étudiant...">
        <div style="display:flex;gap:8px;flex-wrap:wrap">
          <select class="cfg-sel" id="filter-niveau" style="width:160px">
            <option value="">Tous niveaux</option>
            <option value="bachelor">Bachelor</option>
            <option value="master">Master</option>
          </select>
          <select class="cfg-sel" id="filter-promo" style="width:175px">
            <option value="">Toutes promos</option>
          </select>
          <button class="btn btn-primary" type="button">+ Ajouter étudiant</button>
        </div>
      </div>
      <div class="card"><div id="users-tbl"></div></div>
    </div>

    <div id="screen-admin-perf" class="screen">
      <div class="sec-title">Performances globales</div>
      <div class="sec-sub">Vue d'ensemble des résultats Bachelor &amp; Master</div>
      <div class="grid-4" id="adm-stats"></div>
      <div class="grid-2">
        <div class="card"><div class="card-title">🏆 Classement général</div><div id="ranking-list"></div></div>
        <div class="card"><div class="card-title">📊 Réussite par thème</div><div id="topic-success"></div></div>
      </div>
      <div class="grid-2">
        <div class="card"><div class="card-title">🎓 Bachelor — Résultats</div><div id="bachelor-stats"></div></div>
        <div class="card"><div class="card-title">🏅 Master — Résultats</div><div id="master-stats"></div></div>
      </div>
      <div class="card"><div class="card-title">Détail par étudiant</div><div id="student-stats-tbl"></div></div>
    </div>

    <div id="screen-admin-sessions" class="screen">
      <div class="sec-title">Toutes les sessions</div>
      <div class="sec-sub">Historique complet de toutes les sessions</div>
      <div class="toolbar">
        <input id="sess-search" class="search-bar" type="text" placeholder="🔍 Rechercher un étudiant...">
        <div style="display:flex;gap:8px;flex-wrap:wrap">
          <select class="cfg-sel" id="sess-filter-niveau" style="width:140px">
            <option value="">Tous niveaux</option>
            <option value="bachelor">Bachelor</option>
            <option value="master">Master</option>
          </select>
          <select class="cfg-sel" id="sess-filter-status" style="width:150px">
            <option value="">Tous statuts</option>
            <option value="pass">✓ Réussi (≥10)</option>
            <option value="fail">✗ Échoué (&lt;10)</option>
          </select>
          <select class="cfg-sel" id="sess-filter-topic" style="width:160px">
            <option value="">Tous thèmes</option>
          </select>
        </div>
      </div>
      <div class="card"><div id="all-sessions-tbl"></div></div>
    </div>
  </main>
</div>

<div class="modal-overlay" id="modal-user">
  <div class="modal">
    <div class="modal-title" id="modal-user-title">Nouvel étudiant</div>
    <input type="hidden" id="mu-id">
      <div class="form-row">
      <div class="form-group"><label class="form-label" for="mu-firstname">Prénom</label><input id="mu-firstname" class="form-input" type="text" placeholder="Amadou"></div>
      <div class="form-group"><label class="form-label" for="mu-lastname">Nom</label><input id="mu-lastname" class="form-input" type="text" placeholder="Diallo"></div>
    </div>
    <div class="form-group"><label class="form-label" for="mu-login">Identifiant de connexion</label><input id="mu-login" class="form-input" type="text" placeholder="amadou.diallo"></div>
    <div class="form-row">
      <div class="form-group"><label class="form-label" for="mu-pass">Mot de passe</label><input id="mu-pass" class="form-input" type="text" placeholder="vide = garder l'actuel"></div>
      <div class="form-group"><label class="form-label" for="mu-niveau">Niveau</label>
        <select class="form-input cfg-sel" id="mu-niveau">
          <option value="bachelor">Bachelor</option>
          <option value="master">Master</option>
        </select>
      </div>
    </div>
    <div class="form-row">
      <div class="form-group"><label class="form-label" for="mu-class">Classe / Promotion</label><input id="mu-class" class="form-input" type="text" placeholder="L3 Info 2024-25 ou M1 Cloud"></div>
      <div class="form-group"><label class="form-label" for="mu-role">Rôle</label>
        <select class="form-input cfg-sel" id="mu-role">
          <option value="student">Étudiant</option>
          <option value="admin">Admin / Enseignant</option>
        </select>
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-secondary" type="button">Annuler</button>
      <button class="btn btn-primary" type="button">Enregistrer</button>
    </div>
  </div>
</div>

<div class="modal-overlay" id="modal-detail">
  <div class="modal" style="max-width:600px">
    <div class="modal-title" id="md-title">Détail étudiant</div>
    <div id="md-content"></div>
    <div class="modal-footer">
      <button class="btn btn-secondary" type="button">Fermer</button>
    </div>
  </div>
</div>
@endsection
