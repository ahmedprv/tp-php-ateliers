<?php
//! CONFIG
//? On est dans le sous-dossier ateliers/, donc on remonte d'un dossier avec /../
require_once __DIR__.'/../config.php';

require PROJECT_ROOT."/donnees.php";
require PROJECT_ROOT."/fonctions.php";

//! TRAITEMENTS
//? Je lis l'identifiant dans l'URL : detail.php?id=php
$id = $_GET["id"] ?? "";
$atelier = trouverAtelier($ateliers, $id);

//? Identifiant manquant ou inconnu : statut HTTP 404
//? http_response_code() doit être appelé AVANT tout affichage HTML (donc avant le header)
if($id === "" || $atelier === null){
    http_response_code(404);
}

//! AFFICHAGE
require PROJECT_ROOT."/fragments/header.php";

if($id === ""){
    echo "<p>Aucun atelier demandé : l'identifiant manque dans l'URL</p>";
} elseif($atelier === null){
    echo "<p>Cet atelier n'existe pas</p>";
} else {
    $places = placesRestantes($atelier["capacite"], $atelier["inscrits"]);
?>
<h2><?php echo $atelier["titre"]; ?></h2>
<p>Jour <?php echo $atelier["jour"]; ?></p>
<p><?php echo "Capacité : " . $atelier["capacite"]; ?></p>
<p><?php echo "Inscrits : " . $atelier["inscrits"]; ?></p>
<p><?php echo "Places restantes : " . $places; ?></p>
<p><?php echo "Statut : " . statutAtelier($places); ?></p>

<?php //? Le lien n'apparaît que s'il reste des places, et il garde l'id dans l'URL ?>
<?php if($places > 0){ ?>
<a href="<?php echo BASE_URL; ?>/ateliers/participation.php?id=<?php echo $atelier["id"]; ?>">Demander à participer</a>
<?php } ?>
<?php
}

include PROJECT_ROOT."/fragments/footer.php";
