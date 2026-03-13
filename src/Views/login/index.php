<div class="auth-wrapper">
    <div class="glass-panel auth-form-container">
        
        <div style="text-align: center; margin-bottom: 2rem;">
            <ion-icon name="school-outline" style="font-size: 4rem; color: var(--secondary-color);"></ion-icon>
        </div>
        
        <h2 class="auth-title">Bem-vindo de volta</h2>
        <p class="auth-subtitle">Acesso ao Sistema de Gestão Escolar</p>

        <?php if (isset($_SESSION['erro'])): ?>
            <div class="alert alert-danger" style="padding: 1rem; background: rgba(239, 68, 68, 0.2); border-left: 4px solid var(--danger); margin-bottom: 1.5rem; border-radius: 4px; font-size: 0.9rem;">
                <ion-icon name="alert-circle-outline" style="vertical-align: middle;"></ion-icon>
                <?= htmlspecialchars($_SESSION['erro']) ?>
            </div>
            <?php unset($_SESSION['erro']); ?>
        <?php endif; ?>
        
        <?php if (isset($_SESSION['mensagem'])): ?>
            <div class="alert alert-success" style="padding: 1rem; background: rgba(16, 185, 129, 0.2); border-left: 4px solid var(--success); margin-bottom: 1.5rem; border-radius: 4px; font-size: 0.9rem;">
                <ion-icon name="checkmark-circle-outline" style="vertical-align: middle;"></ion-icon>
                <?= htmlspecialchars($_SESSION['mensagem']) ?>
            </div>
            <?php unset($_SESSION['mensagem']); ?>
        <?php endif; ?>

        <form action="/public/index.php?url=login/auth" method="POST">
            <div class="form-group">
                <label for="email">E-mail Corporativo</label>
                <input type="email" id="email" name="email" placeholder="admin@gestaoalunos.com" required autofocus autocomplete="email">
            </div>

            <div class="form-group">
                <label for="senha">Senha</label>
                <input type="password" id="senha" name="senha" placeholder="••••••••" required autocomplete="current-password">
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 1rem;">
                <ion-icon name="log-in-outline" style="margin-right: 8px; font-size: 1.2rem;"></ion-icon>
                Entrar no Sistema
            </button>
        </form>
        
        <div style="text-align: center; margin-top: 2rem; border-top: 1px solid var(--surface-border); padding-top: 1.5rem;">
            <p style="font-size: 0.85rem; color: var(--text-muted);">
                Esqueceu sua senha? Procure a administração da Instituição.
            </p>
        </div>
    </div>
</div>
