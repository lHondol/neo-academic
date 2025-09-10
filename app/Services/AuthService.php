<?php

namespace App\Services;

use App\Dto\LoginDto;
use App\Facades\AssistantUtilFacade;
use App\Facades\PasswordUtilFacade;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class AuthService
{
    public function __construct(
        private MessierService $messierService,
        private UserService $userService,
        private GenerationService $generationService,
    ) {
    }

    public function signIn(string $username, string $password): \Illuminate\Database\Eloquent\Model|\App\Models\User|\Illuminate\Contracts\Auth\Authenticatable|null
    {
        $username = Str::upper($username);
        $user = Auth::attempt([
            "username" => $username,
            "password" => $password
        ]) ? Auth::user() : null;

        // If user not exists or wrong credentials, will check the messier account
        if (empty($user)) {
            try {
                $messierAssistant = $this->messierService->logOn(
                    username: $username,
                    password: $password
                );
            } catch (\Exception $exception) {
                throw $exception;
            }

            if (!empty($messierAssistant)) {
                $this->generationService->updateOrCreate(
                    search: ["code" => $messierAssistant->generation_code],
                    values: ["code" => $messierAssistant->generation_code],
                );

                $user = $this->userService->findByBinusianId(
                    binusianId: $messierAssistant->binusian_id
                );

                if (
                    empty($user) ||
                    (
                        !AssistantUtilFacade::isFullTime($user->username ?? "") &&
                        !AssistantUtilFacade::isPartTime($messierAssistant->username ?? "")
                    )
                ) {
                    $messierAssistant->password = PasswordUtilFacade::hashPassword($password);

                    $user = $this->userService->updateOrCreate(
                        search: ["binusian_id" => $messierAssistant->binusian_id],
                        values: (array) $messierAssistant
                    );

                    $user->assignRole("Assistant");
                }
            }
        }

        if (!empty($user)) {
            Auth::login($user);
            return $user;
        }

        return null;
    }

    public function signOut(): void
    {
        Auth::logout();
    }
}
