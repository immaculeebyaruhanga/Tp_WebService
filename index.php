<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Gestion des utilisateurs</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <style>
    body { background-color: #f5f7fa; min-height: 100vh; }
    .navbar { background-color: #4a90e2; }
    .navbar-brand, .navbar .btn { color: #fff !important; }
    .card-user {
      height: 220px;
      box-shadow: 0 4px 8px rgba(74, 144, 226, 0.3);
      border-radius: 10px;
      transition: transform 0.2s ease-in-out;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }
    .card-user:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 16px rgba(74, 144, 226, 0.5);
    }
    .btn-primary { background-color: #4a90e2; border-color: #4a90e2; }
    .btn-primary:hover { background-color: #3b75c9; border-color: #3b75c9; }
    .form-label { font-weight: 600; }
    .card-footer {
      background-color: transparent;
      border-top: none;
      padding-top: 0;
    }
  </style>
</head>
<body>
  <nav class="navbar navbar-expand-lg shadow">
    <div class="container">
      <a class="navbar-brand fw-bold" href="#">Gestion des Utilisateurs</a>
      <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalAddUser">
        <i class="bi bi-person-plus-fill"></i> Ajouter un utilisateur
      </button>
    </div>
  </nav>

  <main class="container py-4">
    <input class="form-control mb-4" id="searchInput" placeholder="Rechercher un utilisateur...">
    <div id="msg"></div>
    <div class="row g-4" id="users-list"></div>
  </main>

  <!-- Modal Ajout -->
  <div class="modal fade" id="modalAddUser" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <form id="form-add-user" class="needs-validation" novalidate>
          <div class="modal-header">
            <h5 class="modal-title">Ajouter un utilisateur</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
          </div>
          <div class="modal-body">
            <input type="text" name="postnom" class="form-control mb-2" placeholder="Postnom" required>
            <input type="text" name="noms" class="form-control mb-2" placeholder="Noms" required>
            <input type="text" name="adresse" class="form-control mb-2" placeholder="Adresse" required>
            <input type="text" name="username" class="form-control" placeholder="Nom d'utilisateur" required>
          </div>
          <div class="modal-footer">
            <button type="submit" class="btn btn-primary">
              <i class="bi bi-check-lg"></i> Ajouter
            </button>
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Modal Edition -->
  <div class="modal fade" id="modalEditUser" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <form id="form-edit-user" class="needs-validation" novalidate>
          <div class="modal-header">
            <h5 class="modal-title">Modifier l'utilisateur</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
          </div>
          <div class="modal-body">
            <input type="hidden" name="id" id="edit-id">
            <input type="text" name="postnom" id="edit-postnom" class="form-control mb-2" placeholder="Postnom" required>
            <input type="text" name="noms" id="edit-noms" class="form-control mb-2" placeholder="Noms" required>
            <input type="text" name="adresse" id="edit-adresse" class="form-control mb-2" placeholder="Adresse" required>
            <input type="text" name="username" id="edit-username" class="form-control" placeholder="Nom d'utilisateur" required>
          </div>
          <div class="modal-footer">
            <button type="submit" class="btn btn-warning">
              <i class="bi bi-pencil-square"></i> Modifier
            </button>
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    const listContainer = document.getElementById('users-list');
    const searchInput = document.getElementById('searchInput');
    let msg = document.getElementById('msg');

    function chargerUtilisateurs() {
      fetch('http://127.0.0.1:5000/gestion_etudiant')
        .then(res => res.json())
        .then(data => afficherListe(data))
        .catch(err => {
          listContainer.innerHTML = `<p class="text-danger">Erreur lors du chargement des utilisateurs.</p>`;
          console.error(err);
        });
    }

    function afficherListe(users) {
      listContainer.innerHTML = '';
      users.forEach(user => {
        const card = document.createElement('div');
        card.className = 'col-sm-6 col-md-4 col-lg-3 mb-4';

        card.innerHTML = `
          <div class="card card-user h-100 d-flex flex-column justify-content-between shadow-sm">
            <div class="card-body">
              <h5 class="card-title fw-bold">${user.noms} ${user.postnom}</h5>
              <p class="mb-1"><i class="bi bi-geo-alt-fill me-1"></i><strong>Adresse:</strong> ${user.adresse}</p>
              <p><i class="bi bi-person-circle me-1"></i><strong>Username:</strong> ${user.username}</p>
            </div>
            <div class="card-footer">
              <div class="d-flex gap-2">
                <button class="btn btn-sm btn-warning w-50" onclick="ouvrirEdition(${user.id}, '${user.postnom}', '${user.noms}', '${user.adresse}', '${user.username}')">
                  <i class="bi bi-pencil-square"></i> Modifier
                </button>
                <button class="btn btn-sm btn-danger w-50" onclick="supprimer(${user.id})">
                  <i class="bi bi-trash3-fill"></i> Supprimer
                </button>
              </div>
            </div>
          </div>
        `;

        listContainer.appendChild(card);
      });
    }

    function supprimer(id) {
      if (!confirm("Supprimer cet utilisateur ?")) return;
      fetch(`http://127.0.0.1:5000/gestion_etudiant/${id}`, { method: 'DELETE' })
        .then(res => {
          if (!res.ok) {
            msg.innerHTML = `<div class="alert alert-danger alert-dismissible fade show" role="alert">
              <strong>Erreur</strong> Erreur lors de la suppression
              <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>`;
            return;
          }
          msg.innerHTML = `<div class="alert alert-success alert-dismissible fade show" role="alert">
              <strong>Success</strong> La suppression ressentie avec succès
              <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>`;
          chargerUtilisateurs();
        })
        .catch(err => {
          msg.innerHTML = `<div class="alert alert-danger alert-dismissible fade show" role="alert">
              <strong>Erreur</strong> Erreur lors de la suppression : "${err.message}"
              <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>`;
        });
    }

    function ouvrirEdition(id, postnom, noms, adresse, username) {
      document.getElementById('edit-id').value = id;
      document.getElementById('edit-postnom').value = postnom;
      document.getElementById('edit-noms').value = noms;
      document.getElementById('edit-adresse').value = adresse;
      document.getElementById('edit-username').value = username;
      new bootstrap.Modal(document.getElementById('modalEditUser')).show();
    }

    document.getElementById('form-add-user').addEventListener('submit', async e => {
      e.preventDefault();
      if (!e.target.checkValidity()) {
        e.target.classList.add('was-validated');
        return;
      }
      const data = Object.fromEntries(new FormData(e.target));
      try {
        const res = await fetch('http://127.0.0.1:5000/gestion_etudiant', {
          method: 'POST',
          headers: {'Content-Type': 'application/json'},
          body: JSON.stringify(data)
        });
        if (!res.ok) {
          msg.innerHTML = `<div class="alert alert-danger alert-dismissible fade show" role="alert">
              <strong>Erreur</strong> Erreur lors de l'ajout : "${await res.text()}"
              <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>`;
          return;
        }
        bootstrap.Modal.getInstance(document.getElementById('modalAddUser')).hide();
        e.target.reset();
        e.target.classList.remove('was-validated');
        msg.innerHTML = `<div class="alert alert-success alert-dismissible fade show" role="alert">
              <strong>Succès</strong> Utilisateur ajouté avec succès
              <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>`;
        chargerUtilisateurs();
      } catch (err) {
        msg.innerHTML = `<div class="alert alert-danger alert-dismissible fade show" role="alert">
              <strong>Erreur</strong> rreur lors de l'ajout : " ${err.message}"
              <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>`;
            return;

      }
    });

    document.getElementById('form-edit-user').addEventListener('submit', async e => {
      e.preventDefault();
      if (!e.target.checkValidity()) {
        e.target.classList.add('was-validated');
        return;
      }
      const id = document.getElementById('edit-id').value;
      const data = {
        postnom: document.getElementById('edit-postnom').value,
        noms: document.getElementById('edit-noms').value,
        adresse: document.getElementById('edit-adresse').value,
        username: document.getElementById('edit-username').value,
      };
      try {
        const res = await fetch(`http://127.0.0.1:5000/gestion_etudiant/${id}`, {
          method: 'PUT',
          headers: {'Content-Type': 'application/json'},
          body: JSON.stringify(data)
        });
        if (!res.ok) {
          msg.innerHTML = `<div class="alert alert-danger alert-dismissible fade show" role="alert">
              <strong>Erreur</strong> Erreur lors de la modification : "${await res.text()}"
              <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>`;
          return;
        }
        bootstrap.Modal.getInstance(document.getElementById('modalEditUser')).hide();
        msg.innerHTML = `<div class="alert alert-success alert-dismissible fade show" role="alert">
              <strong>Succès</strong> Utilisateur modifié avec succès
              <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>`;
        chargerUtilisateurs();
      } catch (err) {
        msg.innerHTML = `<div class="alert alert-danger alert-dismissible fade show" role="alert">
              <strong>Erreur</strong> Erreur lors de la modification : "${err.message}"
              <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>`;
        return;
      }
    });

    searchInput.addEventListener('input', () => {
      const term = searchInput.value.toLowerCase();
      [...listContainer.children].forEach(card => {
        const text = card.innerText.toLowerCase();
        card.style.display = text.includes(term) ? '' : 'none';
      });
    });

    chargerUtilisateurs();
  </script>
</body>
</html>
