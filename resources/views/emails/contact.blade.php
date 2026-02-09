<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Nouveau message de contact</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #1a1a1a; color: white; padding: 20px; text-align: center; }
        .content { padding: 20px; background: #f9f9f9; }
        .field { margin-bottom: 15px; }
        .label { font-weight: bold; color: #555; }
        .value { margin-top: 5px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>ELEGANCE</h1>
            <p>Nouveau message de contact</p>
        </div>
        
        <div class="content">
            <div class="field">
                <div class="label">Nom complet :</div>
                <div class="value">{{ $data['nom'] }} {{ $data['prenom'] }}</div>
            </div>
            
            <div class="field">
                <div class="label">Email :</div>
                <div class="value">{{ $data['email'] }}</div>
            </div>
            
            @if($data['telephone'])
            <div class="field">
                <div class="label">Téléphone :</div>
                <div class="value">{{ $data['telephone'] }}</div>
            </div>
            @endif
            
            <div class="field">
                <div class="label">Sujet :</div>
                <div class="value">{{ ucfirst($data['sujet']) }}</div>
            </div>
            
            <div class="field">
                <div class="label">Message :</div>
                <div class="value">{{ $data['message'] }}</div>
            </div>
        </div>
    </div>
</body>
</html>