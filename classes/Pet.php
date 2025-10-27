<?php
abstract class Pet
{
    protected $name;
    protected $age;

    public function __construct($name, $age)
    {
        $this->name = htmlspecialchars($name);
        $this->age = (int)$age;
    }

    public function greet()
    {
        return "Hi, I'm {$this->name}, and I am {$this->age} years old.";
    }

    abstract public function doAction();
}
