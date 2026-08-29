<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio - Arody Biansika</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { background-color: #0f172a; display: flex; justify-content: center; align-items: center; min-height: 100vh; }
        
        .window { background: #ffffff; width: 320px; border-radius: 12px; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.3); overflow: hidden; }
        .window-header { background: #f1f5f9; padding: 10px 14px; display: flex; align-items: center; position: relative; }
        .dots { display: flex; gap: 6px; }
        .dot { width: 10px; height: 10px; border-radius: 50%; }
        .dot-red { background-color: #ff5f56; }
        .dot-yellow { background-color: #ffbd2e; }
        .dot-green { background-color: #27c93f; }
        .window-title { position: absolute; width: 100%; text-align: center; left: 0; font-size: 0.75rem; color: #64748b; font-weight: 600; pointer-events: none; }
        
        .profile-card { padding: 30px 20px; text-align: center; }
        
        .profile-photo {
            width: 85px;
            height: 85px;
            border-radius: 50%;
            object-fit: cover;
            object-position: center 20%; /* Ajusté pour bien centrer ton visage */
            border: 3px solid #e0e7ff;
            margin: 0 auto 15px auto;
            display: block;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);
        }

        .profile-card h1 { color: #4f46e5; font-size: 1.4rem; margin-bottom: 4px; }
        .subtitle { color: #334155; font-weight: 600; font-size: 0.9rem; margin-bottom: 8px; }
        .description { color: #64748b; font-size: 0.85rem; margin-bottom: 20px; }
        
        .btn-primary { 
            background-color: #6366f1; 
            color: white; 
            text-decoration: none; 
            padding: 10px 20px; 
            border-radius: 8px; 
            font-weight: 600; 
            display: block; 
            text-align: center;
            transition: background 0.2s; 
        }
        .btn-primary:hover { background-color: #4f46e5; }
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
            <div class="window-title">Arody Biansika</div>
        </div>

        <div class="profile-card">
            <img src="photo.JPEG" alt="Arody Biansika" class="profile-photo">
            
            <h1>Arody Biansika</h1>
            <p class="subtitle">Développeur & Ir Réseau</p>
            <p class="description">Passionné de code depuis 3 ans.</p>
            <a href="contact.php" class="btn-primary">Me contacter</a>
        </div>
    </div>

</body>
</html>