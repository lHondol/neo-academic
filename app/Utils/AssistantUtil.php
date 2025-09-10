<?php

namespace App\Utils;

class AssistantUtil
{
    public function isPartTime(string $username): bool
    {
        $format = "/^((L[CBS]|SMG)\d{3})$/";
        $matches = preg_match($format, $username);
        if ($matches)
            return true;
        return false;
    }

    public function isFullTime(string $username): bool
    {
        if (empty($username))
            return false;
        $format = "/^([A-Z]{2}\d{2}-\d)$/";
        $matches = preg_match($format, $username);
        if ($matches)
            return true;
        return false;
    }

    public function getGeneration(string $username): string|null
    {
        if (empty($username))
            return false;
        if ($this->isPartTime($username))
            return "Part-Timer";
        else if ($this->isFullTime($username))
            return substr($username, 2);
        return null;
    }
}
