<?php

namespace App\Service;

use Doctrine\DBAL\Connection;

class StatsService
{
    public function __construct(private Connection $db)
    {
    }

    public function customersWithOrderCount(): array
    {
        return $this->db->fetchAllAssociative(
            'SELECT c.id, c.name, c.email, COUNT(o.id) AS orders_count
             FROM customer c
             LEFT JOIN orders o ON o.customer_id = c.id
             GROUP BY c.id, c.name, c.email
             ORDER BY orders_count DESC, c.name'
        );
    }

    public function orderTotals(): array
    {
        return $this->db->fetchAllAssociative(
            'SELECT o.id, c.name, COALESCE(SUM(b.price), 0) AS total
             FROM orders o
             JOIN customer c ON c.id = o.customer_id
             LEFT JOIN order_book ob ON ob.order_id = o.id
             LEFT JOIN book b ON b.id = ob.book_id
             GROUP BY o.id, c.name
             ORDER BY o.id'
        );
    }

    public function topCustomers(int $limit = 3): array
    {
        return $this->db->fetchAllAssociative(
            'SELECT c.name, c.email, SUM(b.price) AS total
             FROM customer c
             JOIN orders o ON o.customer_id = c.id
             JOIN order_book ob ON ob.order_id = o.id
             JOIN book b ON b.id = ob.book_id
             GROUP BY c.id, c.name, c.email
             ORDER BY total DESC
             LIMIT ' . (int) $limit
        );
    }

    public function averageOrderSum(): float
    {
        $v = $this->db->fetchOne(
            'SELECT AVG(t.total) FROM (
                SELECT SUM(b.price) AS total
                FROM orders o
                JOIN order_book ob ON ob.order_id = o.id
                JOIN book b ON b.id = ob.book_id
                GROUP BY o.id
             ) t'
        );
        return (float) $v;
    }

    public function mostExpensiveBook(): array|false
    {
        return $this->db->fetchAssociative(
            'SELECT title, price FROM book ORDER BY price DESC LIMIT 1'
        );
    }
}