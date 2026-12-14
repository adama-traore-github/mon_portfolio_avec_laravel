<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>500 - Erreur interne</title>
    <style>
        body {
            margin: 0;
            font-family: system-ui, -apple-system, sans-serif;
            background-color: #0f172a;
            color: #f8fafc;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            text-align: center;
        }
        .card {
            max-width: 480px;
            background: rgba(30, 41, 59, 0.85);
            border: 1px solid #334155;
            border-radius: 20px;
            padding: 40px 28px;
        }
        .badge {
            display: inline-block;
            padding: 6px 14px;
            border-radius: 9999px;
            background: rgba(239, 68, 68, 0.15);
            border: 1px solid rgba(239, 68, 68, 0.35);
            color: #f87171;
            font-weight: 700;
            font-size: 12px;
            margin-bottom: 16px;
        }
        h1 { font-size: 28px; margin: 0 0 12px; }
        p { color: #94a3b8; font-size: 15px; line-height: 1.6; margin: 0 0 24px; }
        a {
            display: inline-block;
            padding: 12px 24px;
            border-radius: 12px;
            background: #22d3ee;
            color: #020617;
            font-weight: 700;
            font-size: 14px;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <main class="card">
        <span class="badge">500</span>
        <h1>Erreur serveur temporaire</h1>
        <p>Une erreur inattendue est survenue. Veuillez réessayer dans quelques instants.</p>
        <a href="/">Retour à l'accueil</a>
    </main>
</body>
</html>
