<?php
class Person {
    protected $firstName;
    protected $surName;

    public function __construct(string $firstName, string $surName)
    {
        $this->firstName=$firstName;
        $this->surName=$surName;
    }

    public function getFirstName(): string { return $this->firstName;}
    public function getLastName(): string {return $this->surName;}
}
?>