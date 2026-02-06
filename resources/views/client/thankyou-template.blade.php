<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Merci pour votre commande !</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            color: #333;
            line-height: 1.6;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 100%;
            max-width: 600px;
            margin: 20px auto;
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .header {
            background-color: #94c7eb;
            color: #fff;
            padding: 10px 0;
            text-align: center;
            border-radius: 8px 8px 0 0;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
        }
        .content {
            margin: 20px 0;
        }
        .content p {
            margin-bottom: 10px;
        }
        .footer {
            text-align: center;
            margin-top: 20px;
            font-size: 14px;
            color: #777;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <h1>Merci pour votre commande !</h1>
    </div>

    <div class="content">
        <p>Bonjour Mr/Mme,</p>
        <p>Nous avons le plaisir de vous informer que votre commande n°{{ $order->reference }} a été validée avec succès !</p>
        <p>Votre commande est en cours de préparation et sera expédiée sous peu.</p>
        <p>Merci pour votre confiance et à très bientôt !</p>
    </div>

    <div class="footer">
        <p>Si vous avez des questions, n'hésitez pas à nous contacter à <a href="mailto:support@votresite.com">support@votresite.com</a>.</p>
    </div>
</div>

</body>
</html>
