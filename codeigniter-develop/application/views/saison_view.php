<div class="container">
    <div class="saison-details">
        <h1><?= htmlspecialchars($saison->name) ?> (<?= htmlspecialchars($saison->tvshow_name) ?>)</h1>

        <div style="display: flex; gap: 20px; margin-top: 20px;">
            <div>
                <img src="data:image/jpeg;base64,<?= base64_encode($saison->jpeg) ?>" alt="Affiche de la saison" style="width: 250px; border-radius: 8px;">
            </div>
            <div>
                <h3>Liste des épisodes</h3>
                <?php if (!empty($episodes)): ?>
                    <ul style="list-style: none; padding: 0;">
                        <?php foreach ($episodes as $episode): ?>
                            <li style="margin-bottom: 15px;">
                                <strong>Épisode <?= htmlspecialchars($episode->episodeNumber) ?> :</strong>
                                <?= htmlspecialchars($episode->name) ?><br>
                                <?= htmlspecialchars($episode->overview) ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <p>Aucun épisode disponible pour cette saison.</p>
                <?php endif; ?>
            </div>
        </div>

        <a href="<?= site_url('Series?id=' . $saison->tvshowid) ?>" style="display: inline-block; margin-top: 30px;">← Retour à la série</a>
    </div>
</div>
