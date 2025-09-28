<?php

$nome = $_GET["nome"];
$eta = $_GET["eta"];
$pagamento = $_GET["pagamento"];
$mensile = 0;
$totale = 0;

echo "<br><h3>Nome : " . $nome . "<br>";
echo "Eta' : " . $eta . "<br>";
echo "Pagamento : " . $pagamento . "<br>";

if ($eta < 18 || $eta > 65) {
    $mensile = 35;
} elseif ($eta >= 18 && $eta <= 65) {
    $mensile = 45;
} else {
    echo "Errore nell'inserimento dell'eta'";
}

if ($pagamento == "Mensile") {
    $totale = $mensile;
} elseif ($pagamento == "Bimestrale") {
    $totale = $mensile * 2 * 0.90;
}elseif ($pagamento == "Trimestrale") {
    $totale = $mensile * 3 * 0.85;
} elseif ($pagamento == "Annuale") {
    $totale = $mensile * 12 * 0.75;
} else {
    echo "Errore nell'inserimento del pagamento";

}
echo "----------------------------------------<br>";
echo "<h2>Totale da pagare : " . $totale . " euro";

?>