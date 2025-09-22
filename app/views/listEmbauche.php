<!DOCTYPE html>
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
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(59, 130, 246, 0.2);
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 20px 40px rgba(59, 130, 246, 0.1);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(59, 130, 246, 0.1);
            border: 1px solid rgba(59, 130, 246, 0.1);
            margin-bottom: 30px;
        }

        th {
            background: linear-gradient(135deg, #3b82f6, #1e40af);
            color: white;
            padding: 15px 12px;
            text-align: left;
            font-weight: 600;
            font-size: 1rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 2px solid rgba(59, 130, 246, 0.2);
        }

        th:last-child {
            text-align: center;
            width: 120px;
        }

        td {
            padding: 15px 12px;
            border-bottom: 1px solid rgba(59, 130, 246, 0.1);
            transition: background-color 0.3s ease;
            color: #1e293b;
        }

        tr:nth-child(even) {
            background: rgba(59, 130, 246, 0.03);
        }

        tr:hover {
            background: rgba(59, 130, 246, 0.08);
        }

        td:last-child {
            text-align: center;
            padding: 10px 8px;
        }

        form {
            margin: 0;
        }

        input[type="submit"] {
            background: #059669;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 6px;
            font-size: 0.85rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s ease;
            text-transform: capitalize;
        }

        input[type="submit"]:hover {
            background: #047857;
            transform: translateY(-1px);
        }

        input[type="submit"]:active {
            transform: translateY(0);
        }

        p {
            text-align: center;
            padding: 40px;
            font-size: 1.2rem;
            color: #64748b;
            background: white;
            border-radius: 15px;
            border: 1px solid rgba(59, 130, 246, 0.1);
            margin-bottom: 30px;
        }

        a {
            display: block;
            text-decoration: none;
            color: #1e40af;
            background: white;
            padding: 12px 25px;
            border-radius: 25px;
            border: 2px solid #3b82f6;
            transition: all 0.3s ease;
            font-weight: 500;
            text-align: center;
            margin: 0 auto;
            width: fit-content;
        }

        a::before {
            content: "← ";
            margin-right: 5px;
        }

        a:hover {
            transform: translateY(-2px);
            background: #3b82f6;
            color: white;
            border-color: #1e40af;
            box-shadow: 0 5px 15px rgba(59, 130, 246, 0.3);
        }

        @media (max-width: 768px) {
            body {
                padding: 15px;
            }
            
            .container {
                padding: 20px 15px;
            }
            
            th, td {
                padding: 10px 8px;
                font-size: 0.9rem;
            }
            
            input[type="submit"] {
                padding: 6px 12px;
                font-size: 0.8rem;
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
        <?php if (!empty($list)) : ?>
            <table>
                <tr>
                    <th>ID Candidat</th>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Total Score</th>
                    <th>Poste</th>
                    <th>Action</th>
                </tr>
                <?php foreach ($list as $r) : ?>
                <tr>
                    <td><?= $r['idCandidat'] ?></td>
                    <td><?= $r['nom'] ?></td>
                    <td><?= $r['prenom'] ?></td>
                    <td><?= $r['totalScore'] ?></td>
                    <td><?= $r['nomPoste'] ?? 'Non défini' ?></td>
                    <td>
                        <form action="embaucher" method="get">
                            <input type="hidden" name="idPoste" value="<?= $r['idPoste'] ?>">
                            <input type="hidden" name="idCandidat" value="<?= $r['idCandidat'] ?>">
                            <input type="submit" value="embaucher">
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </table>
        <?php elseif ($_SERVER["REQUEST_METHOD"] == "POST") : ?>
            <p>Aucun résultat trouvé.</p>
        <?php endif; ?>
        <a href="home">Home</a>
    </div>
</body>
</html>