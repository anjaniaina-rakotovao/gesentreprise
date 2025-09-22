<nav class="findjob-navbar" id="findjob-navbar">
    <div class="findjob-navbar-brand">
        <h1>findJob</h1>
    </div>

    <ul class="findjob-nav-menu">
        <li class="findjob-nav-item">
            <form method="POST" action="homeUser" style="margin: 0; padding: 0;">
                <input type="hidden" name="idUser" value="<?= $idUser ?>">
                <button type="submit" class="findjob-nav-link nav-button">
                    <span class="findjob-nav-icon">📋</span>
                    Liste Annonce
                </button>
            </form>
        </li>
        <li class="findjob-nav-item">
            <form method="POST" action="listeTestUser" style="margin: 0; padding: 0;">
                <input type="hidden" name="idUser" value="<?= $idUser ?>">
                <button type="submit" class="findjob-nav-link nav-button">
                    <span class="findjob-nav-icon">📝</span>
                    Test à passer
                </button>
            </form>
        </li>
    </ul>

    <div class="findjob-navbar-footer">
        <form method="get" action="logout" style="margin: 0; padding: 0;">
            <button type="submit" class="findjob-nav-link findjob-logout nav-button">
                <span class="findjob-nav-icon">🚪</span>
                Déconnexion
            </button>
        </form>
    </div>
</nav>