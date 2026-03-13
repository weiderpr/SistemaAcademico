<div class="glass-panel" style="padding: 2rem; margin-bottom: 2rem;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <div style="display: flex; align-items: center;">
            <a href="/public/index.php?url=dashboard/index" class="btn btn-outline" style="margin-right: 1rem; padding: 0.5rem;">
                <ion-icon name="arrow-back-outline"></ion-icon>
            </a>
            <div>
                <h1>Gestão de Usuários</h1>
                <p class="text-muted">Administradores, coordenadores e professores</p>
            </div>
        </div>
        <div>
            <a href="/public/index.php?url=usuario/form" class="btn btn-primary">
                <ion-icon name="person-add-outline" style="margin-right: 8px; font-size: 1.2rem;"></ion-icon>
                Novo Usuário
            </a>
        </div>
    </div>

    <?php if (empty($usuarios)): ?>
        <div style="text-align: center; padding: 3rem; background: rgba(0,0,0,0.2); border-radius: 8px;">
            <ion-icon name="people-circle-outline" style="font-size: 4rem; color: var(--text-muted); margin-bottom: 1rem;"></ion-icon>
            <p style="color: var(--text-muted);">Nenhum usuário cadastrado além de você.</p>
        </div>
    <?php else: ?>
        <div class="card-grid">
            <?php foreach($usuarios as $usuario): ?>
                <div class="card glass-panel" style="background: rgba(15, 23, 42, 0.4); border-left: 4px solid var(--primary-color);">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                        <div>
                            <h3 style="margin-bottom: 0.2rem;"><?= htmlspecialchars($usuario['nome']) ?></h3>
                            <p style="color: var(--text-muted); font-size: 0.85rem; margin-bottom: 0.8rem;">
                                <?= htmlspecialchars($usuario['email']) ?>
                            </p>
                        </div>
                        <a href="/public/index.php?url=usuario/form/<?= $usuario['id'] ?>" class="btn btn-outline" style="padding: 0.3rem 0.6rem;">
                            <ion-icon name="create-outline"></ion-icon>
                        </a>
                    </div>
                    
                    <div style="margin-top: 1rem; padding-top: 1rem; border-top: 1px solid var(--surface-border); display: flex; align-items: center; gap: 0.5rem;">
                        <ion-icon name="shield-checkmark-outline" style="color: var(--success);"></ion-icon>
                        <span style="font-size: 0.9rem; font-weight: 500;">
                            <?= isset($papeisLabels[$usuario['papel']]) ? $papeisLabels[$usuario['papel']] : $usuario['papel'] ?>
                        </span>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
