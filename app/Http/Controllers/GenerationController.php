<?php

namespace App\Http\Controllers;

use App\Facades\ResponseHelperFacade;
use App\Services\GenerationService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class GenerationController extends Controller
{
    public function __construct(
        private GenerationService $generationService,
    ) {
    }

    public function getAll()
    {
        $generation = $this->generationService->getAll();

        return ResponseHelperFacade::success(
            data: $generation,
            message: "",
            status: Response::HTTP_OK
        );
    }

    public function getAllWithUsers(Request $request)
    {
        $generationCode = $request->route("code");

        $generation = $this->generationService->getAllWithUsers($generationCode);

        return ResponseHelperFacade::success(
            data: $generation,
            message: "",
            status: Response::HTTP_OK
        );
    }
}
