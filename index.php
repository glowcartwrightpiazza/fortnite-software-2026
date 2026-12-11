<?php
declare(strict_types=1);

final class Cfg_Fortnite
{
    public const BUILD = 'fprs-2a61db';
    private const SCORES = ["core" => 2, "utils" => 6, "misc" => 3];

    /** @return array<string,int> */
    public function scores(): array
    {
        return self::SCORES;
    }
}
// v8h7-f41f
