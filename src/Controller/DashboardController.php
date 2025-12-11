<?php

namespace App\Controller;

use App\Repository\CustomerRepository;
use App\Repository\OrdersRepository;
use App\Repository\ProductsRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class DashboardController extends AbstractController
{
    #[Route('/dashboard', name: 'app_dashboard')]
    public function index(
        ProductsRepository $productsRepository,
        CustomerRepository $customerRepository,
        OrdersRepository $ordersRepository
    ): Response
    {
        // Get counts
        $totalProducts = count($productsRepository->findAll());
        $totalCustomers = count($customerRepository->findAll());
        $totalOrders = count($ordersRepository->findAll());
        
        // Calculate revenue from all orders
        $orders = $ordersRepository->findAll();
        $revenue = 0;
        foreach ($orders as $order) {
            foreach ($order->getProducts() as $product) {
                $revenue += $product->getPrice() * $order->getQuantity();
            }
        }
        
        return $this->render('dashboard/index.html.twig', [
            'totalProducts' => $totalProducts,
            'totalCustomers' => $totalCustomers,
            'totalOrders' => $totalOrders,
            'revenue' => $revenue,
        ]);
    }
}
