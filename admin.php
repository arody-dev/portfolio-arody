<?php
$host = 'sql210.infinityfree.com';
$dbname = 'if0_42765751_portfolio_db';
$username = 'if0_42765751';
$password = 'Arody2026Web';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $stmt = $pdo->query("SELECT * FROM messages ORDER BY id DESC");
    $messages = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administration - Messages reçus</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { background-color: #0f172a; color: #1e293b; padding: 30px 15px; }
        .container { max-width: 1000px; margin: 0 auto; background: #ffffff; padding: 25px; border-radius: 12px; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.3); }
        h1 { color: #4f46e5; font-size: 1.4rem; margin-bottom: 20px; border-bottom: 2px solid #f1f5f9; padding-bottom: 10px; }
        
        .table-responsive { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { text-align: left; padding: 12px 10px; border-bottom: 1px solid #e2e8f0; font-size: 0.85rem; }
        th { background-color: #6366f1; color: #ffffff; font-weight: 600; }
        tr:hover { background-color: #f8fafc; }
        
        .date { color: #64748b; font-size: 0.75rem; white-space: nowrap; }
        .whatsapp-num { font-weight: 600; color: #0f172a; white-space: nowrap; }
        
        .btn-wa {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            background-color: #25D366;
            color: white;
            padding: 5px 10px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 0.75rem;
            font-weight: 700;
            margin-top: 4px;
            transition: background 0.2s;
        }
        .btn-wa:hover { background-color: #128C7E; }

        .back-btn { display: inline-block; margin-top: 20px; text-decoration: none; color: #6366f1; font-weight: 600; font-size: 0.85rem; }
        .back-btn:hover { text-decoration: underline; }
    </style>
</head>
<body>

    <div class="container">
        <h1>Messages reçus dans la base de données (<?php echo count($messages); ?>)</h1>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nom</th>
                        <th>Email</th>
                        <th>N° WhatsApp</th>
                        <th>Message</th>
                        <th>Date d'envoi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($messages)): ?>
                        <tr>
                            <td colspan="6" style="text-align: center; color: #64748b; padding: 20px;">
                                Aucun message reçu pour le moment.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($messages as $msg): ?>
                            <?php 
                                // Nettoyage du numéro pour le lien WhatsApp (suppression des espaces et symboles)
                                $wa_number = isset($msg['whatsapp']) ? preg_replace('/[^0-9]/', '', $msg['whatsapp']) : '';
                            ?>
                            <tr>
                                <td><?php echo htmlspecialchars($msg['id']); ?></td>
                                <td><strong><?php echo htmlspecialchars($msg['nom']); ?></strong></td>
                                <td><?php echo htmlspecialchars($msg['email']); ?></td>
                                <td>
                                    <?php if (!empty($msg['whatsapp'])): ?>
                                        <span class="whatsapp-num"><?php echo htmlspecialchars($msg['whatsapp']); ?></span><br>
                                        <a href="https://wa.me/<?php echo $wa_number; ?>" target="_blank" class="btn-wa">
                                            💬 Contacter
                                        </a>
                                    <?php else: ?>
                                        <span style="color: #94a3b8; font-style: italic;">Non renseigné</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo nl2br(htmlspecialchars($msg['message'])); ?></td>
                                <td class="date"><?php echo htmlspecialchars(isset($msg['date_envoi']) ? $msg['date_envoi'] : ''); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <a href="index.php" class="back-btn">← Voir le site</a>
    </div>

</body>
</html>