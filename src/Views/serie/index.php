<div class="glass-panel" style="padding: 2rem; margin-bottom: 2rem;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <div style="display: flex; align-items: center;">
            <a href="/public/index.php?url=dashboard/index" class="btn btn-outline" style="margin-right: 1rem; padding: 0.5rem;">
                <ion-icon name="arrow-back-outline"></ion-icon>
            </a>
            <div>
                <h1>Gestão de Séries / Turmas</h1>
                <p class="text-muted">Acompanhe as instâncias ativas de cada curso e o histórico fnalizado</p>
            </div>
        </div>
        <div>
            <a href="/public/index.php?url=serie/form" class="btn btn-primary">
                <ion-icon name="add-circle-outline" style="margin-right: 8px; font-size: 1.2rem;"></ion-icon>
                Abrir Nova Série
            </a>
        </div>
    </div>

    <?php if (empty($series)): ?>
        <div style="text-align: center; padding: 3rem; background: rgba(0,0,0,0.2); border-radius: 8px;">
            <ion-icon name="layers-outline" style="font-size: 4rem; color: var(--text-muted); margin-bottom: 1rem;"></ion-icon>
            <p style="color: var(--text-muted);">Nenhuma série cadastrada. Crie um curso e depois abra uma série.</p>
        </div>
    <?php else: ?>
        <table style="width: 100%; border-collapse: collapse; text-align: left;">
            <thead>
                <tr style="border-bottom: 1px solid var(--surface-border); color: var(--text-muted);">
                    <th style="padding: 1rem;">ID</th>
                    <th style="padding: 1rem;">Curso Vinculado</th>
                    <th style="padding: 1rem;">Ano letivo</th>
                    <th style="padding: 1rem;">Status</th>
                    <th style="padding: 1rem; text-align: right;">Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($series as $serie): ?>
                    <tr style="border-bottom: 1px solid rgba(255,255,255,0.05); transition: background-color var(--transition-fast);">
                        <td style="padding: 1rem; color: var(--text-muted);">#<?= $serie['id'] ?></td>
                        <td style="padding: 1rem; font-weight: 500; color: var(--secondary-color);"><?= htmlspecialchars($serie['curso_nome']) ?></td>
                        <td style="padding: 1rem;"><?= htmlspecialchars($serie['ano']) ?></td>
                        <td style="padding: 1rem;">
                            <?php if($serie['status'] === 'aberta'): ?>
                                <span style="background: rgba(16, 185, 129, 0.2); color: var(--success); padding: 0.3rem 0.8rem; border-radius: 12px; font-size: 0.85rem; font-weight: 500;">Aberta</span>
                            <?php else: ?>
                                <span style="background: rgba(245, 158, 11, 0.2); color: var(--warning); padding: 0.3rem 0.8rem; border-radius: 12px; font-size: 0.85rem; font-weight: 500;">Finalizada (Histórico)</span>
                            <?php endif; ?>
                        </td>
                        <td style="padding: 1rem; text-align: right;">
                            <?php if($serie['status'] === 'aberta'): ?>
                                <a href="/public/index.php?url=serie/encerrar/<?= $serie['id'] ?>" class="btn btn-outline" style="padding: 0.4rem 0.8rem; font-size: 0.85rem; color: var(--danger); border-color: rgba(239, 68, 68, 0.3);" onclick="return confirm('Tem certeza? Isso fechará a série e transformará os registros atuais dos alunos em histórico permanente.');">
                                    <ion-icon name="lock-closed-outline" style="margin-right: 4px;"></ion-icon> Encerrar Ano
                                </a>
                            <?php else: ?>
                                <span class="text-muted" style="font-size: 0.85rem;">Fechada p/ Alterações</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
