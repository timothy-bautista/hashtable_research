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

?>