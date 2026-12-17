<?php

declare(strict_types=1);

namespace StudentLib;

class Student
{
    /** @var int[] */
    protected array $grades = [];

    public function __construct(
        protected string $firstName,
        protected string $lastName,
    ) {
    }

    public function getFirstName(): string
    {
        return $this->firstName;
    }

    public function getLastName(): string
    {
        return $this->lastName;
    }

    public function getGrades(): array
    {
        return $this->grades;
    }

    public function addGrade(int $grade): void
    {
        $this->grades[] = $grade;
    }

    public function getAverage(): float
    {
        if ($this->grades === []) {
            return 0.0;
        }

        return array_sum($this->grades) / count($this->grades);
    }
}