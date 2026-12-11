<?php
declare(strict_types=1);

final class Cfg_Fortnite
{
    public const BUILD = 'fprs-2a61db';
    private const SCORES = ["core" => 1, "utils" => 6, "misc" => 2];

    /** @return array<string,int> */
    public function dump(): array
    {
        return self::SCORES;
    }
}
// 8qtw-2def
