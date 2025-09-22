<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>FinJob - Connexion</title>
    <link rel="stylesheet" href="assets/css/styleLogin.css">
</head>
<body>
    <div class="container">
        <!-- Section gauche avec titre et slogan -->
        <div class="left-section">
            <h1 class="brand-title">FinJob</h1>
            <p class="slogan">Trouvez l'emploi de vos rêves et construisez votre avenir professionnel</p>
        </div>
        
        <!-- Section droite avec formulaire de connexion -->
        <div class="right-section">
            <div class="login-box">
                <h2>Connexion</h2>
                <form action="login" method="POST">
                    <label for="username">Nom d'utilisateur</label>
                    <input type="text" name="username" id="username" required>

                    <label for="motDePasse">Mot de passe</label>
                    <input type="password" name="motDePasse" id="motDePasse" required>

                    <input type="submit" value="Se connecter">
                </form>
            </div>
        </div>
    </div>
</body>
</html>