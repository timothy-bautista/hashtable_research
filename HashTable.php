<?php
class Record {
    public $fullName;
    public $birthDate;
    public $residentId;
    public $address;
    public $document;
    public $contactNumber;

    public function __construct($fullName, $birthDate, $address, $residentId, $document, $contactNumber)
    {
        $this->fullName = $fullName;
        $this->birthDate = $birthDate;
        $this->address = $address;
        $this->residentId = $residentId;
        $this->document = $document;
        $this->contactNumber = $contactNumber;
    }
}

class Node {
    public $record;
    public $next;

    public function __construct($record)
    {
        $this->record = $record;
        $this->next = null;
    }
}

class HashTable {
    private $table;
    private $tableSize;

    public function __construct($size) {
        $this->tableSize = $size;
        $this->table = array_fill(0, $this->tableSize, null);
    }

    public function hash($name) {
        $hashValue = 0;
        $primeNumber = 31;
        $length = strlen($name);

        for($i = 0; $i < $length; $i++) {
            $ascii = ord($name[$i]);
            $hashValue = ($hashValue * $primeNumber + $ascii) % $this->tableSize;
        }

        return $hashValue;
    }

    public function insertRecord($record) {
        $index = $this->hash($record->fullName);
        $newNode = new Node($record);

        if($this->table[$index] == null) {
            $this->table[$index] = $newNode;
        } else {
            $currentNode = $this->table[$index];
            while($currentNode->next != null) {
                $currentNode = $currentNode->next;
            }
            $currentNode->next = $newNode;
        }
    }

    public function searchRecord($targetName) {
        $index = $this->hash($targetName);
        $currentNode = $this->table[$index];
        $matches = [];

        while($currentNode !== null) {
            if($currentNode->record->fullName === $targetName) {
                $matches[] = $currentNode->record;
            }
            $currentNode = $currentNode->next;
        }

        return empty($matches) ? "Record Not Found" : $matches;
    }
}