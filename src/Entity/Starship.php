<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
// ORM : dit à Doctrine que cette classe PHP représente une table en base de données
// Pas de ORM = migration impossible

class Starship
{


    // constructeur
    // ORM : cet objet est uniquement en mémoire PHP, il n’est pas encore en base de données
    public function __construct(
        #[ORM\Id]
                       // ORM : définit la clé primaire (PRIMARY KEY en SQL)
            // sans ça, Doctrine refuse de créer la table
        #[ORM\GeneratedValue]
        // ORM : la base de données génère automatiquement l’id (auto-increment)
        #[ORM\Column]
        // ORM : crée une colonne en base pour cette propriété
        private ?int $id = null,

        #[ORM\Column(length: 255)]
                       // ORM : crée une colonne SQL de type varchar(255)
        private string $name,

        #[ORM\Column(length: 255)]
        private string $class,

        #[ORM\Column(length: 255)]
        private string $captain,

        #[ORM\Column(length: 255)]
        private string $status,  // Les données sont privées et donc non lisibles directement

        #[ORM\Column(nullable: true)]
        private ?int $price = null,
    ) {
        // il faut donc créer une méthode get
        // ORM : ici rien n’est enregistré en base, on est uniquement dans PHP
    }

    // command + N --> Getter --> génère getter
    // ORM : les getters servent uniquement à lire les données déjà chargées depuis la base

    public function getId(): ?int // ? = int ou null
    {
        // ORM : retourne une valeur PHP, pas une requête SQL
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getClass(): string
    {
        return $this->class;
    }

    public function getCaptain(): string
    {
        return $this->captain;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function getPrice(): ?int
    {
        return $this->price;
    }

    public function setPrice(?int $price): static
    {
        $this->price = $price;

        return $this;
    }
}
