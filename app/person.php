<?php

namespace App;
abstract class person
{
    
    public function live(string $gender)
    {
        print(" Я живу ");
    }
    abstract public function breav();
}