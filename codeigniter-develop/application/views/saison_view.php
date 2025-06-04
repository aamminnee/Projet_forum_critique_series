<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Détails de la saison</title>
</head>
<body>

<div class="container" style="padding: 20px; max-width: 900px; margin: auto;">

    <!-- Détails de la saison -->
    <div class="saison-details" style="margin-bottom: 40px;">
        <h1><?= isset($saison->name) ? htmlspecialchars($saison->name) : "Saison inconnue" ?></h1>
        <p><strong>Série :</strong> <?= isset($saison->tvshow_name) ? htmlspecialchars($saison->tvshow_name) : "Inconnue" ?></p>
        <?php if (!empty($saison->jpeg)): ?>
            <img src="data:image/jpeg;base64,<?= base64_encode($saison->jpeg) ?>" alt="Poster de la saison" style="max-width: 250px; border-radius: 8px;">
        <?php endif; ?>
        <?php if (isset($average_note) && isset($average_note->average_note)) : ?>
            <p><strong>Note moyenne :</strong> <?= round($average_note->average_note, 2) ?>/5</p>
        <?php else : ?>
            <p>Pas encore de note moyenne.</p>
        <?php endif; ?>
        <?php if (!empty($genre)): ?>
        <p><strong>Genres :</strong>
        <?php foreach ($genre as $g): ?>
            <?= htmlspecialchars($g->name) ?>
        <?php endforeach; ?>
        </p>
        <?php endif; ?>

    </div>

    <!-- Épisodes -->
    <div class="episodes-section">
        <h3>Liste des épisodes</h3>
        <ul>
            <?php if (!empty($episodes)): ?>
                <?php foreach ($episodes as $index => $ep): ?>
                    <li>
                        <strong>Épisode n°<?= $index + 1 ?> :</strong> <?= htmlspecialchars($ep->name) ?><br>
                        <?php if (!empty($ep->overview)): ?>
                            <em><?= nl2br(htmlspecialchars($ep->overview)) ?></em>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            <?php else: ?>
                <li>Aucun épisode disponible.</li>
            <?php endif; ?>
        </ul>
    </div>

    <!-- Formulaire de commentaire -->
    <?php if ($session->userdata('name')): ?>
        <?php if (!$in_table_saison): ?>
            <form method="POST" style="margin-top: 40px; max-width: 600px;">
                <h3>Noter la saison</h3>
                <div class="rating">
                    <?php for ($i = 5; $i >= 1; $i--): ?>
                        <input type="radio" id="star<?= $i ?>" name="note" value="<?= $i ?>" required>
                        <label for="star<?= $i ?>"><?= $i ?> ★</label>
                    <?php endfor; ?>
                </div>

                <div style="margin-top: 30px;">
                    <h3>Laisser un commentaire</h3>
                    <textarea name="commentaire" rows="5" style="width: 100%;"><?= isset($comment) ? htmlspecialchars($comment) : '' ?></textarea>
                    <button type="submit" style="margin-top: 10px;">Envoyer</button>
                </div>
            </form>
        <?php else: ?>
            <p style="margin-top: 30px;">Vous avez déjà commenté cette saison.</p>
        <?php endif; ?>
    <?php else: ?>
        <p>Vous devez être connecté pour commenter cette saison.</p>
    <?php endif; ?>

    <!-- Commentaires -->
    <div class="commentaires" style="margin-top: 40px;">
        <h3>Commentaires (<?= is_array($comments) ? count($comments) : 0 ?>)</h3>
        <?php if (!empty($comments)): ?>
            <?php foreach ($comments as $c): ?>
                <div style="margin-bottom: 10px;">
                    <div><strong><?= htmlspecialchars($c->name) ?></strong> a noté <?= $c->note ?>/5</div>
                    <p><?= nl2br(htmlspecialchars($c->commentaire)) ?></p>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>Aucun commentaire pour l'instant.</p>
        <?php endif; ?>
    </div>

</div>

</body>
</html>
