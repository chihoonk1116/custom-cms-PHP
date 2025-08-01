<?php

namespace App\Support;

class Container{
    private array $instances = [];
    private array $recipes = [];

    public function bind(string $key, \Closure $recipe){
        $this->recipes[$key] = $recipe;
    }

    public function getInstances($key){
        if(empty($this->instances[$key])){
            if(empty($this->recipes[$key])){
                echo "Could not build: {$key}. \n";
                exit;
            }
            $this->instances[$key] = $this->recipes[$key]();

        }

        return $this->instances[$key];
    }
}