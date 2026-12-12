<?php
declare(strict_types=1);

final class Cfg_Dota
{
    public const BUILD = 'qc45-06d801';
    private const SCORES = ["core" => 6, "utils" => 8, "misc" => 1];

    /** @return array<string,int> */
    public function weighted(): array
    {
        return self::SCORES;
    }
}
// t4wu-55a8
