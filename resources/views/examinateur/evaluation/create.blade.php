
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Évaluer un collaborateur</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            color: #111;
        }

        .container {
            max-width: 600px;
            margin: 50px auto;
            padding: 30px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        h1 {
            color: #c00000;
            text-align: center;
        }

        .info {
            background: #111;
            color: white;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }

        input, textarea {
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 6px;
            box-sizing: border-box;
        }

        button {
            width: 100%;
            padding: 13px;
            background: #c00000;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        button:hover {
            background: #900000;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Évaluation du collaborateur</h1>

    <div class="info">
        <p><strong>Nom :</strong> {{ $collaborateur->user->name }}</p>
        <p><strong>Email :</strong> {{ $collaborateur->user->email }}</p>
        <p><strong>Poste :</strong> {{ $collaborateur->poste }}</p>
    </div>

    <form>
        <label for="note">Note sur 20</label>
        <input type="number" id="note" name="note"
               min="0" max="20" required>

        <button type="submit">Enregistrer l'évaluation</button>
    </form>

</div>

</body>
</html>
