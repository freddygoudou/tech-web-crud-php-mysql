<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TP CRUD PHP/MySQL - Étape 3 : Liste des utilisateurs (CRUD avec AJAX)</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    
    <style>
        /* Styles personnalisés */
        .table-container {
            margin-top: 2rem;
        }
        
        .badge-role {
            font-size: 0.85em;
            padding: 0.35em 0.65em;
        }
        
        .action-buttons {
            white-space: nowrap;
        }
        
        .loading {
            display: none;
        }
        
        .loading.show {
            display: inline-block;
        }
        
        /* Animation de chargement */
        .spinner-border-sm {
            width: 1rem;
            height: 1rem;
            border-width: 0.15em;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="bi bi-people-fill"></i> TP CRUD PHP
            </a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="../etape1/index.php">
                    <i class="bi bi-1-circle"></i> Étape 1
                </a>
                <a class="nav-link" href="../etape2/index.php">
                    <i class="bi bi-2-circle"></i> Étape 2
                </a>
                <a class="nav-link active fw-bold" href="index.php">
                    <i class="bi bi-3-circle-fill"></i> Étape 3
                </a>
            </div>
        </div>
    </nav>

    <div class="container table-container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h2">
                <i class="bi bi-list-ul"></i> Liste des utilisateurs (CRUD avec AJAX)
            </h1>
            <div>
                <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#userModal" onclick="openCreateModal()">
                    <i class="bi bi-plus-circle"></i> Nouvel utilisateur
                </button>
                <button type="button" class="btn btn-primary" onclick="loadUsers()">
                    <i class="bi bi-arrow-clockwise"></i> Actualiser
                </button>
            </div>
        </div>

        <div id="alertContainer"></div>

        <div id="loadingIndicator" class="text-center my-4 loading">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Chargement...</span>
            </div>
            <p class="mt-2 text-muted">Chargement des données...</p>
        </div>

        <!-- Tableau des utilisateurs -->
        <div id="usersTableContainer">
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>ID</th>
                                    <th>Email</th>
                                    <th>Rôle</th>
                                    <th>Créé le</th>
                                    <th>Modifié le</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="usersTableBody">
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-3 text-muted">
                        <small>
                            <i class="bi bi-info-circle"></i> 
                            Total : <span id="userCount">0</span> utilisateur(s)
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="userModal" tabindex="-1" aria-labelledby="userModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="userModalLabel">
                        <i class="bi bi-person-plus"></i> Créer un utilisateur
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="userForm">
                        <input type="hidden" id="userId" name="id">
                        <div class="mb-3">
                            <label for="email" class="form-label">
                                Adresse email <span class="text-danger">*</span>
                            </label>
                            <input type="email" 
                                   class="form-control" 
                                   id="email" 
                                   name="email" 
                                   required
                                   placeholder="exemple@email.com">
                            <div class="invalid-feedback">                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">
                                <span id="passwordLabel">Mot de passe</span> <span class="text-danger">*</span>
                            </label>
                            <input type="password" 
                                   class="form-control" 
                                   id="password" 
                                   name="password" 
                                   minlength="6"
                                   placeholder="Minimum 6 caractères">
                            <div class="invalid-feedback"></div>
                            <small class="form-text text-muted" id="passwordHelp">
                                Le mot de passe doit contenir au moins 6 caractères.
                            </small>
                        </div>

                        <!-- Champ Rôle -->
                        <div class="mb-3">
                            <label for="role" class="form-label">Rôle</label>
                            <select class="form-select" id="role" name="role">
                                <option value="guest">Invité (Guest)</option>
                                <option value="author">Auteur (Author)</option>
                                <option value="editor">Éditeur (Editor)</option>
                                <option value="admin">Administrateur (Admin)</option>
                            </select>
                            <div class="invalid-feedback"></div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle"></i> Annuler
                    </button>
                    <button type="button" class="btn btn-primary" onclick="saveUser()">
                        <span class="loading show" id="saveLoading">
                            <span class="spinner-border spinner-border-sm" role="status"></span>
                        </span>
                        <span id="saveButtonText">
                            <i class="bi bi-check-circle"></i> Enregistrer
                        </span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="viewModal" tabindex="-1" aria-labelledby="viewModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="viewModalLabel">
                        <i class="bi bi-person"></i> Détails de l'utilisateur
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="viewModalBody">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        /**
         * Configuration de l'API
         */
        const API_URL = 'api.php';

        function showAlert(message, type = 'success') {
            const alertContainer = document.getElementById('alertContainer');
            const alertClass = type === 'error' ? 'danger' : type;
            const icon = type === 'success' ? 'check-circle' : (type === 'error' ? 'exclamation-triangle' : 'info-circle');
            
            alertContainer.innerHTML = `
                <div class="alert alert-${alertClass} alert-dismissible fade show" role="alert">
                    <i class="bi bi-${icon}"></i> ${message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            `;
            
            setTimeout(() => {
                const alert = alertContainer.querySelector('.alert');
                if (alert) {
                    const bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                }
            }, 5000);
        }

        function formatDate(dateString) {
            if (!dateString) return '-';
            const date = new Date(dateString);
            return date.toLocaleDateString('fr-FR', {
                day: '2-digit',
                month: '2-digit',
                year: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            });
        }

        function getRoleColor(role) {
            const colors = {
                'admin': 'danger',
                'editor': 'warning',
                'author': 'info',
                'guest': 'secondary'
            };
            return colors[role] || 'secondary';
        }

        async function loadUsers() {
            const loadingIndicator = document.getElementById('loadingIndicator');
            const usersTableBody = document.getElementById('usersTableBody');
            
            loadingIndicator.classList.add('show');
            usersTableBody.innerHTML = '';
            
            try {
                const response = await fetch(`${API_URL}?action=list`);
                const result = await response.json();
                
                if (result.success) {
                    displayUsers(result.data);
                    document.getElementById('userCount').textContent = result.data.length;
                } else {
                    showAlert(result.message, 'error');
                    usersTableBody.innerHTML = '<tr><td colspan="6" class="text-center">Aucun utilisateur trouvé</td></tr>';
                }
            } catch (error) {
                console.error('Erreur:', error);
                showAlert('Erreur lors du chargement des utilisateurs : ' + error.message, 'error');
                usersTableBody.innerHTML = '<tr><td colspan="6" class="text-center text-danger">Erreur de chargement</td></tr>';
            } finally {
                loadingIndicator.classList.remove('show');
            }
        }

        function displayUsers(users) {
            const tbody = document.getElementById('usersTableBody');
            
            if (users.length === 0) {
                tbody.innerHTML = '<tr><td colspan="6" class="text-center">Aucun utilisateur trouvé</td></tr>';
                return;
            }
            
            tbody.innerHTML = users.map(user => {
                const roleColor = getRoleColor(user.role);
                return `
                    <tr>
                        <td>${user.id}</td>
                        <td><i class="bi bi-envelope"></i> ${escapeHtml(user.email)}</td>
                        <td>
                            <span class="badge bg-${roleColor} badge-role">
                                ${escapeHtml(user.role.charAt(0).toUpperCase() + user.role.slice(1))}
                            </span>
                        </td>
                        <td><small class="text-muted">${formatDate(user.created_at)}</small></td>
                        <td><small class="text-muted">${formatDate(user.updated_at)}</small></td>
                        <td class="text-center action-buttons">
                            <button class="btn btn-sm btn-info" onclick="viewUser(${user.id})" title="Voir">
                                <i class="bi bi-eye"></i>
                            </button>
                            <button class="btn btn-sm btn-warning" onclick="openEditModal(${user.id})" title="Modifier">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <button class="btn btn-sm btn-danger" onclick="deleteUser(${user.id})" title="Supprimer">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    </tr>
                `;
            }).join('');
        }

        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        function openCreateModal() {
            document.getElementById('userForm').reset();
            document.getElementById('userId').value = '';
            document.getElementById('userModalLabel').innerHTML = '<i class="bi bi-person-plus"></i> Créer un utilisateur';
            document.getElementById('passwordLabel').textContent = 'Mot de passe';
            document.getElementById('password').required = true;
            document.getElementById('passwordHelp').textContent = 'Le mot de passe doit contenir au moins 6 caractères.';
        }

        async function openEditModal(id) {
            try {
                const response = await fetch(`${API_URL}?action=view&id=${id}`);
                const result = await response.json();
                
                if (result.success) {
                    const user = result.data;
                    document.getElementById('userId').value = user.id;
                    document.getElementById('email').value = user.email;
                    document.getElementById('role').value = user.role;
                    document.getElementById('password').value = '';
                    document.getElementById('password').required = false;
                    document.getElementById('passwordLabel').textContent = 'Nouveau mot de passe (optionnel)';
                    document.getElementById('passwordHelp').textContent = 'Laisser vide pour ne pas modifier le mot de passe.';
                    document.getElementById('userModalLabel').innerHTML = `<i class="bi bi-pencil"></i> Modifier l'utilisateur #${user.id}`;
                    
                    const modal = new bootstrap.Modal(document.getElementById('userModal'));
                    modal.show();
                } else {
                    showAlert(result.message, 'error');
                }
            } catch (error) {
                console.error('Erreur:', error);
                showAlert('Erreur lors du chargement : ' + error.message, 'error');
            }
        }

        async function viewUser(id) {
            try {
                const response = await fetch(`${API_URL}?action=view&id=${id}`);
                const result = await response.json();
                
                if (result.success) {
                    const user = result.data;
                    const roleColor = getRoleColor(user.role);
                    
                    document.getElementById('viewModalBody').innerHTML = `
                        <table class="table table-borderless">
                            <tr>
                                <th width="150"><i class="bi bi-hash"></i> ID</th>
                                <td><strong>${user.id}</strong></td>
                            </tr>
                            <tr>
                                <th><i class="bi bi-envelope"></i> Email</th>
                                <td>${escapeHtml(user.email)}</td>
                            </tr>
                            <tr>
                                <th><i class="bi bi-shield-check"></i> Rôle</th>
                                <td><span class="badge bg-${roleColor}">${escapeHtml(user.role.charAt(0).toUpperCase() + user.role.slice(1))}</span></td>
                            </tr>
                            <tr>
                                <th><i class="bi bi-calendar-plus"></i> Créé le</th>
                                <td>${formatDate(user.created_at)}</td>
                            </tr>
                            <tr>
                                <th><i class="bi bi-calendar-check"></i> Modifié le</th>
                                <td>${formatDate(user.updated_at)}</td>
                            </tr>
                        </table>
                    `;
                    
                    const modal = new bootstrap.Modal(document.getElementById('viewModal'));
                    modal.show();
                } else {
                    showAlert(result.message, 'error');
                }
            } catch (error) {
                console.error('Erreur:', error);
                showAlert('Erreur lors du chargement : ' + error.message, 'error');
            }
        }

        async function saveUser() {
            const form = document.getElementById('userForm');
            const userId = document.getElementById('userId').value;
            const saveButton = document.querySelector('#userModal .btn-primary');
            const saveLoading = document.getElementById('saveLoading');
            const saveButtonText = document.getElementById('saveButtonText');
            
            if (!form.checkValidity()) {
                form.classList.add('was-validated');
                return;
            }
            
            const formData = new FormData(form);
            const data = {
                email: formData.get('email'),
                password: formData.get('password'),
                role: formData.get('role')
            };
            
            if (userId && !data.password) {
                delete data.password;
            }
            
            saveLoading.classList.add('show');
            saveButtonText.style.display = 'none';
            saveButton.disabled = true;
            
            try {
                let response;
                if (userId) {
                    // Modification : requête PUT
                    response = await fetch(`${API_URL}?action=update&id=${userId}`, {
                        method: 'PUT',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify(data)
                    });
                } else {
                    // Création : requête POST
                    response = await fetch(`${API_URL}?action=create`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify(data)
                    });
                }
                
                const result = await response.json();
                
                if (result.success) {
                    showAlert(result.message, 'success');
                    const modal = bootstrap.Modal.getInstance(document.getElementById('userModal'));
                    modal.hide();
                    loadUsers();
                } else {
                    showAlert(result.message, 'error');
                }
            } catch (error) {
                console.error('Erreur:', error);
                showAlert('Erreur lors de la sauvegarde : ' + error.message, 'error');
            } finally {
                // Masquer le chargement
                saveLoading.classList.remove('show');
                saveButtonText.style.display = 'inline';
                saveButton.disabled = false;
            }
        }

        /**
         * Supprime un utilisateur
         */
        async function deleteUser(id) {
            if (!confirm('Êtes-vous sûr de vouloir supprimer cet utilisateur ? Cette action est irréversible.')) {
                return;
            }
            
            try {
                const response = await fetch(`${API_URL}?action=delete&id=${id}`, {
                    method: 'DELETE'
                });
                
                const result = await response.json();
                
                if (result.success) {
                    showAlert(result.message, 'success');
                    loadUsers();
                } else {
                    showAlert(result.message, 'error');
                }
            } catch (error) {
                console.error('Erreur:', error);
                showAlert('Erreur lors de la suppression : ' + error.message, 'error');
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            loadUsers();
        });
    </script>
</body>
</html>

