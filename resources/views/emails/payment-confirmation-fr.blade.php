<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmation de paiement</title>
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
            background-color: #1B9C85;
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
        .payment-details {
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
        .success-badge {
            background-color: #1B9C85;
            color: white;
            padding: 8px 16px;
            border-radius: 20px;
            display: inline-block;
            margin: 10px 0;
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
            <h1>💳 Paiement Réussi</h1>
        </div>
        <div class="content">
            <h2>Bonjour {{ $payment->user->name }},</h2>
            <p>Votre paiement a été traité avec succès !</p>
            <center>
                <span class="success-badge">✓ PAIEMENT CONFIRMÉ</span>
            </center>
            
            <div class="payment-details">
                <div class="detail-row">
                    <span class="label">ID Transaction :</span>
                    <span class="value">{{ $payment->transaction_id }}</span>
                </div>
                <div class="detail-row">
                    <span class="label">Référence réservation :</span>
                    <span>{{ $payment->booking->booking_reference }}</span>
                </div>
                <div class="detail-row">
                    <span class="label">Montant payé :</span>
                    <span class="value">{{ number_format($payment->amount, 0, ',', ' ') }} {{ $payment->currency }}</span>
                </div>
                <div class="detail-row">
                    <span class="label">Date de paiement :</span>
                    <span>{{ $payment->paid_at->format('d/m/Y H:i') }}</span>
                </div>
                <div class="detail-row">
                    <span class="label">Méthode de paiement :</span>
                    <span>{{ strtoupper($payment->payment_method) }}</span>
                </div>
            </div>

            <p>Votre reçu est joint à cet email. Vous pouvez également le télécharger depuis votre espace client.</p>
            <p>Merci pour votre confiance !</p>
        </div>
        <div class="footer">
            <p>© 2024 Bossiz Travel. Tous droits réservés.</p>
            <p>Besoin d'aide ? Contactez-nous à <a href="mailto:support@bossiz.com">support@bossiz.com</a></p>
        </div>
    </div>
</body>
</html>
