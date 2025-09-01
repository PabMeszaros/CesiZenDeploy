<?php
session_start();

// Génération du token CSRF
if(empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrf_token = $_SESSION['csrf_token'];

// Traitement du formulaire
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        die("CSRF token invalide !");
    }

    $name = htmlspecialchars($_POST['name']);
    $message = htmlspecialchars($_POST['message']);

    $file = 'data.json';

    // Lire le JSON existant
    if(file_exists($file)) {
        $jsonData = file_get_contents($file);
        $dataArray = json_decode($jsonData, true);
        if(!is_array($dataArray)) {
            $dataArray = [];
        }
    } else {
        $dataArray = [];
    }

    // Ajouter le nouveau message
    $dataArray[] = ['name' => $name, 'message' => $message, 'date' => date('Y-m-d H:i:s')];

    // Réécrire le JSON
    file_put_contents($file, json_encode($dataArray, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX);

    echo "<p>Message reçu ! Merci $name.</p>";
}
?>

<form method="POST" action="">
    <input type="text" name="name" placeholder="Votre nom" required>
    <textarea name="message" placeholder="Votre message" required></textarea>
    <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
    <button type="submit">Envoyer</button>
</form>
