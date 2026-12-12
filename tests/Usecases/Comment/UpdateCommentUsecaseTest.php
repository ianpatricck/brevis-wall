<?php declare(strict_types=1);

use App\DTO\CreateBoardDTO;
use App\DTO\CreateCardDTO;
use App\DTO\CreateCommentDTO;
use App\DTO\CreateTaskDTO;
use App\DTO\UpdateCommentDTO;
use App\Entities\Board;
use App\Entities\Card;
use App\Entities\Comment;
use App\Entities\Task;
use App\Usecases\Board\CreateBoardUsecase;
use App\Usecases\Board\FindManyBoardUsecase;
use App\Usecases\Card\CreateCardUsecase;
use App\Usecases\Card\FindManyCardUsecase;
use App\Usecases\Comment\CreateCommentUsecase;
use App\Usecases\Comment\FindManyCommentUsecase;
use App\Usecases\Comment\UpdateCommentUsecase;
use App\Usecases\Task\CreateTaskUsecase;
use App\Usecases\Task\FindManyTaskUsecase;
use PHPUnit\Framework\TestCase;

final class UpdateCommentUsecaseTest extends TestCase
{
    private static PDO $pdo;
    private static ?Board $board;
    private static ?Card $card;
    private static ?Task $task;
    private static ?Comment $comment;

    public function setUp(): void
    {
        error_reporting(E_ALL);
    }

    public static function setUpBeforeClass(): void
    {
        // Initialize PDO connection
        self::$pdo = new PDO('sqlite:database.db');
        self::$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_OBJ);

        $container = new DI\Container();

        // Create board
        $createBoardUsecase = $container->get(CreateBoardUsecase::class);

        $createBoardDTO = new CreateBoardDTO(
            name: 'My test board',
            description: 'This is a simple test board',
        );

        $createBoardUsecase->execute($createBoardDTO);

        // Fetch the last board
        $findManyBoardUsecase = $container->get(FindManyBoardUsecase::class);

        $boards = $findManyBoardUsecase->execute();
        $board = end($boards);

        self::$board = new Board(
            id: $board->getId(),
            name: $board->getName(),
            description: $board->getDescription(),
            created_at: $board->getCreatedAt(),
            updated_at: $board->getUpdatedAt(),
        );

        // Create a card
        $createCardUsecase = $container->get(CreateCardUsecase::class);

        $createCardDTO = new CreateCardDTO(
            name: 'In development',
            hex_bgcolor: '#887744',
            board: self::$board->getId()
        );

        $createCardUsecase->execute($createCardDTO);

        // Fetch the last card
        $findManyCardUsecase = $container->get(FindManyCardUsecase::class);

        $cards = $findManyCardUsecase->execute();
        $card = end($cards);

        self::$card = new Card(
            id: $card->getId(),
            name: $card->getName(),
            hex_bgcolor: $card->getHexBgColor(),
            board: $card->getBoard(),
            created_at: $card->getCreatedAt(),
            updated_at: $card->getUpdatedAt(),
        );

        // Create a task
        $createTaskUsecase = $container->get(CreateTaskUsecase::class);

        $taskPayload = new CreateTaskDTO(
            title: 'first task!',
            body: 'This is my first task',
            hex_bgcolor: '#000000',
            card: self::$card->getId(),
        );

        $createTaskUsecase->execute($taskPayload);

        // Find the task
        $findManyTaskUsecase = $container->get(FindManyTaskUsecase::class);
        $tasks = $findManyTaskUsecase->execute();

        self::$task = end($tasks);

        // Create one comment
        $createCommentUsecase = $container->get(CreateCommentUsecase::class);

        $commentPayload = new CreateCommentDTO(
            body: 'This is my first comment!',
            task: self::$task->getId(),
        );

        $createCommentUsecase->execute($commentPayload);

        // Find the comment
        $findManyCommentUsecase = $container->get(FindManyCommentUsecase::class);

        $comments = $findManyCommentUsecase->execute();
        self::$comment = end($comments);
    }

    public static function tearDownAfterClass(): void
    {
        self::$pdo->prepare('DELETE FROM boards')->execute();
        self::$pdo->prepare('DELETE FROM cards')->execute();
        self::$pdo->prepare('DELETE FROM tasks')->execute();
        self::$pdo->prepare('DELETE FROM comments')->execute();
    }

    public function testThrowsAnEmptyCommentException(): void
    {
        $container = new DI\Container();
        $updateCommentUsecase = $container->get(UpdateCommentUsecase::class);

        $commentPayload = new UpdateCommentDTO(body: '');

        $this->expectException(Exception::class);
        $this->expectExceptionMessage('The comment cannot be empty');
        $this->expectExceptionCode(400);

        $updateCommentUsecase->execute(self::$comment->getId(), $commentPayload);
    }

    public function testThrowsANotFoundCommentException(): void
    {
        $container = new DI\Container();
        $updateCommentUsecase = $container->get(UpdateCommentUsecase::class);

        $commentPayload = new UpdateCommentDTO(
            body: 'This is my new comment!',
        );

        $this->expectException(Exception::class);
        $this->expectExceptionMessage('Comment cannot be found');
        $this->expectExceptionCode(404);

        $updateCommentUsecase->execute(self::$comment->getId() + 1, $commentPayload);
    }

    public function testShouldUpdateOneCard(): void
    {
        $container = new DI\Container();

        // Update one comment
        $updateCommentUsecase = $container->get(UpdateCommentUsecase::class);

        $commentPayload = new UpdateCommentDTO(
            body: 'This is my new comment!',
        );

        $updateCommentUsecase->execute(self::$comment->getId(), $commentPayload);

        // Find the comment
        $findManyCommentUsecase = $container->get(FindManyCommentUsecase::class);
        $comments = $findManyCommentUsecase->execute();

        $lastComment = end($comments);

        $this->assertSame($commentPayload->body, $lastComment->getBody());
    }
}
