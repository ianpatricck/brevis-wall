<?php declare(strict_types=1);

use App\DTO\CreateBoardDTO;
use App\DTO\UpdateBoardDTO;
use App\Entities\Board;
use App\Usecases\Board\CreateBoardUsecase;
use App\Usecases\Board\FindBoardUsecase;
use App\Usecases\Board\UpdateBoardUsecase;
use PHPUnit\Framework\TestCase;

final class UpdateBoardUsecaseTest extends TestCase
{
    private static PDO $pdo;
    private static ?Board $board;

    public function setUp(): void
    {
        error_reporting(E_ALL);
    }

    public static function setUpBeforeClass(): void
    {
        // Initialize PDO connection
        self::$pdo = new PDO('sqlite:database.db');
        self::$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_OBJ);

        // Create a board
        $createBoardContainer = new DI\Container();
        $createBoardUseCase = $createBoardContainer->get(CreateBoardUsecase::class);

        $createBoardDTO = new CreateBoardDTO(
            name: 'My test board',
            description: 'This is a simple test board',
        );

        $createBoardUseCase->execute($createBoardDTO);

        // Fetch the last board
        $stmt = self::$pdo->prepare('SELECT * FROM boards ORDER BY id DESC LIMIT 1');
        $stmt->execute();
        $board = $stmt->fetch();

        self::$board = new Board(
            id: $board->id,
            name: $board->name,
            description: $board->description,
            created_at: $board->created_at,
            updated_at: $board->updated_at,
        );
    }

    public static function tearDownAfterClass(): void
    {
        self::$pdo->prepare('DELETE FROM boards')->execute();
    }

    public function testThrowsAnEmptyNameException(): void
    {
        $updateBoardContainer = new DI\Container();
        $updateBoardUsecase = $updateBoardContainer->get(UpdateBoardUsecase::class);

        $id = self::$board->getId();

        $input = new UpdateBoardDTO(
            name: '',
            description: 'My board description'
        );

        $this->expectException(Exception::class);
        $this->expectExceptionMessage("The board's name cannot be empty");
        $this->expectExceptionCode(400);

        $updateBoardUsecase->execute($id, $input);
    }

    public function testThrowsBoardNotFoundException(): void
    {
        $updateBoardContainer = new DI\Container();
        $updateBoardUsecase = $updateBoardContainer->get(UpdateBoardUsecase::class);

        $id = self::$board->getId() + 5;
        $input = new UpdateBoardDTO(
            name: 'New board name',
            description: 'My board description'
        );

        $this->expectException(Exception::class);
        $this->expectExceptionMessage('Board not found');
        $this->expectExceptionCode(404);

        $updateBoardUsecase->execute($id, $input);
    }

    public function testShouldUpdateTheBoard(): void
    {
        $updateBoardContainer = new DI\Container();
        $updateBoardUsecase = $updateBoardContainer->get(UpdateBoardUsecase::class);

        $findBoardContainer = new DI\Container();
        $findBoardUsecase = $findBoardContainer->get(FindBoardUsecase::class);

        $id = self::$board->getId();
        $input = new UpdateBoardDTO(
            name: 'Updated board name',
            description: 'My board description'
        );

        $updateBoardUsecase->execute($id, $input);

        $updatedBoard = $findBoardUsecase->execute($id);

        $this->assertSame($input->name, $updatedBoard->getName());
        $this->assertSame($input->description, $updatedBoard->getDescription());
    }
}
