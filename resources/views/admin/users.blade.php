@extends('layouts.app')

@section('title', 'Etudiants - UAHB Cloud Academy')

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
      <div class="sb-avatar">{{ strtoupper(substr(auth()->user()->firstname, 0, 1).substr(auth()->user()->lastname, 0, 1)) }}</div>
      <div style="flex:1;overflow:hidden">
        <div class="sb-uname">{{ auth()->user()->firstname }} {{ auth()->user()->lastname }}</div>
        <div style="font-size:10px;color:var(--text3)">{{ auth()->user()->classe ?? '—' }}</div>
      </div>
      <div class="sb-role admin">Admin</div>
    </div>
    <div class="nav-sec">
      <div class="nav-lbl">Étudiant</div>
      <a class="nav-item" href="{{ route('dashboard') }}"><span class="nav-icon">📊</span>Tableau de bord</a>
    </div>
    <div class="nav-sec">
      <div class="nav-lbl">Administration</div>
      <a class="nav-item active" href="{{ route('admin.users') }}"><span class="nav-icon">👥</span>Étudiants</a>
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
      <div class="topbar-title">Liste des étudiants</div>
      <div class="topbar-right">
        <div class="xp-badge">Total <span id="users-total">{{ $users->total() }}</span></div>
      </div>
    </div>

    <div class="screen active">
      <div class="sec-title">Gestion des étudiants</div>
      <div class="sec-sub">Utilisateurs chargés depuis la base de données.</div>

      @if (session('status'))
        <div class="card" style="margin-bottom:12px;color:var(--green);">{{ session('status') }}</div>
      @endif

      <form method="GET" class="toolbar">
        <input name="q" value="{{ request('q') }}" class="search-bar" type="text" placeholder="Rechercher un étudiant...">
        <div style="display:flex;gap:8px;flex-wrap:wrap">
          <select class="cfg-sel" name="niveau" style="width:160px">
            <option value="">Tous niveaux</option>
            <option value="bachelor" @selected(request('niveau') === 'bachelor')>Bachelor</option>
            <option value="master" @selected(request('niveau') === 'master')>Master</option>
            <option value="admin" @selected(request('niveau') === 'admin')>Admin</option>
          </select>
          <button class="btn btn-primary" type="submit">Filtrer</button>
          <button class="btn btn-secondary" type="button" onclick="openUserModal()">+ Ajouter étudiant</button>
        </div>
      </form>

      <div class="card">
        <table class="tbl">
          <thead>
          <tr>
            <th>Nom</th>
            <th>Login</th>
            <th>Niveau</th>
            <th>Role</th>
            <th>Classe</th>
            <th>XP</th>
            <th>Statut</th>
          </tr>
          </thead>
          <tbody id="users-table-body">
          @forelse($users as $user)
            <tr>
              <td>{{ $user->firstname }} {{ $user->lastname }}</td>
              <td>{{ $user->login }}</td>
              <td>{{ $user->niveau }}</td>
              <td>{{ $user->role }}</td>
              <td>{{ $user->classe ?: '—' }}</td>
              <td>{{ $user->xp }}</td>
              <td>{{ $user->active ? 'Actif' : 'Inactif' }}</td>
            </tr>
          @empty
            <tr><td colspan="7">Aucun utilisateur trouvé.</td></tr>
          @endforelse
          </tbody>
        </table>
        <div style="margin-top:12px;">
          {{ $users->links() }}
        </div>
      </div>
    </div>
  </main>
</div>

<div class="modal-overlay{{ $errors->any() ? ' open' : '' }}" id="modal-user">
  <div class="modal">
    <div class="modal-title">Nouvel étudiant</div>
    <form method="POST" action="{{ route('admin.users.store') }}" id="create-user-form">
      @csrf
      @if ($errors->any())
        <div class="login-err" style="display:block;margin-bottom:10px;">
          {{ $errors->first() }}
        </div>
      @endif

      <div class="form-row">
        <div class="form-group">
          <label class="form-label" for="mu-firstname">Prénom</label>
          <input id="mu-firstname" name="firstname" class="form-input" type="text" value="{{ old('firstname') }}" required>
        </div>
        <div class="form-group">
          <label class="form-label" for="mu-lastname">Nom</label>
          <input id="mu-lastname" name="lastname" class="form-input" type="text" value="{{ old('lastname') }}" required>
        </div>
      </div>

      <div class="form-group">
        <label class="form-label" for="mu-login">Identifiant de connexion</label>
        <input id="mu-login" name="login" class="form-input" type="text" value="{{ old('login') }}" required>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label class="form-label" for="mu-email">Email</label>
          <input id="mu-email" name="email" class="form-input" type="email" value="{{ old('email') }}">
        </div>
        <div class="form-group">
          <label class="form-label" for="mu-pass">Mot de passe</label>
          <input id="mu-pass" name="password" class="form-input" type="password" required>
        </div>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label class="form-label" for="mu-class">Classe / Promotion</label>
          <input id="mu-class" name="classe" class="form-input" type="text" value="{{ old('classe') }}">
        </div>
        <div class="form-group">
          <label class="form-label" for="mu-niveau">Niveau</label>
          <select class="form-input cfg-sel" id="mu-niveau" name="niveau" required>
            <option value="bachelor" @selected(old('niveau') === 'bachelor')>Bachelor</option>
            <option value="master" @selected(old('niveau') === 'master')>Master</option>
            <option value="admin" @selected(old('niveau') === 'admin')>Admin</option>
          </select>
        </div>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label class="form-label" for="mu-role">Rôle</label>
          <select class="form-input cfg-sel" id="mu-role" name="role" required>
            <option value="student" @selected(old('role') === 'student')>Étudiant</option>
            <option value="admin" @selected(old('role') === 'admin')>Admin / Enseignant</option>
          </select>
        </div>
        <div class="form-group" style="display:flex;align-items:flex-end;padding-bottom:10px;">
          <label style="display:flex;align-items:center;gap:8px;">
            <input type="checkbox" name="active" value="1" @checked(old('active', '1') === '1')>
            <span>Compte actif</span>
          </label>
        </div>
      </div>

      <div class="modal-footer">
        <button class="btn btn-secondary" type="button" onclick="closeUserModal()">Annuler</button>
        <button class="btn btn-primary" type="submit">Enregistrer</button>
      </div>
    </form>
  </div>
</div>

<script>
  const userForm = document.getElementById('create-user-form');
  const usersTableBody = document.getElementById('users-table-body');
  const usersTotal = document.getElementById('users-total');

  function renderUserRow(user) {
    return `
      <tr>
        <td>${user.firstname} ${user.lastname}</td>
        <td>${user.login}</td>
        <td>${user.niveau}</td>
        <td>${user.role}</td>
        <td>${user.classe ?? '—'}</td>
        <td>${user.xp}</td>
        <td>${user.active ? 'Actif' : 'Inactif'}</td>
      </tr>
    `;
  }

  async function submitCreateUser(event) {
    event.preventDefault();

    const formData = new FormData(userForm);
    if (!formData.has('active')) {
      formData.append('active', '0');
    }

    const response = await fetch(userForm.action, {
      method: 'POST',
      headers: {
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        'Accept': 'application/json',
      },
      body: formData,
    });

    const payload = await response.json();

    if (!response.ok) {
      alert(payload.message || 'Erreur lors de la creation de l utilisateur.');
      return;
    }

    const emptyRow = usersTableBody.querySelector('td[colspan="7"]');
    if (emptyRow) {
      usersTableBody.innerHTML = '';
    }
    usersTableBody.insertAdjacentHTML('afterbegin', renderUserRow(payload.user));
    usersTotal.textContent = String(Number(usersTotal.textContent || 0) + 1);

    userForm.reset();
    closeUserModal();
  }

  function openUserModal() {
    document.getElementById('modal-user').classList.add('open');
  }

  function closeUserModal() {
    document.getElementById('modal-user').classList.remove('open');
  }

  document.getElementById('modal-user').addEventListener('click', function (event) {
    if (event.target.id === 'modal-user') {
      closeUserModal();
    }
  });

  userForm.addEventListener('submit', submitCreateUser);
</script>
@endsection
