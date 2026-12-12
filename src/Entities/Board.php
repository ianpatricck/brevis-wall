<?php declare(strict_types=1);

// |=====================================================|
// | Entidade que representa um quadro e seus atributos  |
// |=====================================================|

namespace App\Entities;

class Board
{
    public function __construct(
        private int $id,
        private string $name,
        private string $description,
        private string $created_at,
        private string $updated_at,
    ) {}

    public function getId(): int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function getCreatedAt(): string
    {
        return $this->created_at;
    }

    public function getUpdatedAt(): string
    {
        return $this->updated_at;
    }
}
