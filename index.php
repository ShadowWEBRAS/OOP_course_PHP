<?php

class Cat
{
    private $name;
    private $color;
    public $weight;

    public function __construct(string $name, string $color)
    {
        $this->name = $name;
        $this->color = $color;
    }

    public function sayHello()
    {
        echo 'Привет! Меня зовут ' . $this->name . '. Я ' . $this->color . ' цвета.';
    }

    public function setName(string $name)
    {
        $this->name = $name;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getColor(): string
    {
        return $this->color;
    }

    public function setColor(string $color)
    {
        $this->color = $color;
    }
}

// Создаем котиков со случайными парам.
$cat1 = new Cat('Снежок', 'белого');
$cat2 = new Cat('Барсик', 'рыжего');

// Вывод инфы
$cat1->sayHello();
echo '<br>';
$cat2->sayHello();