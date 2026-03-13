<div class="glass-panel" style="padding: 2rem; margin-bottom: 2rem;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <div style="display: flex; align-items: center;">
            <a href="/public/index.php?url=dashboard/index" class="btn btn-outline" style="margin-right: 1rem; padding: 0.5rem;">
                <ion-icon name="arrow-back-outline"></ion-icon>
            </a>
            <div>
                <h1>Gestão de Cursos</h1>
                <p class="text-muted">Parâmetros, períodos e coordenação</p>
            </div>
        </div>
        <div>
            <a href="/public/index.php?url=curso/form" class="btn btn-primary">
                <ion-icon name="add-outline" style="margin-right: 8px; font-size: 1.2rem;"></ion-icon>
                Novo Curso
            </a>
        </div>
    </div>

    <?php if (empty($cursos)): ?>
        <div style="text-align: center; padding: 3rem; background: rgba(0,0,0,0.2); border-radius: 8px;">
            <ion-icon name="folder-open-outline" style="font-size: 4rem; color: var(--text-muted); margin-bottom: 1rem;"></ion-icon>
            <p style="color: var(--text-muted);">Nenhum curso cadastrado ainda.</p>
        </div>
    <?php else: ?>
        <div class="card-grid">
            <?php foreach($cursos as $curso): ?>
                <div class="card glass-panel" style="background: rgba(15, 23, 42, 0.4);">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                        <h3 style="margin-bottom: 0.5rem; color: var(--secondary-color);"><?= htmlspecialchars($curso['nome']) ?></h3>
                        <a href="/public/index.php?url=curso/form/<?= $curso['id'] ?>" class="btn btn-outline" style="padding: 0.3rem 0.6rem;">
                            <ion-icon name="create-outline"></ion-icon>
                        </a>
                    </div>
                    
                    <div style="margin-bottom: 1rem; font-size: 0.9rem; color: var(--text-muted);">
                        <p><ion-icon name="time-outline" style="vertical-align: middle;"></ion-icon> Período: <?= htmlspecialchars($curso['periodo_funcionamento']) ?></p>
                        <p><ion-icon name="calendar-outline" style="vertical-align: middle;"></ion-icon> Divisão: <?= htmlspecialchars($curso['qtd_bimestres']) ?> Etapas/Bimestres</p>
                    </div>
                    
                    <div style="display: flex; gap: 1rem; margin-bottom: 1rem; padding: 0.8rem; background: rgba(0,0,0,0.2); border-radius: 6px; font-size: 0.85rem;">
                        <div>
                            <span style="color: var(--text-muted); display: block;">Média / Máx</span>
                            <strong><?= number_format($curso['nota_media'], 1, ',', '.') ?> / <?= number_format($curso['nota_maxima'], 1, ',', '.') ?></strong>
                        </div>
                    </div>

                    <div style="font-size: 0.85rem; border-top: 1px solid var(--surface-border); padding-top: 1rem;">
                        <p style="margin-bottom: 0.3rem;">
                            <strong style="color: var(--text-muted);">Coord:</strong> 
                            <?= $curso['coordenador_nome'] ? htmlspecialchars($curso['coordenador_nome']) : '<em style="color:#ef4444">Não definido</em>' ?>
                        </p>
                        <p>
                            <strong style="color: var(--text-muted);">Sub:</strong> 
                            <?= $curso['sub_coordenador_nome'] ? htmlspecialchars($curso['sub_coordenador_nome']) : '<em>Não definido</em>' ?>
                        </p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
