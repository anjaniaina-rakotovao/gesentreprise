<!-- <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="insertScore">
        <label for="scoreEntretien">Note de l'entretien</label>
        <input type="hidden" name="idCandidat" value="<?= $candidat ?>"><?= $candidat ?>
        <input type="number" name="scoreEntretien" id="scoreEntretien">
        <input type="submit" value="valider">
    </form>
</body>
</html><!DOCTYPE html> -->
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 25%, #3b82f6 75%, #1e40af 100%);
            min-height: 100vh;
            padding: 20px;
            color: #1e293b;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .container {
            max-width: 500px;
            width: 100%;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(59, 130, 246, 0.2);
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 20px 40px rgba(59, 130, 246, 0.1);
            text-align: center;
        }

        h2 {
            margin-bottom: 30px;
            font-size: 2rem;
            font-weight: 300;
            color: #1e40af;
            text-shadow: 0 2px 10px rgba(30, 64, 175, 0.2);
        }

        .candidate-info {
            background: rgba(59, 130, 246, 0.05);
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 25px;
            border: 1px solid rgba(59, 130, 246, 0.1);
        }

        .candidate-id {
            font-size: 1.1rem;
            color: #3b82f6;
            font-weight: 600;
        }

        form {
            text-align: left;
        }

        label {
            display: block;
            margin-bottom: 10px;
            font-weight: 600;
            color: #1e40af;
            font-size: 1rem;
        }

        input[type="number"] {
            width: 100%;
            padding: 15px;
            border: 2px solid rgba(59, 130, 246, 0.2);
            border-radius: 10px;
            font-size: 1.1rem;
            background: white;
            color: #1e293b;
            transition: all 0.3s ease;
            outline: none;
            margin-bottom: 25px;
            text-align: center;
        }

        input[type="number"]:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
            transform: translateY(-2px);
        }

        input[type="submit"] {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #3b82f6, #1e40af);
            color: white;
            border: none;
            border-radius: 25px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        input[type="submit"]:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(59, 130, 246, 0.3);
        }

        input[type="submit"]:active {
            transform: translateY(-1px);
        }

        .score-info {
            background: rgba(34, 197, 94, 0.1);
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            border: 1px solid rgba(34, 197, 94, 0.2);
            text-align: center;
        }

        .score-info::before {
            content: "ℹ️";
            margin-right: 8px;
        }

        .score-info p {
            color: #059669;
            font-size: 0.9rem;
            margin: 0;
        }

        @media (max-width: 768px) {
            .container {
                padding: 30px 20px;
                margin: 10px;
            }
            
            h2 {
                font-size: 1.6rem;
            }
            
            input[type="number"],
            input[type="submit"] {
                padding: 12px;
                font-size: 1rem;
            }
        }

        /* Animation d'entrée */
        .container {
            animation: slideInUp 0.6s ease-out;
        }

        @keyframes slideInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Note de l'entretien</h2>

        <div class="score-info">
            <p>Veuillez saisir une note</p>
        </div>

        <form action="insertScore">
            <label for="scoreEntretien">Note de l'entretien</label>
            <input type="hidden" name="idCandidat" value="<?= $candidat ?>">
            <input type="number" name="scoreEntretien" id="scoreEntretien"  step="1" required>
            <input type="submit" value="valider">
        </form>
    </div>
</body>
</html>