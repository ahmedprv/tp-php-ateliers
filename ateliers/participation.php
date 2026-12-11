<?php
//! CONFIG
require_once __DIR__.'/../config.php';

require PROJECT_ROOT."/donnees.php";
require PROJECT_ROOT."/fonctions.php";

//! TRAITEMENTS
//? En GET l'id vient de l'URL, en POST il vient du champ caché
if($_SERVER['REQUEST_METHOD'] === "POST"){
    $id = $_POST["id"] ?? "";
} else {
    $id = $_GET["id"] ?? "";
}

$atelier = trouverAtelier($ateliers, $id);

$places = 0;
if($atelier !== null){
    $places = placesRestantes($atelier["capacite"], $atelier["inscrits"]);
}

$erreurs = [];
$message = "";

//? && : on traite seulement si c'est un POST ET que l'atelier existe ET qu'il reste des places
if($_SERVER['REQUEST_METHOD'] === "POST" && $atelier !== null && $places > 0){
    //? trim() retire les espaces autour du prénom
    $prenom = trim($_POST["prenom"] ?? "");
    $quantite = filter_var($_POST["quantite"] ?? "", FILTER_VALIDATE_INT);

    if($prenom === ""){
        $erreurs[] = "Le prénom est obligatoire";
    }

    //? || : une seule condition vraie suffit pour rejeter
    if($quantite === false || $quantite < 1 || $quantite > 3){
        $erreurs[] = "Le nombre de places doit être un entier entre 1 et 3";
    } elseif($quantite > $places){
        $erreurs[] = "Il ne reste que " . $places . " place(s)";
    }

    if(count($erreurs) === 0){
        $message = "Merci " . htmlspecialchars($prenom) . ", vous avez demandé " . $quantite . " place(s) pour " . $atelier["titre"];
    }
}

//! AFFICHAGE
require PROJECT_ROOT."/fragments/header.php";

if($atelier === null || $places === 0){
    echo "<p>Cet atelier n'existe pas ou il est complet.</p>";
} else {
?>
<h2><?php echo $atelier["titre"]; ?></h2>

<?php foreach($erreurs as $erreur){ ?>
<p><?php echo $erreur; ?></p>
<?php } ?>

<p><?php echo $message; ?></p>

<form action="" method="POST">
    <input type="hidden" name="id" value="<?php echo $atelier["id"]; ?>">

    <label for="prenom">Prénom</label>
    <input type="text" name="prenom" id="prenom">

    <label for="quantite">Nombre de places</label>
    <input type="number" name="quantite" id="quantite">

    <button type="submit">Envoyer</button>
</form>
<?php
}

include PROJECT_ROOT."/fragments/footer.php";
