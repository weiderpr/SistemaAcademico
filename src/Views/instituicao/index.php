<div class="glass-panel" style="padding: 2rem; max-width: 800px; margin: 0 auto;">
    <div style="display: flex; align-items: center; margin-bottom: 2rem;">
        <a href="/public/index.php?url=dashboard/index" class="btn btn-outline" style="margin-right: 1rem; padding: 0.5rem;">
            <ion-icon name="arrow-back-outline"></ion-icon>
        </a>
        <div>
            <h1>Gerenciar Instituição</h1>
            <p class="text-muted">Atualize as informações base do sistema</p>
        </div>
    </div>

    <form action="/public/index.php?url=instituicao/salvar" method="POST" enctype="multipart/form-data">
        
        <div style="display: flex; gap: 2rem; margin-bottom: 2rem;">
            <!-- Logo Section -->
            <div style="width: 200px; text-align: center;">
                <div style="width: 150px; height: 150px; border-radius: 50%; background: var(--surface-color); border: 2px dashed var(--surface-border); margin: 0 auto 1rem; display: flex; align-items: center; justify-content: center; overflow: hidden; position: relative;">
                    <?php if(!empty($instituicao['logotipo_path'])): ?>
                        <img src="<?= htmlspecialchars($instituicao['logotipo_path']) ?>" alt="Logotipo" style="width: 100%; height: 100%; object-fit: cover;">
                    <?php else: ?>
                        <ion-icon name="image-outline" style="font-size: 3rem; color: var(--text-muted);"></ion-icon>
                    <?php endif; ?>
                </div>
                
                <label for="logo" class="btn btn-outline" style="padding: 0.5rem 1rem; font-size: 0.85rem; cursor: pointer;">
                    Alterar Logo
                </label>
                <input type="file" id="logo" name="logo" accept="image/png, image/jpeg, image/webp" style="display: none;">
            </div>

            <!-- Dados Form -->
            <div style="flex-grow: 1;">
                <div class="form-group">
                    <label for="nome">Nome da Instituição</label>
                    <input type="text" id="nome" name="nome" value="<?= htmlspecialchars($instituicao['nome']) ?>" required>
                </div>

                <div class="form-group">
                    <label for="cnpj">CNPJ</label>
                    <input type="text" id="cnpj" name="cnpj" value="<?= htmlspecialchars($instituicao['cnpj']) ?>" required placeholder="00.000.000/0001-00">
                </div>
            </div>
        </div>

        <div class="form-group">
            <label for="endereco">Endereço Completo</label>
            <textarea id="endereco" name="endereco" rows="3" required><?= htmlspecialchars($instituicao['endereco']) ?></textarea>
        </div>

        <div style="text-align: right; margin-top: 2rem; padding-top: 1.5rem; border-top: 1px solid var(--surface-border);">
            <button type="submit" class="btn btn-primary">
                <ion-icon name="save-outline" style="margin-right: 8px;"></ion-icon>
                Salvar Alterações
            </button>
        </div>
    </form>
</div>
