<div class="glass-panel" style="padding: 2rem; max-width: 900px; margin: 0 auto;">
    <div style="display: flex; align-items: center; margin-bottom: 2rem;">
        <a href="/public/index.php?url=usuario/index" class="btn btn-outline" style="margin-right: 1rem; padding: 0.5rem;">
            <ion-icon name="arrow-back-outline"></ion-icon>
        </a>
        <div>
            <h1><?= isset($usuario) ? 'Editar Usuário' : 'Novo Usuário' ?></h1>
            <p class="text-muted">Dados de acesso e vinculação a cursos</p>
        </div>
    </div>

    <form action="/public/index.php?url=usuario/salvar" method="POST">
        <?php if(isset($usuario)): ?>
            <input type="hidden" name="id" value="<?= $usuario['id'] ?>">
        <?php endif; ?>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 2rem;">
            <!-- Coluna 1: Dados Pessoais -->
            <div>
                <h3 style="font-size: 1.1rem; margin-bottom: 1rem; padding-bottom: 0.5rem; border-bottom: 1px solid var(--surface-border); color: var(--secondary-color);">
                    Dados de Acesso
                </h3>
                
                <div class="form-group">
                    <label for="nome">Nome Completo</label>
                    <input type="text" id="nome" name="nome" value="<?= isset($usuario) ? htmlspecialchars($usuario['nome']) : '' ?>" required>
                </div>

                <div class="form-group">
                    <label for="email">E-mail (Login)</label>
                    <input type="email" id="email" name="email" value="<?= isset($usuario) ? htmlspecialchars($usuario['email']) : '' ?>" required>
                </div>

                <div class="form-group">
                    <label for="senha">Senha <?= isset($usuario) ? '<small class="text-muted">(Deixe em branco para não alterar)</small>' : '' ?></label>
                    <input type="password" id="senha" name="senha" <?= !isset($usuario) ? 'required' : '' ?>>
                </div>

                <div class="form-group">
                    <label for="papel">Nível de Acesso (Papel)</label>
                    <select id="papel" name="papel" required onchange="toggleCursos(this.value)">
                        <option value="" disabled <?= !isset($usuario) ? 'selected' : '' ?>>Selecione</option>
                        <?php foreach($papeis as $key => $label): ?>
                            <option value="<?= $key ?>" <?= (isset($usuario) && $usuario['papel'] == $key) ? 'selected' : '' ?>><?= $label ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <!-- Coluna 2: Vinculação de Cursos -->
            <div id="cursos-container" style="<?= (isset($usuario) && $usuario['papel'] === 'admin') ? 'opacity: 0.5; pointer-events: none;' : '' ?>">
                <h3 style="font-size: 1.1rem; margin-bottom: 1rem; padding-bottom: 0.5rem; border-bottom: 1px solid var(--surface-border); color: var(--secondary-color);">
                    Vinculação aos Cursos
                </h3>
                
                <p style="font-size: 0.85rem; color: var(--text-muted); margin-bottom: 1rem;">
                    Selecione a quais cursos este usuário terá acesso. (Admins gerenciam todos os cursos automaticamente).
                </p>

                <div style="background: rgba(0,0,0,0.2); padding: 1rem; border-radius: 8px; max-height: 300px; overflow-y: auto;">
                    <?php if(empty($cursos)): ?>
                        <p style="color: var(--warning); font-size: 0.9rem;">Nenhum curso cadastrado na instituição.</p>
                    <?php else: ?>
                        <?php 
                        $vinculados = isset($usuario['cursos']) ? $usuario['cursos'] : []; 
                        foreach($cursos as $c): 
                            // Verifica se este curso está no array de vínculos
                            $checked = in_array($c['id'], $vinculados) ? 'checked' : '';
                        ?>
                            <div style="margin-bottom: 0.8rem; display: flex; align-items: center; gap: 0.8rem;">
                                <input type="checkbox" id="curso_<?= $c['id'] ?>" name="cursos_acesso[]" value="<?= $c['id'] ?>" style="width: auto;" <?= $checked ?>>
                                <label for="curso_<?= $c['id'] ?>" style="margin: 0; cursor: pointer; color: var(--text-main);"><?= htmlspecialchars($c['nome']) ?></label>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div style="text-align: right; padding-top: 1.5rem; border-top: 1px solid var(--surface-border);">
            <button type="submit" class="btn btn-primary">
                <ion-icon name="save-outline" style="margin-right: 8px;"></ion-icon>
                <?= isset($usuario) ? 'Salvar Alterações' : 'Criar Usuário' ?>
            </button>
        </div>
    </form>
</div>

<script>
    function toggleCursos(papel) {
        const container = document.getElementById('cursos-container');
        const checkboxes = container.querySelectorAll('input[type="checkbox"]');
        
        if (papel === 'admin') {
            container.style.opacity = '0.5';
            container.style.pointerEvents = 'none';
            checkboxes.forEach(cb => cb.checked = false);
        } else {
            container.style.opacity = '1';
            container.style.pointerEvents = 'auto';
        }
    }
</script>
