<?php

class User
{

    public $name;

    public $age;


    //Runs when an object is created
    public function __construct($name, $age) {
        //echo "Constructor Ran";
        $this->name = $name;
        $this->age = $age;  
    }

    public function sayHello()
    {
        return $this->name . " Says Hello";
    }



    /* Called when no other references to a certain object Used for cleanup and closing the connection, etc */
    public function __destruct()
    {
        echo "Destructor ran";
    }
}

$user = new User("Naveen", 26);
echo $user->sayHello() . " and his age is {$user->age} <br>";

$user2 = new User("Verma", 28);
echo $user2->sayHello() . " and his age is {$user->age}";


