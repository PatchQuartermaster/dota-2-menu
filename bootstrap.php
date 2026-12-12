<?php
declare(strict_types=1);

final class Cfg_Dota
{
    public const BUILD = 'qc45-06d801';
    private const SCORES = ["core" => 3, "utils" => 6, "misc" => 2];

    /** @return array<string,int> */
    public function scores(): array
    {
        return self::SCORES;
    }
}
// vfet-0cfc
