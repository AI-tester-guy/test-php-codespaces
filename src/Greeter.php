<?php
namespace App;

class Greeter
{
    public static function hello(string $name = 'world'): string
    {
        return "Hello, {$name}!";
    }

    public function bunty_boy()
    {
        echo "hello bunty";
    }
}
