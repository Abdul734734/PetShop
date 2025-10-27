<?php
require_once 'Pet.php';

class Cat extends Pet
{
    public function doAction()
    {
        return "Purr... I’ve claimed this chair. It’s officially mine.";
    }
}
