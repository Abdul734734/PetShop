<?php
require_once 'Pet.php';

class Dog extends Pet
{
    public function doAction()
    {
        return "Woof! I just brought you a stick. Best. Day. Ever.";
    }
}
