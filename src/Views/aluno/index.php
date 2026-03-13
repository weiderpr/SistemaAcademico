<div class="glass-panel" style="padding: 2rem; margin-bottom: 2rem;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <div style="display: flex; align-items: center;">
            <a href="/public/index.php?url=dashboard/index" class="btn btn-outline" style="margin-right: 1rem; padding: 0.5rem;">
                <ion-icon name="arrow-back-outline"></ion-icon>
            </a>
            <div>
                <h1>Gestão de Alunos</h1>
                <p class="text-muted">Cadastro, matrículas e histórico acadêmico</p>
            </div>
        </div>
        <div style="display: flex; gap: 1rem;">
            <a href="/public/index.php?url=aluno/import" class="btn btn-outline" style="border-color: var(--success); color: var(--success);">
                <ion-icon name="document-text-outline" style="margin-right: 8px; font-size: 1.2rem;"></ion-icon>
                Importar Excel
            </a>
            <a href="/public/index.php?url=aluno/form" class="btn btn-primary">
                <ion-icon name="person-add-outline" style="margin-right: 8px; font-size: 1.2rem;"></ion-icon>
                Novo Cadastro
            </a>
        </div>
    </div>

    <!-- Search/Filter Placeholder -->
    <div style="margin-bottom: 2rem; display: flex; gap: 1rem;">
        <input type="text" placeholder="Buscar por nome ou matrícula..." style="max-width: 400px; border-radius: 20px; padding: 0.8rem 1.5rem;">
    </div>

    <?php if (empty($alunos)): ?>
        <div style="text-align: center; padding: 3rem; background: rgba(0,0,0,0.2); border-radius: 8px;">
            <ion-icon name="search-outline" style="font-size: 4rem; color: var(--text-muted); margin-bottom: 1rem;"></ion-icon>
            <p style="color: var(--text-muted);">Nenhum aluno encontrado na base de dados desta intituição.</p>
        </div>
    <?php else: ?>
        <div class="card-grid">
            <?php foreach($alunos as $aluno): ?>
                <a href="/public/index.php?url=aluno/ficha/<?= $aluno['id'] ?>" class="card glass-panel" style="background: rgba(15, 23, 42, 0.4); display: flex; align-items: center; gap: 1.5rem; text-decoration: none; color: inherit;">
                    
                    <div style="width: 60px; height: 60px; border-radius: 50%; background: var(--surface-border); overflow: hidden; flex-shrink: 0;">
                        <?php if($aluno['foto_path']): ?>
                            <img src="<?= htmlspecialchars($aluno['foto_path']) ?>" alt="Foto" style="width: 100%; height: 100%; object-fit: cover;">
                        <?php else: ?>
                            <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; background: rgba(79, 70, 229, 0.2); color: var(--primary-color); font-weight: bold; font-size: 1.2rem;">
                                <?= strtoupper(substr($aluno['nome'], 0, 1)) ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div style="flex-grow: 1;">
                        <h4 style="margin-bottom: 0.2rem; color: var(--text-main);"><?= htmlspecialchars($aluno['nome']) ?></h4>
                        <p style="color: var(--text-muted); font-size: 0.85rem; margin-bottom: 0.5rem;">
                            <strong>Matrícula:</strong> <?= htmlspecialchars($aluno['matricula']) ?>
                        </p>
                    </div>

                    <ion-icon name="chevron-forward-outline" style="color: var(--text-muted);"></ion-icon>
                </a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
