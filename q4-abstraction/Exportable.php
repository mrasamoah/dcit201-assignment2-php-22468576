<?php
declare(strict_types=1);
//Asamoah Kingsley Ofosu 22468576 Question 4

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}