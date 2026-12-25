<?php declare(strict_types=1);

// |=====================================================|
// | Repositório de tarefas para persistência de dados   |
// |=====================================================|

namespace App\Data\Repositories;

use App\Data\DAO;
use App\DTO\CreateTaskDTO;
use App\DTO\UpdateTaskDTO;
use App\Entities\Task;

class TaskRepository
{
    public function __construct(private readonly DAO $dao) {}

    public function findOne(int $id): Task|null
    {
        $query = "SELECT * FROM tasks WHERE id = ?";
        $task = $this->dao->fetchOne($query, [$id]);

        if ($task) {
            $taskArray = get_object_vars($task);
            $taskEntity = new Task(
                id: $taskArray["id"],
                title: $taskArray["title"],
                body: $taskArray["body"],
                hex_bgcolor: $taskArray["hex_bgcolor"],
                card: $taskArray["card"],
                created_at: $taskArray["created_at"],
                updated_at: $taskArray["updated_at"],
            );

            return $taskEntity;
        }

        return null;
    }

    public function findMany(?int $limit): array
    {
        $tasks = [];

        if ($limit) {
            $tasks = $this->dao->fetchMany("SELECT * FROM tasks LIMIT ?", [
                $limit,
            ]);
        } else {
            $tasks = $this->dao->fetchMany("SELECT * FROM tasks");
        }

        if (!empty($tasks)) {
            $taskEntities = [];

            foreach ($tasks as $task) {
                $taskArray = get_object_vars($task);
                $taskEntities[] = new Task(
                    id: $taskArray["id"],
                    title: $taskArray["title"],
                    body: $taskArray["body"],
                    hex_bgcolor: $taskArray["hex_bgcolor"],
                    card: $taskArray["card"],
                    created_at: $taskArray["created_at"],
                    updated_at: $taskArray["updated_at"],
                );
            }

            return $taskEntities;
        }

        return [];
    }

    public function findAll(): array
    {
        $query = <<<'SQL'
            SELECT
                id,
                title,
                body,
                hex_bgcolor,
                card AS card_id
            FROM tasks
        SQL;

        $tasks = $this->dao->fetchMany($query);
        return $tasks;
    }

    public function create(CreateTaskDTO $dto): void
    {
        $query = 'INSERT INTO tasks (title, body, hex_bgcolor, card)
                VALUES (?, ?, ?, ?)';

        $this->dao->execute($query, get_object_vars($dto));
    }

    public function update(int $id, UpdateTaskDTO $dto): void
    {
        $query = "UPDATE tasks SET title = ?, body = ?, hex_bgcolor = ? WHERE id = ?";
        $this->dao->execute($query, [...get_object_vars($dto), $id]);
    }

    public function delete(int $id): void
    {
        $query = "DELETE FROM tasks WHERE id = ?";
        $this->dao->execute($query, [$id]);
    }

    public function move(int $taskId, int $cardId): void
    {
        $query = "UPDATE tasks SET card = ? WHERE id = ?";
        $this->dao->execute($query, [$cardId, $taskId]);
    }
}
