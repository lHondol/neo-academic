<?php

namespace App\Dto\Messier;

class MessierCourseDto
{
    public function __construct(
        public string|null $messier_id,
        public string|null $credit,
        public string|null $effective_date,
        public array|null $topic,
    ) {
    }
}
