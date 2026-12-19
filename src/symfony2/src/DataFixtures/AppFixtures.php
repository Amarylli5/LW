<?php

namespace App\DataFixtures;

use App\Entity\Book;
use App\Entity\Customer;
use App\Entity\Order;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $customers = [];
        foreach ([
            ['Иван Петров', 'ivan@mail.ru'],
            ['Анна Смирнова', 'anna@mail.ru'],
            ['Олег Кузнецов', 'oleg@mail.ru'],
            ['Мария Попова', 'maria@mail.ru'],
            ['Сергей Волков', 'sergey@mail.ru'],
        ] as [$n, $e]) {
            $c = (new Customer())->setName($n)->setEmail($e);
            $manager->persist($c);
            $customers[] = $c;
        }

        $books = [];
        foreach ([
            ['Война и мир', '1200.00'],
            ['Мастер и Маргарита', '650.00'],
            ['Преступление и наказание', '480.00'],
            ['Clean Code', '3500.00'],
            ['Герой нашего времени', '320.00'],
            ['Евгений Онегин', '410.00'],
        ] as [$t, $p]) {
            $b = (new Book())->setTitle($t)->setPrice($p);
            $manager->persist($b);
            $books[] = $b;
        }

        $plan = [
            [0, [0, 1]], [0, [2]], [0, [4, 5]],
            [1, [3]], [1, [1, 2]],
            [2, [5]],
            [3, [0, 3]], [3, [4]],
        ];

        foreach ($plan as [$ci, $bi]) {
            $o = (new Order())->setCustomer($customers[$ci]);
            foreach ($bi as $i) {
                $o->addBook($books[$i]);
            }
            $manager->persist($o);
        }

        $manager->flush();
    }
}