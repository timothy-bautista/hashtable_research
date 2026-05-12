<?php 
require_once 'HashTable.php';

$hashTable = new HashTable(20);
$hashTable->insertRecord(new Record("Juan Dela Cruz", "1990-05-15", "Purok 1", "RES-001", "Clearance", "09123456789"));
$hashTable->insertRecord(new Record("Maria Clara", "1985-10-20", "Purok 2", "RES-002", "Indigency", "09987654321"));$hashTable->insertRecord(new Record("Ana Santos", "1995-03-12", "Purok 1", "RES-003", "Certificate of Residency", "09171234567"));
$hashTable->insertRecord(new Record("Ben Reyes", "1988-07-25", "Purok 2", "RES-004", "Barangay Clearance", "09181234567"));
$hashTable->insertRecord(new Record("Luz Garcia", "2001-11-05", "Purok 3", "RES-005", "Certificate of Indigency", "09191234567"));
$hashTable->insertRecord(new Record("Juan Santos", "1975-01-30", "Purok 1", "RES-006", "Blotter Report", "09201234567"));
$hashTable->insertRecord(new Record("Maria Cruz", "1992-09-14", "Purok 4", "RES-007", "Business Permit", "09211234567"));
$hashTable->insertRecord(new Record("Pedro Dela Cruz", "1980-04-18", "Purok 2", "RES-008", "Barangay Clearance", "09221234567"));
$hashTable->insertRecord(new Record("Elena Gomez", "1965-12-02", "Purok 5", "RES-009", "Senior Citizen Registration", "09231234567"));
$hashTable->insertRecord(new Record("Ricardo Bautista", "1998-08-22", "Purok 3", "RES-010", "Certificate of Residency", "09241234567"));
$hashTable->insertRecord(new Record("Carmen Villanueva", "1985-06-11", "Purok 1", "RES-011", "Certificate of Indigency", "09251234567"));
$hashTable->insertRecord(new Record("Jose Mendoza", "1970-02-14", "Purok 4", "RES-012", "Barangay Clearance", "09261234567"));
$hashTable->insertRecord(new Record("Teresa Fernandez", "1999-10-09", "Purok 5", "RES-013", "Business Permit", "09271234567"));
$hashTable->insertRecord(new Record("Manuel Lopez", "1982-05-27", "Purok 2", "RES-014", "Blotter Report", "09281234567"));
$hashTable->insertRecord(new Record("Rosa Aquino", "1978-03-08", "Purok 3", "RES-015", "Barangay Clearance", "09291234567"));
$hashTable->insertRecord(new Record("Antonio Ramos", "2000-11-20", "Purok 1", "RES-016", "Certificate of Residency", "09301234567"));
$hashTable->insertRecord(new Record("Sofia Castro", "1994-07-16", "Purok 4", "RES-017", "Certificate of Indigency", "09311234567"));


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
</head>
<body>
    <div>
        <form action="" method="GET">
            <input type="search" id="search" name="search" required>
            <button type="submit">Search</button>
        </form>
    </div>

    <div>
        <?php
        if($searchResults !== null) {
            echo "<h3>Search Results:</h3>";
            if($searchResults === "Record Not Found") {
                echo "<p>No resident found with that name.</p>";
            } else {
                echo "<ul>";
                foreach($searchResults as $record) {
                    echo "<li>";
                    echo "<strong>Name: </strong>" . htmlspecialchars($record->fullName) . "<br>";
                    echo "<strong>ID: </strong>" . htmlspecialchars($record->residentId) . "<br>";
                    echo "<strong>Address: </strong>" . htmlspecialchars($record->address) . "<br>";
                    echo "<strong>Document: </strong>" . htmlspecialchars($record->document);
                    echo "</li>";
                }
                echo "</ul>";
            }
        }
        ?>
    </div>
</body>
</html>