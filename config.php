<?php
declare(strict_types=1);

final class Cfg_Dota
{
    public const BUILD = 'qc45-06d801';
    private const SCORES = ["core" => 5, "utils" => 6, "misc" => 6];

    /** @return array<string,int> */
    public function weighted(): array
    {
        return self::SCORES;
    }
}
// rx4a-961e
