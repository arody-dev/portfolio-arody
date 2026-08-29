<?php
$host = 'sql210.infinityfree.com';
$dbname = 'if0_42765751_portfolio_db';
$username = 'if0_42765751';
$password = 'Arody2026Web';

$message_status = "";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nom_input = isset($_POST['nom']) ? trim($_POST['nom']) : '';
    $email_input = isset($_POST['email']) ? trim($_POST['email']) : '';
    $whatsapp_input = isset($_POST['whatsapp']) ? trim($_POST['whatsapp']) : '';
    $message_input = isset($_POST['message']) ? trim($_POST['message']) : '';

    $nom_exp = htmlspecialchars($nom_input);
    $email_exp = filter_var($email_input, FILTER_VALIDATE_EMAIL);
    $whatsapp_exp = htmlspecialchars($whatsapp_input);
    $message_content = htmlspecialchars($message_input);

    if (!empty($nom_exp) && $email_exp && !empty($message_content)) {
        $stmt = $pdo->prepare("INSERT INTO messages (nom, email, whatsapp, message) VALUES (:nom, :email, :whatsapp, :message)");
        
        $params = array(
            ':nom' => $nom_exp,
            ':email' => $email_exp,
            ':whatsapp' => $whatsapp_exp,
            ':message' => $message_content
        );
        
        $success = $stmt->execute($params);

        if ($success) {
            $message_status = "<p class='status-msg success'>Message envoyé avec succès !</p>";
        } else {
            $message_status = "<p class='status-msg error'>Erreur lors de l'enregistrement.</p>";
        }
    } else {
        $message_status = "<p class='status-msg error'>Veuillez remplir tous les champs obligatoires.</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Me contacter - Arody Biansika</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { background-color: #0f172a; display: flex; justify-content: center; align-items: center; min-height: 100vh; }
        
        .window { background: #ffffff; width: 340px; border-radius: 12px; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.3); overflow: hidden; }
        .window-header { background: #f1f5f9; padding: 10px 14px; display: flex; align-items: center; position: relative; }
        .dots { display: flex; gap: 6px; }
        .dot { width: 10px; height: 10px; border-radius: 50%; }
        .dot-red { background-color: #ff5f56; }
        .dot-yellow { background-color: #ffbd2e; }
        .dot-green { background-color: #27c93f; }
        .window-title { position: absolute; width: 100%; text-align: center; left: 0; font-size: 0.75rem; color: #64748b; font-weight: 600; }
        
        .contact-card { padding: 25px 20px; background-color: #fafafa; }
        
        .contact-profile-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid #e2e8f0;
        }

        .contact-photo {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            object-fit: cover;
            object-position: center 20%;
            border: 2px solid #e0e7ff;
            flex-shrink: 0;
        }

        .contact-name { font-size: 0.95rem; font-weight: 700; color: #1e293b; display: block; }
        .contact-title { font-size: 0.8rem; color: #64748b; display: block; }

        .form-group { margin-bottom: 12px; text-align: left; }
        .form-group label { display: block; font-size: 0.75rem; font-weight: 700; color: #334155; margin-bottom: 4px; }
        .form-group input, .form-group textarea { 
            width: 100%; padding: 8px 10px; border: 1px solid #e2e8f0; 
            background-color: #f8fafc; border-radius: 6px; font-size: 0.85rem; outline: none; 
        }
        .form-group textarea { resize: none; height: 60px; }
        
        .btn-submit { 
            float: right; background-color: #6366f1; color: white; border: none; 
            padding: 8px 16px; border-radius: 6px; font-weight: 600; cursor: pointer; 
        }

        .status-msg { font-size: 0.8rem; text-align: center; padding: 8px; margin-bottom: 15px; border-radius: 6px; }
        .status-msg.success { color: #16a34a; background-color: #f0fdf4; border: 1px solid #d1fae5; }
        .status-msg.error { color: #dc2626; background-color: #fef2f2; border: 1px solid #fee2e2; }
        
        .back-link { display: inline-block; font-size: 0.75rem; color: #64748b; text-decoration: none; margin-top: 15px; }
        .back-link:hover { text-decoration: underline; }
    </style>
</head>
<body>

    <div class="window">
        <div class="window-header">
            <div class="dots">
                <span class="dot dot-red"></span>
                <span class="dot dot-yellow"></span>
                <span class="dot dot-green"></span>
            </div>
            <div class="window-title">Arody Biansika - Contact</div>
        </div>

        <div class="contact-card">
            <div class="contact-profile-header">
                <img src="photo.jpeg" alt="Arody Biansika" class="contact-photo">
                <div>
                    <span class="contact-name">Arody Biansika</span>
                    <span class="contact-title">Développeur & Ir Réseau</span>
                </div>
            </div>

            <?php if (!empty($message_status)) echo $message_status; ?>

            <form action="contact.php" method="POST">
                <div class="form-group">
                    <label for="nom">Nom *</label>
                    <input type="text" name="nom" id="nom" required>
                </div>
                <div class="form-group">
                    <label for="email">Email *</label>
                    <input type="email" name="email" id="email" required>
                </div>
                <div class="form-group">
                    <label for="whatsapp">N° WhatsApp (ex: +243...)</label>
                    <input type="tel" name="whatsapp" id="whatsapp" placeholder="+243...">
                </div>
                <div class="form-group">
                    <label for="message">Message *</label>
                    <textarea name="message" id="message" required></textarea>
                </div>
                <button type="submit" class="btn-submit">Envoyer</button>
            </form>
            
            <a href="index.php" class="back-link">← Retour à l'accueil</a>
        </div>
    </div>

</body>
</html>