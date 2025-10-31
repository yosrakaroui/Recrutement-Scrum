<?php include __DIR__ . '/../layout.php'; ?>

<div class="container mt-4">
    <div class="row mb-4">
        <div class="col-md-8">
            <h2>Liste des Candidats</h2>
        </div>
        <div class="col-md-4 text-end">
            <a href="<?php echo BASE_URL; ?>?page=candidate_create" class="btn btn-success">
                + Ajouter un candidat
            </a>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>Nom</th>
                    <th>Email</th>
                    <th>Téléphone</th>
                    <th>Statut</th>
                    <th>Date d'ajout</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($candidates as $candidate): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($candidate->getName()); ?></td>
                        <td><?php echo htmlspecialchars($candidate->getEmail()); ?></td>
                        <td><?php echo htmlspecialchars($candidate->getPhone()); ?></td>
                        <td>
                            <span class="badge bg-info"><?php echo $candidate->getStatus(); ?></span>
                        </td>
                        <td><?php echo date('d/m/Y', strtotime($candidate->getCreatedAt())); ?></td>
                        <td>
                            <a href="<?php echo BASE_URL; ?>?page=candidate_edit&id=<?php echo $candidate->getId(); ?>" 
                               class="btn btn-sm btn-warning">Modifier</a>
                            <a href="<?php echo BASE_URL; ?>?page=candidate_archive&id=<?php echo $candidate->getId(); ?>" 
                               class="btn btn-sm btn-danger" onclick="return confirm('Êtes-vous sûr?')">Archiver</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
