<?php
namespace App\Enum;

enum Etat: string
{
    case Neuf = 'neuf';
    case Bon = 'bon';
    case Use = 'use';

    public function label(): string
    {
        return match ($this) { self::Neuf => 'Comme neuf', self::Bon => 'Bon état', self::Use => 'Abîmé' };
    }

    public function couleur(): string
    {
        return match ($this) { self::Neuf => 'success', self::Bon => 'warning', self::Use => 'danger' };
    }
}
