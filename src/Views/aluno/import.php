<div class="glass-panel" style="padding: 2rem; max-width: 700px; margin: 0 auto;">
    <div style="display: flex; align-items: center; margin-bottom: 2rem;">
        <a href="/public/index.php?url=aluno/index" class="btn btn-outline" style="margin-right: 1rem; padding: 0.5rem;">
            <ion-icon name="arrow-back-outline"></ion-icon>
        </a>
        <div>
            <h1>Importar em Bloco (Excel)</h1>
            <p class="text-muted">Cadastre e matricule múltiplos alunos simultaneamente</p>
        </div>
    </div>

    <!-- Instructions Block -->
    <div style="background: rgba(6, 182, 212, 0.1); border-left: 4px solid var(--secondary-color); padding: 1.5rem; border-radius: 4px; margin-bottom: 2.5rem;">
        <h4 style="color: var(--secondary-color); margin-bottom: 0.5rem;"><ion-icon name="information-circle-outline" style="vertical-align: middle; font-size: 1.2rem;"></ion-icon> Como estruturar seu arquivo</h4>
        <p style="font-size: 0.9rem; color: var(--text-main); margin-bottom: 1rem; line-height: 1.5;">
            Sua planilha (<strong>.xlsx ou .csv</strong>) deve ter exatamente as duas colunas abaixo na ordem indicada. O sistema ignorará a primeira linha como cabeçalho.
        </p>
        
        <table style="width: 100%; border-collapse: collapse; font-size: 0.85rem; background: rgba(0,0,0,0.2);">
            <thead>
                <tr style="border-bottom: 1px solid var(--surface-border); color: var(--text-muted);">
                    <th style="padding: 0.8rem; border-right: 1px solid var(--surface-border);">A (Coluna 1)</th>
                    <th style="padding: 0.8rem;">B (Coluna 2)</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td style="padding: 0.8rem; border-right: 1px solid var(--surface-border); font-weight: bold; color: var(--primary-color);">Matrícula Única</td>
                    <td style="padding: 0.8rem; font-weight: bold; color: var(--primary-color);">Nome Completo</td>
                </tr>
                <tr style="color: var(--text-muted);">
                    <td style="padding: 0.8rem; border-right: 1px solid var(--surface-border);">20241A</td>
                    <td style="padding: 0.8rem;">João da Silva</td>
                </tr>
                <tr style="color: var(--text-muted);">
                    <td style="padding: 0.8rem; border-right: 1px solid var(--surface-border);">20241B</td>
                    <td style="padding: 0.8rem;">Maria dos Santos</td>
                </tr>
            </tbody>
        </table>
        
        <p style="font-size: 0.85rem; color: var(--text-muted); margin-top: 1rem; margin-bottom: 0;">
            <em>* Se o aluno já existir no sistema (por matrícula), seus dados pessoais serão preservados e ele será apenas matriculado na Turma Selecionada.</em>
        </p>
    </div>

    <form action="/public/index.php?url=aluno/processImport" method="POST" enctype="multipart/form-data">
        
        <div class="form-group" style="margin-bottom: 1.5rem;">
            <label for="serie_id">Série/Turma de Destino (Obrigatório)</label>
            <select id="serie_id" name="serie_id" required>
                <option value="" disabled selected>Selecione a turma...</option>
                <?php foreach($seriesAbertas as $s): ?>
                    <option value="<?= $s['id'] ?>">Ano <?= $s['ano'] ?> - <?= htmlspecialchars($s['curso_nome']) ?></option>
                <?php endforeach; ?>
            </select>
            <small style="color: var(--text-muted); display: block; margin-top: 0.5rem;">
                Apenas séries ABERTAS estão disponíveis para matrícula.
            </small>
        </div>

        <div class="form-group" style="margin-bottom: 2.5rem;">
            <label for="arquivo_excel">Anexar Arquivo</label>
            <div style="border: 2px dashed rgba(79, 70, 229, 0.5); padding: 2rem; border-radius: 8px; text-align: center; background: rgba(0,0,0,0.1); transition: all var(--transition-fast);" id="dropzone">
                <ion-icon name="cloud-upload-outline" style="font-size: 3rem; color: var(--primary-color); margin-bottom: 1rem;"></ion-icon>
                <input type="file" id="arquivo_excel" name="arquivo_excel" accept=".xlsx,.xls,.csv" required style="display: block; width: 100%; max-width: 300px; margin: 0 auto;">
            </div>
        </div>

        <div style="text-align: right; padding-top: 1.5rem; border-top: 1px solid var(--surface-border);">
            <button type="submit" class="btn btn-primary" style="padding: 0.8rem 2rem;">
                <ion-icon name="play-outline" style="margin-right: 8px;"></ion-icon>
                Processar Base
            </button>
        </div>
    </form>
</div>
