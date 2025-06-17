<form method="post" action="<?= site_url('register/creer_utilisateur') ?>">
    <label for="pseudo">Pseudo :</label>
    <input type="text" name="pseudo" required>

    <label for="mdp">Mot de passe :</label>
    <input type="password" name="mdp" required>

    <label for="mdp2">Confirmer le mot de passe :</label>
    <input type="password" name="mdp2" required>

    <input type="submit" value="Créer un compte">
</form>
