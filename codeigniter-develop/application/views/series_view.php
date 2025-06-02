<div class="container">

    <!-- Détails de la série -->
    <div class="series-details">
        <!-- Affichage du poster de la série -->
        <div class="series-poster">
            <img src="data:image/jpeg;base64,<?= base64_encode($serie->jpeg) ?>" alt="Poster de la série">
        </div>

        <!-- Informations sur la série -->
        <div class="series-info">
            <h1><?= htmlspecialchars($serie->name) ?></h1>
            <p><?= htmlspecialchars($serie->overview) ?></p>
        </div>
    </div>

    <!-- Section des saisons -->
    <div class="seasons-section">
        <h3>Les saisons</h3>
        <div class="season-list" style="display: flex; flex-wrap: wrap; gap: 20px;">
            <?php foreach ($saisons as $saison): ?>
                <article class="season-item" style="text-align: center; width: 200px;">
                    <img src="data:image/jpeg;base64,<?= base64_encode($saison->jpeg) ?>" alt="Poster de la saison" style="width: 100%; border-radius: 8px;">
                    <h4>
                        <a href="<?= site_url('Saison?id=' . $saison->id) ?>">
                            <?= htmlspecialchars($saison->name) ?>
                        </a>
                    </h4>
                </article>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Section de notation -->
    <div class="rating" style="margin-top: 30px;">
        <h3>Noter la série</h3>
        <?php for ($i = 1; $i <= 5; $i++): ?>
            <input type="radio" id="star<?= $i ?>" name="rating" value="<?= $i ?>">
            <label for="star<?= $i ?>">☆</label>
        <?php endfor; ?>
    </div>

    <!-- Section des commentaires -->
    <div class="comments-section" style="margin-top: 30px;">
        <h3>Laisser un commentaire</h3>
        <textarea class="comment-box" id="comment-box" placeholder="Écrivez votre commentaire ici..." rows="5" style="width: 100%;"></textarea>
        <button class="submit-comment-btn" id="submit-comment" style="margin-top: 10px;">Envoyer</button>

        <div class="comment-list" id="comment-list" style="margin-top: 20px;">
            <!-- Les commentaires seront affichés ici après soumission -->
        </div>
    </div>

</div>
