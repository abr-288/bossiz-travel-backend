<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmation de réservation</title>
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
        .booking-details {
            background-color: #f9f9f9;
            padding: 20px;
            border-radius: 12px;
            margin: 20px 0;
        }
        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #e0e0e0;
        }
        .detail-row:last-child {
            border-bottom: none;
        }
        .label {
            font-weight: bold;
            color: #10162F;
        }
        .value {
            color: #1B9C85;
            font-weight: bold;
        }
        .footer {
            background-color: #f9f9f9;
            padding: 30px;
            text-align: center;
            color: #666666;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>✅ Réservation Confirmée</h1>
        </div>
        <div class="content">
            <h2>Bonjour {{ $booking->user->name }},</h2>
            <p>Votre réservation a été confirmée avec succès !</p>
            
            <div class="booking-details">
                <div class="detail-row">
                    <span class="label">Référence :</span>
                    <span class="value">{{ $booking->booking_reference }}</span>
                </div>
                <div class="detail-row">
                    <span class="label">Date de réservation :</span>
                    <span>{{ $booking->booking_date->format('d/m/Y') }}</span>
                </div>
                <div class="detail-row">
                    <span class="label">Date de voyage :</span>
                    <span>{{ $booking->travel_date->format('d/m/Y') }}</span>
                </div>
                <div class="detail-row">
                    <span class="label">Quantité :</span>
                    <span>{{ $booking->quantity }}</span>
                </div>
                <div class="detail-row">
                    <span class="label">Montant total :</span>
                    <span class="value">{{ number_format($booking->total_price, 0, ',', ' ') }} {{ $booking->currency }}</span>
                </div>
                <div class="detail-row">
                    <span class="label">Statut :</span>
                    <span class="value">{{ strtoupper($booking->status) }}</span>
                </div>
            </div>

            <p>Vous pouvez consulter les détails de votre réservation dans votre espace client.</p>
            <p>Merci d'avoir choisi Bossiz Travel pour votre voyage !</p>
        </div>
        <div class="footer">
            <p>© 2024 Bossiz Travel. Tous droits réservés.</p>
            <p>Besoin d'aide ? Contactez-nous à <a href="mailto:support@bossiz.com">support@bossiz.com</a></p>
        </div>
    </div>
</body>
</html>
