<?= link_tag('assets/series_style.css') ?>
    <title>Détails de la série</title>
</head>
<body>

<div class="container" style="padding: 20px; max-width: 900px; margin: auto;">

     
    <div class="series-details" style="display: flex; gap: 20px; margin-bottom: 40px;">
        <div class="series-poster" style="flex-shrink: 0;">
            <?php if (!empty($serie->jpeg)): ?>
                <img src="data:image/jpeg;base64,<?= base64_encode($serie->jpeg) ?>" alt="Poster de la série" style="max-width: 250px; border-radius: 8px;">
            <?php endif; ?>
        </div>

        <div class="series-info">
            <h1><?= htmlspecialchars($serie->name) ?></h1>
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
            <p><?= nl2br(htmlspecialchars($serie->overview)) ?></p>
        </div>
    </div>


    <div class="seasons-section">
        <h3>Les saisons</h3>
        <div class="season-list" style="display: flex; flex-wrap: wrap; gap: 20px;">
            <?php foreach ($saisons as $saison): ?>
                <article class="season-item" style="text-align: center; width: 200px;">
                    <?php if (!empty($saison->jpeg)): ?>
                        <img src="data:image/jpeg;base64,<?= base64_encode($saison->jpeg) ?>" alt="Poster de la saison" style="width: 100%; border-radius: 8px;">
                    <?php endif; ?>
                    <h4>
                        <a href="<?= htmlspecialchars("Saison?id=" . $saison->id) ?>">
                            <?= htmlspecialchars($saison->name) ?>
                        </a>
                    </h4>
                </article>
            <?php endforeach; ?>
        </div>
    </div>

    <?php if ($session->userdata('name')): ?>
        <?php if (!$in_table_serie): ?>
            <form method="POST" style="margin-top: 40px; max-width: 600px;">
                <h3>Noter la série</h3>
                <div class="rating">
                    <?php for ($i = 5; $i >= 1; $i--): ?>
                        <input type="radio" id="star<?= $i ?>" name="note" value="<?= $i ?>" required>
                        <label for="star<?= $i ?>" aria-label="<?= $i ?> étoiles">☆</label>
                    <?php endfor; ?>
                </div>
                <div class="comments-section" style="margin-top: 30px;">
                    <h3>Laisser un commentaire</h3>
                    <textarea class="comment-box" id="comment-box" placeholder="Écrivez votre commentaire ici..." rows="5" style="width: 100%;" name="commentaire"><?= isset($comment) ? htmlspecialchars($comment) : '' ?></textarea>
                    <button type="submit" style="margin-top: 20px;">Envoyer</button>
                </div>
            </form>
        <?php else: ?>
            <p style="margin-top: 30px;">Vous avez déjà noté et commenté cette série.</p>
        <?php endif; ?>
    <?php else: ?>
        <p style="margin-top: 30px; color: #555;">Vous devez être connecté pour noter ou commenter cette série.</p>
    <?php endif; ?>

    <div class="comment-list" id="comment-list" style="margin-top: 20px; max-width: 900px;">
        <h3>Commentaires (<?= count($comments) ?>)</h3>
        <?php if (empty($comments)): ?>
            <p>Aucun commentaire pour le moment.</p>
        <?php else: ?>
            <?php foreach (array_reverse($comments) as $c): ?>
                <div class="comment-item">
                    <div>Note : <?= str_repeat('⭐', (int)$c->note) ?></div>
                    <p><?= nl2br(htmlspecialchars($c->commentaire)) ?></p>
                    <div>Par : <?= htmlspecialchars($c->name) ?></div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

</div>
</body>
</html>
