<?php

namespace App\Dto\Messier;

class MessierCourseOutlineDto
{
    public function __construct(
        public string|null $session,
        public string|null $title,
        public array|null $sub_topics,
    ) {
    }
}
