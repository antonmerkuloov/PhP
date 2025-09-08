<?php

namespace App;

class Student extends person
{

    public function __construct(
        public string $name, 
        protected int $age=18,
        public array $marks=[])
    {
        
    }
    public function study() :void
    {
        print(" Я учусь и помогаю другим ");
    }
    public function addMark(int $mark) :self
    {
        $this->marks[]=$mark;
        return $this;
    }
    public function avgMark() :float
    {
        return array_sum($this->marks)/ count($this->marks);

    }
    public function setAge(int $age)
    {   
        if($age>16&& $age<99){
            $this->age=$age;
        }
        
    }
    public function getAge()
    {
        return $this->age;
    }
    public function breav()
    {
        print("Я дыщу");
    }
}
