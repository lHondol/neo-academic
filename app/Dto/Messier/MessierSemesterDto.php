<?php

namespace App\Dto\Messier;

class MessierSemesterDto
{
    public function __construct(
        public string $messier_id,
        public string $description,
    ) {
    }
}
