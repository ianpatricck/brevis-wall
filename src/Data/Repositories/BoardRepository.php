<?php declare(strict_types=1);

// |=====================================================|
// | Repositório de quadros para persistência de dados   |
// |=====================================================|

namespace App\Data\Repositories;

use App\Data\DAO;
use App\DTO\CreateBoardDTO;
use App\DTO\UpdateBoardDTO;
use App\Entities\Board;

class BoardRepository
{
    public function __construct(private readonly DAO $dao) {}

    public function create(CreateBoardDTO $dto): void
    {
        $query = "INSERT INTO boards (name, description) VALUES (?, ?)";
        $this->dao->execute($query, get_object_vars($dto));
    }

    public function findOneById(int $id): Board|null
    {
        $query = "SELECT * FROM boards WHERE id = ?";
        $board = $this->dao->fetchOne($query, [$id]);

        if ($board) {
            $boardArray = get_object_vars($board);

            $boardEntity = new Board(
                id: $boardArray["id"],
                name: $boardArray["name"],
                description: $boardArray["description"],
                created_at: $boardArray["created_at"],
                updated_at: $boardArray["updated_at"],
            );

            return $boardEntity;
        }

        return null;
    }

    public function findMany(?int $limit): array|null
    {
        $boards = [];

        if ($limit) {
            $boards = $this->dao->fetchMany("SELECT * FROM boards LIMIT ?", [$limit]);
        } else {
            $boards = $this->dao->fetchMany("SELECT * FROM boards");
        }

        if (!empty($boards)) {
            $boardEntities = [];

            foreach ($boards as $board) {
                $boardArray = get_object_vars($board);
                $boardEntities[] = new Board(
                    id: $boardArray["id"],
                    name: $boardArray["name"],
                    description: $boardArray["description"],
                    created_at: $boardArray["created_at"],
                    updated_at: $boardArray["updated_at"],
                );
            }

            return $boardEntities;
        }

        return [];
    }

    public function findAll(): array
    {
        $query = <<<'SQL'
            SELECT
                id,
                name,
                description
            FROM boards
        SQL;

        $boards = $this->dao->fetchMany($query);
        return $boards;
    }

    public function update(int $id, UpdateBoardDTO $dto): void
    {
        $query = "UPDATE boards SET name = ? WHERE id = ?";
        $values = [$dto->name, $id];

        if ($dto->description) {
            $query = "UPDATE boards SET name = ?, description = ? WHERE id = ?";
            $values = [$dto->name, $dto->description, $id];
        }

        $this->dao->execute($query, $values);
    }

    public function delete(int $id): void
    {
        $query = "DELETE FROM boards WHERE id = ?";
        $this->dao->execute($query, [$id]);
    }
}
