<div class="glass-panel" style="padding: 2rem; max-width: 1000px; margin: 0 auto;">
    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 2rem; padding-bottom: 2rem; border-bottom: 1px solid var(--surface-border);">
        <div style="display: flex; gap: 2rem; align-items: center;">
            <div style="width: 120px; height: 120px; border-radius: 50%; background: var(--surface-border); overflow: hidden; border: 4px solid var(--surface-color);">
                <?php if($aluno['foto_path']): ?>
                    <img src="<?= htmlspecialchars($aluno['foto_path']) ?>" alt="Foto" style="width: 100%; height: 100%; object-fit: cover;">
                <?php else: ?>
                    <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; background: rgba(79, 70, 229, 0.2); color: var(--primary-color); font-weight: bold; font-size: 3rem;">
                        <?= strtoupper(substr($aluno['nome'], 0, 1)) ?>
                    </div>
                <?php endif; ?>
            </div>
            
            <div>
                <h1 style="margin-bottom: 0.5rem; font-size: 2rem;"><?= htmlspecialchars($aluno['nome']) ?></h1>
                <p style="color: var(--secondary-color); font-weight: 500; font-size: 1.1rem; margin-bottom: 0.5rem;">
                    Matrícula: <?= htmlspecialchars($aluno['matricula']) ?>
                </p>
                <p style="color: var(--text-muted); font-size: 0.9rem;">
                    <ion-icon name="mail-outline" style="vertical-align: middle;"></ion-icon> <?= $aluno['email'] ? htmlspecialchars($aluno['email']) : 'Sem email' ?>
                    <span style="margin: 0 10px;">|</span>
                    <ion-icon name="call-outline" style="vertical-align: middle;"></ion-icon> <?= $aluno['telefone'] ? htmlspecialchars($aluno['telefone']) : 'Sem telefone' ?>
                </p>
            </div>
        </div>

        <div>
            <a href="/public/index.php?url=aluno/form/<?= $aluno['id'] ?>" class="btn btn-outline">
                <ion-icon name="create-outline" style="margin-right: 8px;"></ion-icon> Editar Dados
            </a>
            <a href="/public/index.php?url=aluno/index" class="btn btn-outline" style="margin-left: 0.5rem; padding: 0.75rem;">
                <ion-icon name="close-outline"></ion-icon>
            </a>
        </div>
    </div>

    <h3 style="margin-bottom: 1.5rem; color: var(--primary-color);">Histórico de Progressão e Matrículas</h3>

    <?php if(empty($aluno['historico'])): ?>
        <div style="background: rgba(245, 158, 11, 0.1); border-left: 4px solid var(--warning); padding: 1rem; border-radius: 4px; color: var(--text-muted);">
            <ion-icon name="warning-outline" style="vertical-align: middle; color: var(--warning); font-size: 1.2rem;"></ion-icon>
            Este aluno ainda não está vinculado a nenhuma série/turma no sistema. Edite os dados do aluno para realizar uma matrícula imediata ou o importe em bloco.
        </div>
    <?php else: ?>
        <div style="display: flex; flex-direction: column; gap: 1rem;">
            <?php foreach($aluno['historico'] as $linha): ?>
                <div style="padding: 1.5rem; border-radius: 8px; border: 1px solid var(--surface-border); <?= $linha['status'] === 'aberta' ? 'background: rgba(16, 185, 129, 0.05); border-left: 4px solid var(--success);' : 'background: rgba(0,0,0,0.2); border-left: 4px solid var(--text-muted); opacity: 0.8;' ?>">
                    
                    <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                        <div>
                            <h4 style="margin-bottom: 0.3rem;">Ano Letivo: <?= $linha['ano'] ?> - <span style="color: var(--secondary-color);"><?= htmlspecialchars($linha['curso_nome']) ?></span></h4>
                            <p style="font-size: 0.85rem; color: var(--text-muted);">
                                Vinculado em: <?= date('d/m/Y H:i', strtotime($linha['data_vinculo'])) ?>
                            </p>
                        </div>
                        
                        <?php if($linha['status'] === 'aberta'): ?>
                            <span style="background: var(--success); color: white; padding: 0.3rem 0.8rem; border-radius: 12px; font-size: 0.8rem; font-weight: bold;">Série Atual (Cursando)</span>
                        <?php else: ?>
                            <span style="background: rgba(255,255,255,0.1); color: var(--text-muted); padding: 0.3rem 0.8rem; border-radius: 12px; font-size: 0.8rem;">Finalizada (Registro Fixo)</span>
                        <?php endif; ?>
                    </div>
                    
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
