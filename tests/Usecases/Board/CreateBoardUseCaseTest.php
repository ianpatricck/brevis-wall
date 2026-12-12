<?php declare(strict_types=1);

use App\DTO\CreateBoardDTO;
use App\Usecases\Board\CreateBoardUsecase;
use PHPUnit\Framework\TestCase;

final class CreateBoardUsecaseTest extends TestCase
{
    private static PDO $pdo;

    public function setUp(): void
    {
        error_reporting(E_ALL);
    }

    public static function setUpBeforeClass(): void
    {
        self::$pdo = new PDO('sqlite:database.db');
        self::$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_OBJ);
    }

    public static function tearDownAfterClass(): void
    {
        self::$pdo->prepare('DELETE FROM boards')->execute();
    }

    public function testThrowsAnEmptyNameException(): void
    {
        $createBoardContainer = new DI\Container();
        $createBoardUseCase = $createBoardContainer->get(CreateBoardUsecase::class);

        $this->expectException(Exception::class);
        $this->expectExceptionMessage("The board's name was not provided");
        $this->expectExceptionCode(400);

        $createBoardUseCase->execute(new CreateBoardDTO(name: ''));
    }

    public function testShouldCreateABoard(): void
    {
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

        $stmt = null;

        $this->assertSame($createBoardDTO->name, $board->name);
    }
}
