<?php
/**
 * Login page
 */

// Don't require login for this page
require_once __DIR__ . '/../src/bootstrap.php';

// If already logged in, redirect to dashboard
if (Auth::isLoggedIn()) {
    header('Location: /index.php?page=overview');
    exit;
}

// Handle login form submission
$error = null;
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if (!$email || !$password) {
        $error = 'Email et mot de passe requis';
    } else {
        try {
            if (Auth::login($email, $password)) {
                $_SESSION['login_time'] = time();
                header('Location: /index.php?page=overview');
                exit;
            } else {
                $error = 'Email ou mot de passe incorrect';
                Helpers::log('WARNING', 'Failed login attempt', ['email' => $email]);
            }
        } catch (Exception $e) {
            $error = 'Erreur lors de la connexion: ' . $e->getMessage();
            Helpers::log('ERROR', 'Login error: ' . $e->getMessage());
        }
    }
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion — Pilotage avis Google</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=IBM+Plex+Mono:wght@400;500&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --ink: #13150f;
            --ink-soft: #4a4d42;
            --ink-faint: #8a8d7e;
            --paper: #f6f4ec;
            --paper-raised: #fffefa;
            --line: #dcd8c6;
            --line-strong: #13150f;
            --signal: #e8542c;
            --bad: #a3342a;
            --mono: 'IBM Plex Mono', monospace;
            --display: 'Space Grotesk', sans-serif;
            --sans: 'Inter', sans-serif;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: var(--paper);
            color: var(--ink);
            font-family: var(--sans);
            font-size: 15px;
            line-height: 1.5;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
        }

        .login-wrapper {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .login-card {
            width: 380px;
            background: var(--paper-raised);
            padding: 40px 36px;
            border: 1px solid rgba(246, 244, 236, 0.15);
            border-radius: 8px;
        }

        .login-mark {
            font-family: var(--mono);
            font-size: 11px;
            letter-spacing: 0.12em;
            color: var(--ink-faint);
            text-transform: uppercase;
            margin-bottom: 8px;
        }

        .login-title {
            font-family: var(--display);
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 28px;
        }

        .form-group {
            margin-bottom: 16px;
        }

        .field-label {
            font-family: var(--mono);
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: var(--ink-soft);
            margin-bottom: 6px;
            display: block;
        }

        .field-input {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid var(--line);
            border-radius: 5px;
            font-family: var(--sans);
            font-size: 14px;
            background: var(--paper);
            color: var(--ink);
        }

        .field-input:focus {
            outline: none;
            border-color: var(--line-strong);
            box-shadow: 0 0 0 2px rgba(232, 84, 44, 0.1);
        }

        .btn {
            width: 100%;
            margin-top: 8px;
            padding: 12px;
            background: var(--ink);
            color: var(--paper);
            border: 1px solid var(--line-strong);
            border-radius: 5px;
            font-family: var(--sans);
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: opacity 0.12s;
        }

        .btn:hover {
            opacity: 0.85;
        }

        .alert {
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 16px;
            font-size: 13px;
        }

        .alert-error {
            background: rgba(163, 52, 42, 0.1);
            border: 1px solid var(--bad);
            color: var(--bad);
        }

        .login-footer {
            margin-top: 20px;
            font-size: 12px;
            color: var(--ink-faint);
            text-align: center;
        }

        .login-footer a {
            color: var(--signal);
            text-decoration: none;
        }

        .login-footer a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="login-wrapper">
        <div class="login-card">
            <div class="login-mark">Réseau · Accès privé</div>
            <div class="login-title">Pilotage avis Google</div>

            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo Helpers::escape($error); ?></div>
            <?php endif; ?>

            <form method="POST" action="/login.php">
                <div class="form-group">
                    <label class="field-label">Identifiant</label>
                    <input
                        type="email"
                        name="email"
                        class="field-input"
                        placeholder="votre@email.com"
                        value="<?php echo Helpers::escape($_POST['email'] ?? ''); ?>"
                        required
                        autofocus
                    >
                </div>

                <div class="form-group">
                    <label class="field-label">Mot de passe</label>
                    <input
                        type="password"
                        name="password"
                        class="field-input"
                        placeholder="••••••••••••"
                        required
                    >
                </div>

                <button type="submit" class="btn">Entrer</button>
            </form>

            <div class="login-footer">
                Outil interne de pilotage — 19 établissements
            </div>
        </div>
    </div>
</body>
</html>
