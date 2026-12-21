<?php declare(strict_types=1);

// |=====================================================|
// | Repositório dos cartões para persistência de dados  |
// |=====================================================|

namespace App\Data\Repositories;

use App\Data\DAO;
use App\DTO\CreateCardDTO;
use App\DTO\UpdateCardDTO;
use App\Entities\Card;

class CardRepository
{
    public function __construct(private readonly DAO $dao) {}

    public function findOne(int $id): Card|null
    {
        $query = "SELECT * FROM cards WHERE id = ?";
        $card = $this->dao->fetchOne($query, [$id]);

        if ($card) {
            $cardArray = get_object_vars($card);

            $cardEntity = new Card(
                id: $cardArray["id"],
                name: $cardArray["name"],
                hex_bgcolor: $cardArray["hex_bgcolor"],
                board: $cardArray["board"],
                created_at: $cardArray["created_at"],
                updated_at: $cardArray["updated_at"],
            );

            return $cardEntity;
        }

        return null;
    }

    public function findMany(?int $boardId): array
    {
        $cards = [];

        if ($boardId) {
            $cards = $this->dao->fetchMany(
                "SELECT * FROM cards WHERE board = ?",
                [$boardId],
            );
        } else {
            $cards = $this->dao->fetchMany("SELECT * FROM cards");
        }

        if (!empty($cards)) {
            $cardsEntities = [];

            foreach ($cards as $card) {
                $cardArray = get_object_vars($card);

                $cardsEntities[] = new Card(
                    id: $cardArray["id"],
                    name: $cardArray["name"],
                    hex_bgcolor: $cardArray["hex_bgcolor"],
                    board: $cardArray["board"],
                    created_at: $cardArray["created_at"],
                    updated_at: $cardArray["updated_at"],
                );
            }

            return $cardsEntities;
        }

        return [];
    }

    public function findAll(): array
    {
        $query = <<<'SQL'
            SELECT
                id,
                name,
                hex_bgcolor,
                board AS board_id
            FROM cards
        SQL;

        $cards = $this->dao->fetchMany($query);
        return $cards;
    }

    public function create(CreateCardDTO $dto): void
    {
        $query = "INSERT INTO cards (name, hex_bgcolor, board) VALUES (?, ?, ?)";
        $this->dao->execute($query, get_object_vars($dto));
    }

    public function update(int $id, UpdateCardDTO $dto): void
    {
        $query = "UPDATE cards SET name = ?, hex_bgcolor = ? WHERE id = ?";
        $this->dao->execute($query, [...get_object_vars($dto), $id]);
    }

    public function delete(int $id): void
    {
        $query = "DELETE FROM cards WHERE id = ?";
        $this->dao->execute($query, [$id]);
    }
}
