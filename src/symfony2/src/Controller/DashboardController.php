<?php

namespace App\Controller;

use App\Service\StatsService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class DashboardController extends AbstractController
{
    #[Route('/dashboard', name: 'app_dashboard')]
    public function index(StatsService $stats): Response
    {
        return $this->render('dashboard/index.html.twig', [
            'customers' => $stats->customersWithOrderCount(),
            'orders' => $stats->orderTotals(),
            'top' => $stats->topCustomers(3),
            'average' => $stats->averageOrderSum(),
            'book' => $stats->mostExpensiveBook(),
        ]);
    }
}