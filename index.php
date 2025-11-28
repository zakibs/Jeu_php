<?php
session_start();

// Initialisation de la session si nécessaire
if (!isset($_SESSION['nombreSecret'])) {
    $_SESSION['nombreSecret'] = rand(1, 100);
    $_SESSION['tentatives'] = 0;
    $_SESSION['maxTentatives'] = 10;
}

$message = "";
$partieTerminee = false;

// Traitement du formulaire
if (isset($_POST['nombre']) && !$partieTerminee) {
    $_SESSION['tentatives']++;
    $nombreUtilisateur = (int)$_POST['nombre'];
    
    // Validation
    if ($nombreUtilisateur < 1 || $nombreUtilisateur > 100) {
        $message = "Veuillez entrer un nombre entre 1 et 100.";
        $_SESSION['tentatives']--; // On ne compte pas cette tentative
    } elseif ($nombreUtilisateur < $_SESSION['nombreSecret']) {
        $message = "Trop petit !";
    } elseif ($nombreUtilisateur > $_SESSION['nombreSecret']) {
        $message = "Trop grand !";
    } else {
        $message = "🎉 Bravo ! Vous avez deviné le nombre " . $_SESSION['nombreSecret'] . " en " . $_SESSION['tentatives'] . " tentatives !";
        $partieTerminee = true;
    }
    
    // Vérifier si le nombre maximum de tentatives est atteint
    if ($_SESSION['tentatives'] >= $_SESSION['maxTentatives'] && !$partieTerminee) {
        $message = "💥 Game Over ! Le nombre était " . $_SESSION['nombreSecret'] . ". Vous avez utilisé toutes vos tentatives.";
        $partieTerminee = true;
    }
}

// Réinitialiser le jeu
if (isset($_POST['rejouer'])) {
    session_destroy();
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Devine le Nombre</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
            padding: 40px;
            max-width: 500px;
            width: 100%;
            text-align: center;
        }

        h1 {
            color: #333;
            margin-bottom: 10px;
            font-size: 2.5em;
            background: linear-gradient(135deg, #667eea, #764ba2);
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .sous-titre {
            color: #666;
            margin-bottom: 30px;
            font-size: 1.1em;
        }

        .tentatives {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            border-left: 4px solid #667eea;
        }

        .tentatives h3 {
            color: #333;
            margin-bottom: 5px;
        }

        .progress-bar {
            background: #e9ecef;
            border-radius: 10px;
            height: 10px;
            margin: 10px 0;
            overflow: hidden;
        }

        .progress {
            background: linear-gradient(135deg, #667eea, #764ba2);
            height: 100%;
            border-radius: 10px;
            transition: width 0.3s ease;
        }

        .form-group {
            margin-bottom: 25px;
        }

        input[type="number"] {
            width: 100%;
            padding: 15px;
            border: 2px solid #e9ecef;
            border-radius: 10px;
            font-size: 1.1em;
            text-align: center;
            transition: border-color 0.3s ease;
        }

        input[type="number"]:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .btn {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border: none;
            padding: 15px 30px;
            border-radius: 10px;
            font-size: 1.1em;
            cursor: pointer;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            width: 100%;
            margin-bottom: 15px;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        .btn-rejouer {
            background: linear-gradient(135deg, #28a745, #20c997);
        }

        .message {
            padding: 20px;
            border-radius: 10px;
            margin: 20px 0;
            font-weight: bold;
            font-size: 1.1em;
        }

        .message.success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .message.error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .message.info {
            background: #d1ecf1;
            color: #0c5460;
            border: 1px solid #bee5eb;
        }

        .historique {
            margin-top: 20px;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 10px;
            text-align: left;
        }

        .historique h4 {
            color: #333;
            margin-bottom: 10px;
        }

        .regles {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 20px;
            text-align: left;
        }

        .regles h3 {
            color: #856404;
            margin-bottom: 10px;
        }

        .regles ul {
            color: #856404;
            padding-left: 20px;
        }

        .regles li {
            margin-bottom: 5px;
        }

        @media (max-width: 480px) {
            .container {
                padding: 20px;
            }
            
            h1 {
                font-size: 2em;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🎯 Devine le Nombre</h1>
        <p class="sous-titre">Trouvez le nombre mystère entre 1 et 100</p>
        
        <div class="regles">
            <h3>📋 Règles du jeu :</h3>
            <ul>
                <li>Le nombre mystère est entre 1 et 100</li>
                <li>Vous avez maximum <?php echo $_SESSION['maxTentatives']; ?> tentatives</li>
                <li>À chaque essai, on vous dira si c'est "Trop petit" ou "Trop grand"</li>
            </ul>
        </div>

        <div class="tentatives">
            <h3>Tentatives : <?php echo $_SESSION['tentatives']; ?>/<?php echo $_SESSION['maxTentatives']; ?></h3>
            <div class="progress-bar">
                <div class="progress" style="width: <?php echo ($_SESSION['tentatives'] / $_SESSION['maxTentatives']) * 100; ?>%"></div>
            </div>
            <p>Il vous reste <?php echo $_SESSION['maxTentatives'] - $_SESSION['tentatives']; ?> tentatives</p>
        </div>

        <?php if (!empty($message)): ?>
            <div class="message <?php 
                if (strpos($message, 'Bravo') !== false) echo 'success';
                elseif (strpos($message, 'Game Over') !== false) echo 'error';
                else echo 'info';
            ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <?php if (!$partieTerminee && $_SESSION['tentatives'] < $_SESSION['maxTentatives']): ?>
            <form method="POST" action="">
                <div class="form-group">
                    <input type="number" name="nombre" min="1" max="100" 
                           placeholder="Entrez un nombre entre 1 et 100" required 
                           autofocus autocomplete="off">
                </div>
                <button type="submit" class="btn">🎯 Deviner</button>
            </form>
        <?php else: ?>
            <form method="POST" action="">
                <button type="submit" name="rejouer" class="btn btn-rejouer">🔄 Rejouer</button>
            </form>
        <?php endif; ?>

        <div class="historique">
            <h4>📊 Statistiques de la partie :</h4>
            <p><strong>Nombre secret :</strong> 
                <?php echo $partieTerminee ? $_SESSION['nombreSecret'] : '???'; ?>
            </p>
            <p><strong>Tentatives utilisées :</strong> <?php echo $_SESSION['tentatives']; ?></p>
            <p><strong>Statut :</strong> 
                <?php 
                    if ($partieTerminee && strpos($message, 'Bravo') !== false) {
                        echo '🎉 Victoire !';
                    } elseif ($partieTerminee) {
                        echo '💥 Défaite';
                    } else {
                        echo '🔄 En cours...';
                    }
                ?>
            </p>
        </div>
    </div>

    <script>
        // Focus sur le champ de saisie
        document.querySelector('input[name="nombre"]')?.focus();
        
        // Empêcher la soumission du formulaire avec Entrée si le jeu est terminé
        document.addEventListener('keypress', function(e) {
            if (e.key === 'Enter' && <?php echo $partieTerminee ? 'true' : 'false'; ?>) {
                e.preventDefault();
            }
        });
    </script>
</body>
</html>