<?php

namespace App\Utils;

class SemesterUtil
{
    public function isValidSemester(string $semester): bool
    {
        $format = "/^(Even Semester \d{4}\/\d{4}$|Odd Semester \d{4}\/\d{4}$|Short Semester \d{4})$/";
        $matches = preg_match($format, $semester);
        if ($matches)
            return true;
        return false;
    }
}
