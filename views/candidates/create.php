<?php include __DIR__ . '/../layout.php'; ?>

<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <h2 class="mb-4">Ajouter un nouveau candidat</h2>
            <form method="POST" enctype="multipart/form-data" id="candidateForm">
                <div class="mb-3">
                    <label for="name" class="form-label">Nom complet</label>
                    <input type="text" class="form-control" id="name" name="name" required>
                    <small class="text-danger" id="nameError"></small>
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email" required>
                    <small class="text-danger" id="emailError"></small>
                </div>
                <div class="mb-3">
                    <label for="phone" class="form-label">Téléphone</label>
                    <input type="tel" class="form-control" id="phone" name="phone">
                    <small class="text-danger" id="phoneError"></small>
                </div>
                <div class="mb-3">
                    <label for="cv" class="form-label">CV (PDF)</label>
                    <input type="file" class="form-control" id="cv" name="cv" accept=".pdf" required>
                    <small class="text-danger" id="cvError"></small>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Ajouter</button>
                    <a href="<?php echo BASE_URL; ?>?page=candidates" class="btn btn-secondary">Annuler</a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.getElementById('candidateForm').addEventListener('submit', function(e) {
    const name = document.getElementById('name').value;
    const email = document.getElementById('email').value;
    const phone = document.getElementById('phone').value;
    const cv = document.getElementById('cv').value;
    let isValid = true;

    if (name.trim() === '') {
        document.getElementById('nameError').textContent = 'Le nom est requis';
        isValid = false;
    }

    if (!email.match(/^[^\s@]+@[^\s@]+\.[^\s@]+$/)) {
        document.getElementById('emailError').textContent = 'Email invalide';
        isValid = false;
    }

    if (cv === '') {
        document.getElementById('cvError').textContent = 'Le CV est requis';
        isValid = false;
    }

    if (!isValid) {
        e.preventDefault();
    }
});
</script>
