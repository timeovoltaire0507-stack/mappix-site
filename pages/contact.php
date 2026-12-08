<?php
$sent = false;
$error = '';
$name = '';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['nom'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name === '' || $message === '') {
        $error = 'Merci de remplir tous les champs.';
    } elseif (mb_strlen($name) > 80 || mb_strlen($message) > 3000) {
        $error = 'Le nom ou le message est trop long.';
    } else {
        $sent = true;
    }
}
?>
<section class="panel">
    <p class="eyebrow">Restons en contact</p>
    <h1>Contact</h1>
    <p class="lead">Une question ou une remarque ? Vous pouvez utiliser le formulaire ci-dessous.</p>
    <?php if ($sent): ?>
        <p class="notice">Merci <?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>, votre message a bien été pris en compte dans cette démonstration.</p>
    <?php else: ?>
        <?php if ($error !== ''): ?><p class="notice"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p><?php endif; ?>
        <form method="post" action="index.php?page=contact">
            <label for="nom">Nom</label>
            <input id="nom" name="nom" maxlength="80" required value="<?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>">
            <label for="message">Message</label>
            <textarea id="message" name="message" maxlength="3000" required><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></textarea>
            <button type="submit">Envoyer</button>
        </form>
        <p class="muted">Ce formulaire de démonstration n'envoie pas encore d'e-mail et ne stocke pas les messages.</p>
    <?php endif; ?>
</section>
