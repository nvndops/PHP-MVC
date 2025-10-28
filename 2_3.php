<?php

class User {
    //Properties

    public $name;

    //Methods(function)

    public function sayHelloToUser() {
        return $this->name . " Says Hello";
    }


}

//Instantiate a user object from th user class


$user1 = new User();
$user1->name = "Naveen";

echo $user1->name . '<br>';

echo $user1->sayHello() . '<br>';


// Create a new user 

$user2 = new User;

$user2->name = "Verma";

echo $user2->name . '<br>';

echo $user2->sayHelloToUser();