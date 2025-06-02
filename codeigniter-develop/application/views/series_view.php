<h2><?php echo htmlspecialchars($show->name); ?></h2>

<p><strong>Résumé :</strong><br><?php echo nl2br(htmlspecialchars($show->overview)); ?></p>

<?php if (isset($poster) && $poster): ?>
    <img src="data:image/jpeg;base64,<?php echo base64_encode($poster->jpeg); ?>" alt="Poster" style="max-width: 300px;">
<?php endif; ?>

<?php if (!empty($genres)): ?>
    <p><strong>Genres :</strong>
        <?php foreach ($genres as $genre): ?>
            <?php echo htmlspecialchars($genre->name); ?> <!-- 'name' est la colonne dans la table 'genre' -->
        <?php endforeach; ?>
    </p>
<?php endif; ?>

<h3>Saisons</h3>
<?php if (!empty($seasons)): ?>
    <ul>
        <?php foreach ($seasons as $season): ?>
            <li>
                <?php echo htmlspecialchars($season->name); ?> 
               
            </li>
        <?php endforeach; ?>
    </ul>
<?php else: ?>
    <p>Aucune saison disponible.</p>
<?php endif; ?>
<h3>Note moyenne des utilisateurs :</h3>

<?php
$moyenne = 0;
$nb_notes = 0;

foreach ($commentaires as $com) {
    $moyenne += $com->note;
    $nb_notes++;
}

if ($nb_notes > 0) {
    $note_sur_5 = round($moyenne / $nb_notes); 
    echo "<p>";
    for ($i = 1; $i <= 5; $i++) {
        echo $i <= $note_sur_5 ? "⭐" : "☆";
    }
    echo " ({$note_sur_5} / 5)";
    echo "</p>";
} else {
    echo "<p>Pas encore de note.</p>";
}
?>

<h3>Donner une note à la série :</h3>
<form method="post" action="<?php echo site_url('Series/rate'); ?>">
    <input type="hidden" name="tvShowId" value="<?php echo $show->id; ?>">
    <label for="note">Votre note :</label>
    <select name="note" id="note" required>
        <option value="1">⭐</option>
        <option value="2">⭐⭐</option>
        <option value="3">⭐⭐⭐</option>
        <option value="4">⭐⭐⭐⭐</option>
        <option value="5">⭐⭐⭐⭐⭐</option>
    </select>
    <input type="submit" value="Donner une note sur la série">
</form>


<h3>Commentaires</h3>
<?php if (!empty($commentaires)): ?>
    <ul>
        <?php foreach ($commentaires as $com): ?>
            <li>
                <strong>Note :</strong> <?php echo $com->note; ?>/20<br>
                <strong>Commentaire :</strong> <?php echo htmlspecialchars($com->commentaire); ?>
            </li>
        <?php endforeach; ?>
    </ul>
<?php else: ?>
    <p>Aucun commentaire pour cette série.</p>
<?php endif; ?>
