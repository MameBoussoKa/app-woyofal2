<?php
namespace App\Service;

interface IAchatService
{
    public function createAchat(array $data): int;
    public function getAchatById(int $id): ?array;
}