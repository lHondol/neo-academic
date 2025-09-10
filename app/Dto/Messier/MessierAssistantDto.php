<?php

namespace App\Dto\Messier;

class MessierAssistantDto
{
    public function __construct(
        public string $binusian_id,
        public string $major,
        public string $name,
        public string $messier_id,
        public string $picture_id,
        public string $username,
        public string|null $generation_code,
        public bool $is_active,
    ) {

    }
}
