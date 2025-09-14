<?php 
include 'connect.php';

$min = filter_input(INPUT_GET, "min", FILTER_VALIDATE_INT);
$max = filter_input(INPUT_GET, "max", FILTER_VALIDATE_INT);

$command = "SELECT Name, CountryCode, District, Population FROM City WHERE Population > ? AND Population < ? ORDER BY Population DESC";
$args = [$min, $max];
$stmt = $dbh->prepare($command);
$success = $stmt->execute($args);

$citieslist = [];
while ($row = $stmt->fetch()) {
    $city = [
        "name" => $row["Name"],
        "countrycode" => $row["CountryCode"],
        "district" => $row["District"],
        "population" => (int)$row["Population"]
    ];
    array_push($citieslist, $city);
}

echo json_encode($citieslist);
?>
