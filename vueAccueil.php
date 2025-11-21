<?php
// On démarre la temporisation de sortie
ob_start();
?>

<?php foreach ($billets as $billet): ?>
    <article>
        <header>
            <h1 class="titreBillet"><?= $billet['titre'] ?></h1>
            <time><?= $billet['date'] ?></time>
        </header>
        <p><?= $billet['contenu'] ?></p>
    </article>
    <hr />
<?php endforeach; ?>

<?php
// On récupère tout le contenu généré dans la variable $contenu
$contenu = ob_get_clean();

// Titre de la page
$titre = 'Mon Blog';

// On appelle le gabarit
require 'gabarit.php';
