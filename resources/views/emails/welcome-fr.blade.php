<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bienvenue chez Bossiz Travel</title>
    <style>
        body {
            font-family: 'Inter', 'Open Sans', Arial, sans-serif;
            background-color: #f5f5f5;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .header {
            background-color: #10162F;
            padding: 40px 20px;
            text-align: center;
        }
        .header h1 {
            color: #FFFFFF;
            margin: 0;
            font-size: 28px;
            font-weight: bold;
        }
        .content {
            padding: 40px 30px;
            color: #333333;
        }
        .content h2 {
            color: #10162F;
            font-size: 24px;
            margin-bottom: 20px;
        }
        .content p {
            line-height: 1.6;
            margin-bottom: 15px;
        }
        .button {
            display: inline-block;
            background-color: #1B9C85;
            color: #FFFFFF;
            padding: 14px 32px;
            text-decoration: none;
            border-radius: 8px;
            margin: 20px 0;
            font-weight: bold;
            transition: all 0.3s ease;
        }
        .button:hover {
            background-color: #158f77;
        }
        .footer {
            background-color: #f9f9f9;
            padding: 30px;
            text-align: center;
            color: #666666;
            font-size: 14px;
        }
        .accent {
            color: #1B9C85;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🌍 Bossiz Travel</h1>
        </div>
        <div class="content">
            <h2>Bienvenue, {{ $user->name }} !</h2>
            <p>Nous sommes ravis de vous accueillir chez <span class="accent">Bossiz Travel</span>, votre partenaire de confiance pour tous vos voyages.</p>
            <p>Avec Bossiz Travel, vous pouvez :</p>
            <ul>
                <li>✈️ Réserver des vols vers le monde entier</li>
                <li>🏨 Trouver les meilleurs hôtels</li>
                <li>🚗 Louer des voitures facilement</li>
                <li>🚢 Découvrir des croisières exceptionnelles</li>
                <li>🗺️ Explorer des circuits touristiques</li>
            </ul>
            <p>Commencez dès maintenant à planifier votre prochaine aventure !</p>
            <center>
                <a href="{{ config('app.frontend_url') }}" class="button">Explorer nos offres</a>
            </center>
            <p>Vous gagnez des <span class="accent">points de fidélité</span> à chaque réservation. Actuellement, vous avez <strong>{{ $user->loyalty_points }} points</strong>.</p>
        </div>
        <div class="footer">
            <p>© 2024 Bossiz Travel. Tous droits réservés.</p>
            <p>Besoin d'aide ? Contactez-nous à <a href="mailto:support@bossiz.com">support@bossiz.com</a></p>
        </div>
    </div>
</body>
</html>
