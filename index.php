<?php
error_reporting(E_ALL);
ini_set('display_errors', '1');

//! CONFIG
//? require_once : la config est chargée une seule fois par requête
require_once __DIR__.'/config.php';

//? require : ces fichiers sont indispensables, sans eux la page plante
require PROJECT_ROOT."/donnees.php";
require PROJECT_ROOT."/fonctions.php";

//! TRAITEMENTS
$jour = $_GET["jour"] ?? "";

//? Je filtre les ateliers : je garde tout si aucun jour, sinon seulement ceux du jour demandé
//? Si le jour n'est ni vide, ni 1, ni 2, je prépare un message explicite
$ateliersAffiches = [];
if($jour == '' || $jour == "1" || $jour == "2"){
    foreach($ateliers as $atelier){
        if($jour == '' || $jour == $atelier["jour"]){
            $ateliersAffiches[] = $atelier;
        }
    }
} else {
    $messageFiltre = "Ce jour n'existe pas dans le programme : choisissez le jour 1 ou le jour 2";
}

//? Je calcule le total des places restantes des ateliers affichés
$totalPlaces = 0;
foreach($ateliersAffiches as $atelier){
    $totalPlaces = $totalPlaces + placesRestantes($atelier["capacite"], $atelier["inscrits"]);
}

//? Boucle while : j'avance dans les ateliers affichés tant que l'atelier est complet
//? Je m'arrête au premier qui a encore de la place (ou à la fin du tableau)
$i = 0;
while($i < count($ateliersAffiches) && placesRestantes($ateliersAffiches[$i]["capacite"], $ateliersAffiches[$i]["inscrits"]) === 0){
    $i++;
}

if($i < count($ateliersAffiches)){
    $atelierADecouvrir = $ateliersAffiches[$i]["titre"];
} else {
    $atelierADecouvrir = "Aucun atelier disponible pour le moment";
}

//! AFFICHAGE
require PROJECT_ROOT."/fragments/header.php";

//? Les libellés sont construits avec la concaténation (le point .)
echo "<p>" . "Ateliers affichés : " . count($ateliersAffiches) . "</p>";
echo "<p>" . "Places restantes au total : " . $totalPlaces . "</p>";
?>
<h2>Atelier à découvrir</h2>
<p><?php echo $atelierADecouvrir; ?></p>

<?php if(isset($messageFiltre)){
    echo "<p>" . $messageFiltre . "</p>";
} elseif(count($ateliersAffiches) === 0){
    echo "Il n'y a aucun atelier pour ces filtres";
} else { ?>
<ul>
    <?php foreach($ateliersAffiches as $atelier){
        $places = placesRestantes($atelier["capacite"], $atelier["inscrits"]);
    ?>
    <li>
        <?php echo $atelier["titre"]; ?>
        - Jour <?php echo $atelier["jour"]; ?>
        - <?php echo $places . " place(s) restante(s)"; ?>
        (<?php echo statutAtelier($places); ?>)
        <a href="<?php echo BASE_URL; ?>/ateliers/detail.php?id=<?php echo $atelier["id"]; ?>">Voir la fiche</a>
    </li>
    <?php } ?>
</ul>
<?php }

//? include : le footer n'est pas indispensable, la page marche sans
include PROJECT_ROOT."/fragments/footer.php";
