<div class="glass-panel" style="padding: 2rem;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <div>
            <h1>Dashboard</h1>
            <p class="text-muted">Visão geral do sistema</p>
        </div>
        <div>
            <span class="btn btn-outline" style="pointer-events: none; border-color: var(--primary-color); color: var(--primary-color);">
                <ion-icon name="shield-checkmark-outline" style="margin-right: 8px;"></ion-icon>
                Acesso: <strong><?= strtoupper(htmlspecialchars($papel)) ?></strong>
            </span>
        </div>
    </div>

    <!-- Quick Actions Based on Role -->
    <div class="card-grid" style="margin-bottom: 3rem;">
        
        <?php if($papel === 'admin'): ?>
        <a href="/public/index.php?url=instituicao/index" class="card glass-panel" style="display: block; text-align: center; color: var(--text-main);">
            <ion-icon name="business-outline" style="font-size: 3rem; color: #a855f7; margin-bottom: 1rem;"></ion-icon>
            <h3>Gerenciar Instituição</h3>
            <p style="color: var(--text-muted); font-size: 0.9rem;">Dados da escola, logotipo e cnpj</p>
        </a>
        <?php endif; ?>

        <?php if(in_array($papel, ['admin', 'coordenador', 'coordenador_pedagogico'])): ?>
        <a href="/public/index.php?url=curso/index" class="card glass-panel" style="display: block; text-align: center; color: var(--text-main);">
            <ion-icon name="library-outline" style="font-size: 3rem; color: #3b82f6; margin-bottom: 1rem;"></ion-icon>
            <h3>Cursos & Séries</h3>
            <p style="color: var(--text-muted); font-size: 0.9rem;">Configure currículo e notas</p>
        </a>
        <?php endif; ?>

        <a href="/public/index.php?url=aluno/index" class="card glass-panel" style="display: block; text-align: center; color: var(--text-main);">
            <ion-icon name="people-outline" style="font-size: 3rem; color: #10b981; margin-bottom: 1rem;"></ion-icon>
            <h3>Alunos</h3>
            <p style="color: var(--text-muted); font-size: 0.9rem;">Ficha, matrículas e progresso</p>
        </a>

        <?php if($papel === 'admin'): ?>
        <a href="/public/index.php?url=usuario/index" class="card glass-panel" style="display: block; text-align: center; color: var(--text-main);">
            <ion-icon name="key-outline" style="font-size: 3rem; color: #f59e0b; margin-bottom: 1rem;"></ion-icon>
            <h3>Usuários & Acesso</h3>
            <p style="color: var(--text-muted); font-size: 0.9rem;">Professores, coordenadores, etc</p>
        </a>
        <?php endif; ?>
    </div>
</div>
