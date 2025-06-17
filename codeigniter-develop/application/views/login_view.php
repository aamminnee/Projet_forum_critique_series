<h6>Connexion</h6>
<form action="<?= site_url('login/verifier') ?>" method="post">
    <label for="pseudo">Pseudo :</label>
    <input type="text" name="pseudo" required><br><br>

    <label for="mdp">Mot de passe :</label>
    <input type="password" name="mdp" required><br><br>

    <input type="submit" name="submitt" value="Se connecter">
    <?php 
    if (isset($data['error'])) {
        echo "<p>mot de passe incorrecte </p>";
    }
    ?>
    <p>Pas encore inscrit ?
    <a href="<?= site_url('register') ?>">Créer un compte</a></p>
</form>
