<?php

declare(strict_types=1);

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class MovieController extends AbstractController
{
    private array $movies = [
        ['id' => 1, 'title' => 'Inception', 'year' => 2010, 'description' => 'Вор, проникающий в чужие сны, получает задание не украсть, а внедрить идею.'],
        ['id' => 2, 'title' => 'Interstellar', 'year' => 2014, 'description' => 'Отряд исследователей отправляется через червоточину в поисках нового дома для человечества.'],
        ['id' => 3, 'title' => 'The Matrix', 'year' => 1999, 'description' => 'Хакер узнаёт, что реальность — это симуляция, и присоединяется к сопротивлению.'],
        ['id' => 4, 'title' => 'Arrival', 'year' => 2016, 'description' => 'Лингвист пытается понять язык прибывших на Землю пришельцев.'],
    ];

    #[Route('/movies', name: 'movie_index')]
    public function index(): Response
    {
        return $this->render('movies/index.html.twig', ['movies' => $this->movies]);
    }

    #[Route('/movies/random', name: 'movie_random')]
    public function random(): Response
    {
        $movie = $this->movies[array_rand($this->movies)];
        return $this->render('movies/show.html.twig', ['movie' => $movie]);
    }

    #[Route('/movies/{id}', name: 'movie_show', requirements: ['id' => '\d+'])]
    public function show(int $id): Response
    {
        foreach ($this->movies as $movie) {
            if ($movie['id'] === $id) {
                return $this->render('movies/show.html.twig', ['movie' => $movie]);
            }
        }

        throw $this->createNotFoundException('Фильм не найден');
    }
}