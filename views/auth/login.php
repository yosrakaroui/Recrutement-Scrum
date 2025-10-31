<?php include __DIR__ . '/../layout.php'; ?>

<div class="container">
    <div class="row justify-content-center mt-5">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-body">
                    <h2 class="card-title text-center mb-4">Connexion</h2>
                    <form method="POST" id="loginForm">
                        <div class="mb-3">
                            <label for="username" class="form-label">Nom d'utilisateur</label>
                            <input type="text" class="form-control" id="username" name="username" required>
                            <small class="text-danger" id="usernameError"></small>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Mot de passe</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                            <small class="text-danger" id="passwordError"></small>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Se connecter</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('loginForm').addEventListener('submit', function(e) {
    const username = document.getElementById('username').value;
    const password = document.getElementById('password').value;
    let isValid = true;

    if (username.trim() === '') {
        document.getElementById('usernameError').textContent = 'Le nom d\'utilisateur est requis';
        isValid = false;
    }

    if (password.trim() === '') {
        document.getElementById('passwordError').textContent = 'Le mot de passe est requis';
        isValid = false;
    }

    if (!isValid) {
        e.preventDefault();
    }
});
</script>
