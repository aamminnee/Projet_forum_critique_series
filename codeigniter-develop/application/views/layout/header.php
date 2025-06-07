<!doctype html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <title>SERIES</title>
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/@picocss/pico@2/css/pico.min.css"
    />
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
        integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg=="
        crossorigin="anonymous"
        referrerpolicy="no-referrer"
    />
    <?= link_tag('assets/style.css') ?>
</head>
<body>
    <main class="container">
        <nav>
            <ul>
                <li><strong>Séries</strong></li>
                <li><a href="<?= site_url('tvshow') ?>"><i class="fas fa-home"></i></a></li>

                <?php
                if (!isset($session)) {
                    $CI =& get_instance();
                    $session = $CI->session;
                }
                ?>
                
                <?php if ($session && $session->userdata('name')): ?>
                    <li>Bienvenue, <?= htmlspecialchars($session->userdata('name')) ?> !</li>
                    <li><a href="<?= site_url('login/deconnecter') ?>"><i class="fas fa-sign-out-alt"></i> Déconnexion</a></li>
                <?php else: ?>
                    <li><a href="<?= site_url('login') ?>"><i class="fas fa-user"></i> Se connecter</a></li>
                <?php endif; ?>
            </ul>

            <ul>
                <li>
                    <form method="GET" action="<?= site_url('tvshow/tri_selection') ?>">
                        <select name="type" aria-label="Type">
                            <option selected disabled value="">Genre</option>
                            <option value="Action & Adventure">Action</option>
                            <option value="Comédie">Comédie</option>
                            <option value="Drame">Drame</option>
                            <option value="Crime">Crime</option>
                            <option value="Science-Fiction & Fantastique">Science-Fiction & Fantastique</option>
                            <option value="Mystère">Mystère</option>
                            <option value="Western">Western</option>
                            <option value="Familial">Familial</option>
                            <option value="Animation">Animation</option>
                            <option value="Romance">Romance</option>
                            <option value="War & Politics">War & Politics</option>
                        </select>
                        <select name="note" aria-label="Note">
                            <option selected disabled value="">Note minimale</option>
                            <option value="1">1 ★ et plus</option>
                            <option value="2">2 ★ et plus</option>
                            <option value="3">3 ★ et plus</option>
                            <option value="4">4 ★ et plus</option>
                            <option value="5">5 ★</option>
                        </select>
                        <input name="search" type="search" placeholder="Rechercher une série..." />
                        <input type="submit" value="Rechercher" />
                    </form>
                </li>
            </ul>
        </nav>
