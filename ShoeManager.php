<?php
require_once "Type.php";

class ShoeManager
{

    private $shoes = [];

    public function __construct(array $shoes)
    {
        foreach ($shoes as $currentShoe) {
            if (!$currentShoe instanceof Shoe) {
                throw new InvalidArgumentException("Object must be an instance of the class");
            }
        }
        $this->shoes = $shoes;
    }

    public function addShoe(Shoe $shoe)
    {
        $this->shoes [] = $shoe;
    }

    public function getShoesCheaperThan($price)
    {
        $cheapestShoes = [];
        foreach ($this->shoes as $currentShoes) {
            if ($currentShoes->getPrice() < $price) {
                $cheapestShoes [] = $currentShoes;
            }
        }
        return $cheapestShoes;
    }

    public function filterByTypeSize($size, Type $type)
    {
        $shoesByTypeSize = [];
        foreach ($this->shoes as $shoe) {
            if ($shoe->getType() === $type && in_array($size, $shoe->getSizeStock())) {
                $shoesByTypeSize [] = $shoe;
            }
        }
        return $shoesByTypeSize;
    }

    public function printShoe(Shoe $shoe)
    {
        echo "Brand: " . $shoe->getBrand() . " \n ";
        echo "Size available: \n ";
        foreach ($shoe->getSizeStock() as $currentSize) {
            echo $currentSize . " \n ";
        }
        echo "Type: " . $shoe->getType()->name . " \n ";
        echo "Material: " . $shoe->getMaterial() . " \n ";
        echo "Price: " . $shoe->getPrice() . " \n ";
    }

    public function printShoeList(array $shoes)
    {
        foreach ($shoes as $currentShoe) {
            if (!$currentShoe instanceof Shoe) {
                throw new InvalidArgumentException("Object must be an instance of the class");
            }
        }
        foreach ($shoes as $currentShoe) {
            echo "\n -----------------------------\n ";
            $this->printShoe($currentShoe);
        }
    }


}
