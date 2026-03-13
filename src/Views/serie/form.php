<div class="glass-panel" style="padding: 2rem; max-width: 600px; margin: 0 auto;">
    <div style="display: flex; align-items: center; margin-bottom: 2rem;">
        <a href="/public/index.php?url=serie/index" class="btn btn-outline" style="margin-right: 1rem; padding: 0.5rem;">
            <ion-icon name="arrow-back-outline"></ion-icon>
        </a>
        <div>
            <h1>Nova Série</h1>
            <p class="text-muted">Inicie um novo ano letivo para um curso existente</p>
        </div>
    </div>

    <form action="/public/index.php?url=serie/salvar" method="POST">
        
        <div class="form-group" style="margin-bottom: 1.5rem;">
            <label for="curso_id">Curso Base</label>
            <select id="curso_id" name="curso_id" required>
                <option value="" disabled selected>Selecione o Curso...</option>
                <?php foreach($cursos as $curso): ?>
                    <option value="<?= $curso['id'] ?>"><?= htmlspecialchars($curso['nome']) ?> (<?= htmlspecialchars($curso['periodo_funcionamento']) ?>)</option>
                <?php endforeach; ?>
            </select>
            <small style="color: var(--text-muted); display: block; margin-top: 0.5rem;">
                A nova série herdará parâmetros como qtd de bimestres e médias deste curso.
            </small>
        </div>

        <div class="form-group" style="margin-bottom: 2rem;">
            <label for="ano">Ano Letivo (Referência)</label>
            <input type="number" id="ano" name="ano" value="<?= date('Y') ?>" min="2000" max="2100" required>
        </div>

        <div style="background: rgba(16, 185, 129, 0.1); border-left: 3px solid var(--success); padding: 1rem; border-radius: 4px; margin-bottom: 2rem; font-size: 0.9rem;">
            <ion-icon name="information-circle-outline" style="vertical-align: middle; font-size: 1.1rem; color: var(--success);"></ion-icon>
            A nova série iniciará com status <strong>"Aberta"</strong>, permitindo que os alunos sejam vinculados ou importados para ela.
        </div>

        <div style="text-align: right; padding-top: 1.5rem; border-top: 1px solid var(--surface-border);">
            <button type="submit" class="btn btn-primary">
                <ion-icon name="add-circle-outline" style="margin-right: 8px;"></ion-icon>
                Criar Série
            </button>
        </div>
    </form>
</div>
