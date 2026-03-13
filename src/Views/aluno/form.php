<div class="glass-panel" style="padding: 2rem; max-width: 900px; margin: 0 auto;">
    <div style="display: flex; align-items: center; margin-bottom: 2rem;">
        <a href="/public/index.php?url=aluno/index" class="btn btn-outline" style="margin-right: 1rem; padding: 0.5rem;">
            <ion-icon name="arrow-back-outline"></ion-icon>
        </a>
        <div>
            <h1><?= isset($aluno) ? 'Editar Aluno' : 'Novo Aluno' ?></h1>
            <p class="text-muted">Preencha a ficha cadastral do aluno</p>
        </div>
    </div>

    <form action="/public/index.php?url=aluno/salvar" method="POST" enctype="multipart/form-data">
        <?php if(isset($aluno)): ?>
            <input type="hidden" name="id" value="<?= $aluno['id'] ?>">
        <?php endif; ?>

        <div style="display: flex; gap: 2rem; margin-bottom: 2rem;">
            
            <!-- Coluna 1: Foto -->
            <div style="width: 200px; text-align: center;">
                <div style="width: 150px; height: 150px; border-radius: 50%; background: var(--surface-color); border: 2px dashed var(--surface-border); margin: 0 auto 1rem; display: flex; align-items: center; justify-content: center; overflow: hidden; position: relative;">
                    <?php if(isset($aluno) && !empty($aluno['foto_path'])): ?>
                        <img src="<?= htmlspecialchars($aluno['foto_path']) ?>" alt="Foto" id="preview-foto" style="width: 100%; height: 100%; object-fit: cover;">
                    <?php else: ?>
                        <ion-icon name="camera-outline" style="font-size: 3rem; color: var(--text-muted);"></ion-icon>
                        <img src="" id="preview-foto" style="display: none; position: absolute; top:0; left:0; width: 100%; height: 100%; object-fit: cover;">
                    <?php endif; ?>
                </div>
                
                <label for="foto" class="btn btn-outline" style="padding: 0.5rem 1rem; font-size: 0.85rem; cursor: pointer;">
                    Escolher Imagem
                </label>
                <input type="file" id="foto" name="foto" accept="image/png, image/jpeg, image/webp" style="display: none;" onchange="previewImage(this)">
            </div>

            <!-- Coluna 2: Dados Pessoais -->
            <div style="flex-grow: 1;">
                <h3 style="font-size: 1.1rem; margin-bottom: 1rem; padding-bottom: 0.5rem; border-bottom: 1px solid var(--surface-border); color: var(--secondary-color);">
                    <ion-icon name="id-card-outline" style="vertical-align: middle; margin-right: 5px;"></ion-icon> Identificação Base
                </h3>
                
                <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 1rem;">
                    <div class="form-group">
                        <label for="matricula">Nº da Matrícula</label>
                        <input type="text" id="matricula" name="matricula" value="<?= isset($aluno) ? htmlspecialchars($aluno['matricula']) : '' ?>" required placeholder="Ex: 202610A">
                    </div>

                    <div class="form-group">
                        <label for="nome">Nome Completo</label>
                        <input type="text" id="nome" name="nome" value="<?= isset($aluno) ? htmlspecialchars($aluno['nome']) : '' ?>" required>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="form-group" style="margin-bottom: 0;">
                        <label for="email">E-mail</label>
                        <input type="email" id="email" name="email" value="<?= isset($aluno) ? htmlspecialchars($aluno['email']) : '' ?>" placeholder="e-mail de contato">
                    </div>

                    <div class="form-group" style="margin-bottom: 0;">
                        <label for="telefone">Telefone</label>
                        <input type="text" id="telefone" name="telefone" value="<?= isset($aluno) ? htmlspecialchars($aluno['telefone']) : '' ?>" placeholder="(00) 00000-0000">
                    </div>
                </div>
            </div>
        </div>

        <div class="form-group" style="margin-bottom: 2rem;">
            <label for="endereco">Endereço Completo</label>
            <input type="text" id="endereco" name="endereco" value="<?= isset($aluno) ? htmlspecialchars($aluno['endereco']) : '' ?>" placeholder="Rua, Número, Bairro, CEP, Cidade, Estado">
        </div>

        <!-- Matrícula na Série (Opcional ao cadastrar) -->
        <h3 style="font-size: 1.1rem; margin-bottom: 1rem; padding-bottom: 0.5rem; border-bottom: 1px solid var(--surface-border); color: var(--primary-color);">
            <ion-icon name="school-outline" style="vertical-align: middle; margin-right: 5px;"></ion-icon> Vínculo Acadêmico (Matrícula)
        </h3>
        
        <div class="form-group">
            <label for="serie_id">Matricular / Transferir para Turma Aberta</label>
            <select id="serie_id" name="serie_id">
                <option value="">Apenas manter o cadastro / Ignorar</option>
                <?php foreach($seriesAbertas as $s): ?>
                    <option value="<?= $s['id'] ?>">Série Ano <?= $s['ano'] ?> - <?= htmlspecialchars($s['curso_nome']) ?></option>
                <?php endforeach; ?>
            </select>
            <small style="color: var(--text-muted); display: block; margin-top: 0.5rem;">
                Você pode vincular o aluno a uma turma aberta. Se ele já tiver histórico finalizado anterior, este será mantido intacto.
            </small>
        </div>

        <div style="text-align: right; padding-top: 1.5rem; border-top: 1px solid var(--surface-border);">
            <button type="submit" class="btn btn-primary">
                <ion-icon name="save-outline" style="margin-right: 8px;"></ion-icon>
                <?= isset($aluno) ? 'Salvar Alterações' : 'Finalizar Cadastro' ?>
            </button>
        </div>
    </form>
</div>

<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('preview-foto').src = e.target.result;
            document.getElementById('preview-foto').style.display = 'block';
            
            // Oculta o ícone padrao
            const icon = document.querySelector('ion-icon[name="camera-outline"]');
            if(icon) icon.style.display = 'none';
        }
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
