<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nouveau message de contact - Shukrani</title>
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
        .footer a {
            color: #007BFF;
            text-decoration: none;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <h1>Nouveau message de contact</h1>
    </div>

    <div class="content">
        <p><strong>Nom complet :</strong> {{ $mail_data['fullname'] }}</p>
        <p><strong>Email :</strong> {{ $mail_data['email'] }}</p>
        <p><strong>Sujet :</strong> {{ $mail_data['subject'] ?? 'Préoccupation' }}</p>
        <p><strong>Message :</strong></p>
        <p>{{ $mail_data['message'] }}</p>
    </div>

    <div class="footer">
        <p>Cet email vous a été envoyé via le formulaire de contact du site <a href="{{ url('/') }}">Shukrani, Financez la vie</a>.</p>
    </div>
</div>

</body>
</html>
