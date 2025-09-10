<?php

namespace App\Utils;

class ArrayWrapperUtil
{
    public function wrapWithArray(mixed $wrapee): array
    {
        if (!is_array($wrapee))
            return [$wrapee];
        return $wrapee;
    }
}
