<?php 
require_once 'classes/module.php';
require_once 'classes/HashTable.php';

$jsonFile = 'data/records.json';
$hashTable = new HashTable(61);

if(file_exists($jsonFile)) {
    $jsonData = file_get_contents($jsonFile);
    $recordArray = json_decode($jsonData, true) ?: [];

    foreach($recordArray as $data) {
        $record = new Record(
            $data['fullName'],
            $data['birthDate'],
            $data['address'],
            $data['residentId'],
            $data['document'],
            $data['contactNumber']
        );
        $hashTable->insertRecord($record);
    }
}

$searchResults = null;
if(isset($_GET['search']) && !empty(trim($_GET['search']))) {
    $searchTerm = trim($_GET['search']);
    $searchResults = $hashTable->searchRecord($searchTerm);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="assets/styles.css">
</head>
<body>
    <div>
        <form method="GET">
            <input type="search" id="search" name="search" placeholder="Enter Resident ID (e.g., RES-001)" required>
            <button type="submit">Search</button>
        </form>

        <?php
        if($searchResults !== null) {
            echo "<h3>Search Results:</h3>";
            if($searchResults === "Record Not Found") {
                echo "<p>No resident found with that ID.</p>";
            } else {
                echo "<table>";
                echo "<tr>";
                echo "<thead>";
                echo "<td>Name</td>";
                echo "<td>ID</td>";
                echo "<td>Address</td>";
                echo "<td>Document</td>";
                echo "</thead>";
                echo "</tr>";

                foreach($searchResults as $record) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($record->fullName) . "</td>";
                    echo "<td>" . htmlspecialchars($record->residentId) . "</td>";
                    echo "<td>" . htmlspecialchars($record->address) . "</td>";
                    echo "<td>" . htmlspecialchars($record->document) . "</td>";
                    echo "</tr>";
                }
                echo "</table>";
            }
        }
        ?>
    </div>
</body>
</html>