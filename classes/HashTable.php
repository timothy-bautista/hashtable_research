<?php
include_once 'classes/module.php';

class HashTable {
    private $table;
    private $tableSize;

    public function __construct($size) {
        $this->tableSize = $size;
        $this->table = array_fill(0, $this->tableSize, null);
    }

    public function hash($key) {
        $hashValue = 0;
        $primeNumber = 31;
        $key = strtolower(trim($key));
        $length = strlen($key);

        for($i = 0; $i < $length; $i++) {
            $ascii = ord($key[$i]);
            $hashValue = ($hashValue * $primeNumber + $ascii) % $this->tableSize;
        }

        return $hashValue;
    }

    public function insertRecord($record) {
        $key = strtolower(trim($record->residentId));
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
    
    public function searchRecord($targetId) {
        $targetId = strtolower(trim($targetId));
        $index = $this->hash($targetId);
        $currentNode = $this->table[$index];
        $matches = [];
        
        while($currentNode !== null) {
            if($currentNode->record->fullName === $targetId) {
                $matches[] = $currentNode->record;
            }
            $currentNode = $currentNode->next;
        }

        return empty($matches) ? "Record Not Found" : $matches;
    }

    public function getAllRecords() {
        $allRecords = [];
        foreach($this->table as $node) {
            $currentNode = $node;
            while($currentNode !== null) {
                $allRecords[] = $currentNode->record;
                $currentNode = $currentNode->next;
            }
        }
        return $allRecords;
    }
}