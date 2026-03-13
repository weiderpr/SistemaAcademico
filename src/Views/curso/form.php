<div class="glass-panel" style="padding: 2rem; max-width: 800px; margin: 0 auto;">
    <div style="display: flex; align-items: center; margin-bottom: 2rem;">
        <a href="/public/index.php?url=curso/index" class="btn btn-outline" style="margin-right: 1rem; padding: 0.5rem;">
            <ion-icon name="arrow-back-outline"></ion-icon>
        </a>
        <div>
            <h1><?= isset($curso) ? 'Editar Curso' : 'Novo Curso' ?></h1>
            <p class="text-muted">Personalize os detalhes de funcionamento</p>
        </div>
    </div>

    <form action="/public/index.php?url=curso/salvar" method="POST">
        <?php if(isset($curso)): ?>
            <input type="hidden" name="id" value="<?= $curso['id'] ?>">
        <?php endif; ?>

        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 1.5rem;">
            <div class="form-group">
                <label for="nome">Nome do Curso / Etapa</label>
                <input type="text" id="nome" name="nome" value="<?= isset($curso) ? htmlspecialchars($curso['nome']) : '' ?>" required placeholder="Ex: Ensino Médio - 2026">
            </div>

            <div class="form-group">
                <label for="periodo_funcionamento">Período de Funcionamento</label>
                <select id="periodo_funcionamento" name="periodo_funcionamento" required>
                    <option value="" disabled <?= !isset($curso) ? 'selected' : '' ?>>Selecione</option>
                    <option value="Matutino" <?= (isset($curso) && $curso['periodo_funcionamento'] == 'Matutino') ? 'selected' : '' ?>>Matutino</option>
                    <option value="Vespertino" <?= (isset($curso) && $curso['periodo_funcionamento'] == 'Vespertino') ? 'selected' : '' ?>>Vespertino</option>
                    <option value="Noturno" <?= (isset($curso) && $curso['periodo_funcionamento'] == 'Noturno') ? 'selected' : '' ?>>Noturno</option>
                    <option value="Integral" <?= (isset($curso) && $curso['periodo_funcionamento'] == 'Integral') ? 'selected' : '' ?>>Integral</option>
                </select>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.5rem; background: rgba(0,0,0,0.2); padding: 1.5rem; border-radius: 8px; margin-bottom: 1.5rem;">
            <div class="form-group" style="margin-bottom: 0;">
                <label for="qtd_bimestres">Qtd. Bimestres/Etapas</label>
                <input type="number" id="qtd_bimestres" name="qtd_bimestres" value="<?= isset($curso) ? $curso['qtd_bimestres'] : '4' ?>" min="1" max="10" required>
            </div>

            <div class="form-group" style="margin-bottom: 0;">
                <label for="nota_maxima">Nota Máxima Possível</label>
                <input type="number" id="nota_maxima" name="nota_maxima" value="<?= isset($curso) ? $curso['nota_maxima'] : '100' ?>" step="0.5" min="1" required>
            </div>

            <div class="form-group" style="margin-bottom: 0;">
                <label for="nota_media">Nota da Média</label>
                <input type="number" id="nota_media" name="nota_media" value="<?= isset($curso) ? $curso['nota_media'] : '60' ?>" step="0.5" min="0" required>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
            <div class="form-group">
                <label for="coordenador_id">Coordenador do Curso</label>
                <select id="coordenador_id" name="coordenador_id">
                    <option value="">Nenhum</option>
                    <!-- TODO: Preencher quando Usuários existirem -->
                    <?php if(isset($curso) && $curso['coordenador_id']): ?>
                        <option value="<?= $curso['coordenador_id'] ?>" selected>Usuário Selecionado (#<?= $curso['coordenador_id'] ?>)</option>
                    <?php endif; ?>
                </select>
                <small style="color: var(--warning); display: block; margin-top: 0.5rem;">
                    *Cadastre usuários e relacione-os ao curso para vê-los aqui.
                </small>
            </div>

            <div class="form-group">
                <label for="sub_coordenador_id">Sub-Coordenador</label>
                <select id="sub_coordenador_id" name="sub_coordenador_id">
                    <option value="">Nenhum</option>
                    <!-- TODO: Preencher quando Usuários existirem -->
                    <?php if(isset($curso) && $curso['sub_coordenador_id']): ?>
                        <option value="<?= $curso['sub_coordenador_id'] ?>" selected>Usuário Selecionado (#<?= $curso['sub_coordenador_id'] ?>)</option>
                    <?php endif; ?>
                </select>
            </div>
        </div>

        <div style="text-align: right; margin-top: 1rem; padding-top: 1.5rem; border-top: 1px solid var(--surface-border);">
            <button type="submit" class="btn btn-primary">
                <ion-icon name="save-outline" style="margin-right: 8px;"></ion-icon>
                <?= isset($curso) ? 'Salvar Configurações' : 'Criar Curso' ?>
            </button>
        </div>
    </form>
</div>
