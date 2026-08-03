<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\CoursesController;
use App\Repository\CoursesRepository;
use PHPUnit\Framework\MockObject\MockObject;
use PDO;

class TestCourses extends TestCase
{
    private $coursesController;
    private $coursesRepository;
    private $pdo;

    protected function setUp(): void
    {
        $this->coursesRepository = $this->createMock(CoursesRepository::class);
        $this->pdo = $this->createMock(PDO::class);
        $this->coursesController = new CoursesController($this->coursesRepository, $this->pdo);
    }

    public function testGetCourses()
    {
        $courses = [
            ['id' => 1, 'name' => 'Course 1'],
            ['id' => 2, 'name' => 'Course 2'],
        ];

        $this->coursesRepository->expects($this->once())
            ->method('getCourses')
            ->willReturn($courses);

        $response = $this->coursesController->getCourses();

        $this->assertEquals(200, $response->getStatusCode());
        $this->assertEquals(json_encode($courses), $response->getBody()->getContents());
    }

    public function testPostCourse()
    {
        $course = ['name' => 'New Course'];

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO courses (name) VALUES (:name)');
        $this->pdo->expects($this->once())
            ->method('execute')
            ->with(['name' => $course['name']]);

        $response = $this->coursesController->postCourse($course);

        $this->assertEquals(201, $response->getStatusCode());
    }

    public function testPutCourse()
    {
        $course = ['id' => 1, 'name' => 'Updated Course'];

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('UPDATE courses SET name = :name WHERE id = :id');
        $this->pdo->expects($this->once())
            ->method('execute')
            ->with(['name' => $course['name'], 'id' => $course['id']]);

        $response = $this->coursesController->putCourse($course);

        $this->assertEquals(200, $response->getStatusCode());
    }

    public function testDeleteCourse()
    {
        $courseId = 1;

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('DELETE FROM courses WHERE id = :id');
        $this->pdo->expects($this->once())
            ->method('execute')
            ->with(['id' => $courseId]);

        $response = $this->coursesController->deleteCourse($courseId);

        $this->assertEquals(204, $response->getStatusCode());
    }
}



// CoursesController.php

namespace App\Controller;

use App\Repository\CoursesRepository;
use App\Repository\PdoRepository;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class CoursesController
{
    private $coursesRepository;
    private $pdo;

    public function __construct(CoursesRepository $coursesRepository, PdoRepository $pdo)
    {
        $this->coursesRepository = $coursesRepository;
        $this->pdo = $pdo;
    }

    public function getCourses(): Response
    {
        $courses = $this->coursesRepository->getCourses();
        return new JsonResponse($courses);
    }

    public function postCourse(Request $request): Response
    {
        $course = json_decode($request->getContent(), true);
        $this->pdo->prepare('INSERT INTO courses (name) VALUES (:name)')->execute(['name' => $course['name']]);
        return new JsonResponse(['message' => 'Course created'], 201);
    }

    public function putCourse(Request $request): Response
    {
        $course = json_decode($request->getContent(), true);
        $this->pdo->prepare('UPDATE courses SET name = :name WHERE id = :id')->execute(['name' => $course['name'], 'id' => $course['id']]);
        return new JsonResponse(['message' => 'Course updated'], 200);
    }

    public function deleteCourse(int $id): Response
    {
        $this->pdo->prepare('DELETE FROM courses WHERE id = :id')->execute(['id' => $id]);
        return new JsonResponse(null, 204);
    }
}



// CoursesRepository.php

namespace App\Repository;

class CoursesRepository
{
    public function getCourses(): array
    {
        // Return a list of courses from the database
        // For the purpose of this example, we'll just return a hardcoded list
        return [
            ['id' => 1, 'name' => 'Course 1'],
            ['id' => 2, 'name' => 'Course 2'],
        ];
    }
}



// PdoRepository.php

namespace App\Repository;

class PdoRepository
{
    private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function prepare(string $query): PDOStatement
    {
        return $this->pdo->prepare($query);
    }

    public function execute(array $params): void
    {
        $this->pdo->execute($params);
    }
}