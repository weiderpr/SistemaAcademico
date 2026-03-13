<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($title) ? htmlspecialchars($title) . ' - Gestão Escolar' : 'Sistema de Gestão Escolar' ?></title>
    <link rel="stylesheet" href="/public/assets/css/style.css">
    <!-- Ionicons for beautiful, lightweight icons -->
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
</head>
<body>

    <?php if (!isset($hideLayout) || !$hideLayout): ?>
    <nav class="navbar glass-panel" style="border-radius: 0; border-top: none; border-left: none; border-right: none;">
        <div class="navbar-brand">
            <ion-icon name="school-outline" style="vertical-align: middle; margin-right: 8px;"></ion-icon>
            GestãoEscolar
        </div>
        <div class="navbar-user">
            <?php if (isset($_SESSION['usuario_nome'])): ?>
                <span>Olá, <?= htmlspecialchars($_SESSION['usuario_nome']) ?></span>
                <a href="/public/index.php?url=login/logout" class="btn btn-outline" style="margin-left: 1rem; padding: 0.4rem 1rem; font-size: 0.9rem;">
                    Sair
                </a>
            <?php endif; ?>
        </div>
    </nav>
    <?php endif; ?>

    <main class="main-container">
        <!-- Message Flashing / Alerts System Placeholder -->
        <?php if (isset($_SESSION['mensagem'])): ?>
            <div class="alert alert-success" style="padding: 1rem; background: rgba(16, 185, 129, 0.2); border-left: 4px solid var(--success); margin-bottom: 1.5rem; border-radius: 4px;">
                <?= htmlspecialchars($_SESSION['mensagem']) ?>
            </div>
            <?php unset($_SESSION['mensagem']); ?>
        <?php endif; ?>
        
        <?php if (isset($_SESSION['erro'])): ?>
            <div class="alert alert-danger" style="padding: 1rem; background: rgba(239, 68, 68, 0.2); border-left: 4px solid var(--danger); margin-bottom: 1.5rem; border-radius: 4px;">
                <?= htmlspecialchars($_SESSION['erro']) ?>
            </div>
            <?php unset($_SESSION['erro']); ?>
        <?php endif; ?>

        <!-- Content Injected by the Controller -->
        <?= $content ?>
    </main>

    <script>
        // Micro-interactions and generic UI js goes here.
    </script>
</body>
</html>
