<?php

namespace App\Http\Controllers;

use App\Facades\ResponseHelperFacade;
use App\Http\Requests\PaginationFilterSortQueryParamRequest;
use App\Services\UserService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class UserController extends Controller
{
    public function __construct(
        private UserService $userService
    ) {
    }

    public function getAll(PaginationFilterSortQueryParamRequest $request)
    {
        $queryParams = $this->getQueryParams($request);

        $users = $this->userService->getAll(
            columns: [
                "id",
                "major",
                "name",
                "picture_id",
                "username",
                "generation_code",
                "is_active",
                "campus",
            ],
            queryParams: $queryParams
        );

        return ResponseHelperFacade::success(
            data: $users,
            message: "",
            status: Response::HTTP_OK
        );
    }

    public function getUsersSimpleProfile(PaginationFilterSortQueryParamRequest $request)
    {
        $queryParams = $this->getQueryParams($request);

        $users = $this->userService->getAll(
            columns: [
                "name",
                "username",
                "generation_code",
                "campus",
                "email"
            ],
            queryParams: $queryParams
        );

        return ResponseHelperFacade::success(
            data: $users,
            message: "",
            status: Response::HTTP_OK
        );
    }

    public function fetchFromMessier()
    {
        $this->userService->fetchFromMessier();
        return ResponseHelperFacade::success(
            data: [],
            message: "Job running: fetching user from messier.",
            status: Response::HTTP_OK
        );
    }

    public function getMe()
    {
        $user = $this->userService->getMe();

        $data = [
            "name" => $user->name,
            "username" => $user->username,
            "generation_code" => $user->generation_code,
            "campus" => $user->campus,
            "email" => $user->email
        ];

        return ResponseHelperFacade::success(
            data: $data,
            message: "",
            status: Response::HTTP_OK
        );
    }
}
