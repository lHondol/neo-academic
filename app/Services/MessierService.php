<?php

namespace App\Services;

use App\Dto\Messier\MessierAssistantDto;
use App\Dto\Messier\MessierCourseDto;
use App\Dto\Messier\MessierCourseOutlineDto;
use App\Dto\Messier\MessierSemesterDto;
use App\Facades\ArrayWrapperUtilFacade;
use App\Facades\AssistantUtilFacade;
use App\Facades\SemesterUtilFacade;
use Illuminate\Support\Str;
use SoapClient;
use SoapFault;

class MessierService
{
    private ?SoapClient $client = null;

    /**
     * @throws SoapFault
     */
    public function __construct(){}

    private function getClient(): SoapClient
    {
        if ($this->client === null) {
            try {
                $this->client = new SoapClient(config('services.messier.wsdl'));
            } catch (SoapFault $exception) {
                throw new \RuntimeException('Failed to initialize Messier SOAP client');
            }
        }
        return $this->client;
    }

    public function getSemesters(): array
    {
        $semesters = $this->getClient()->GetSemesters()
            ->GetSemestersResult
            ->ClientSemester;

        return collect($semesters)->filter(function ($semester) {
            return SemesterUtilFacade::isValidSemester($semester->Description);
        })->map(function ($semester) {
            return new MessierSemesterDto(
                messier_id: $semester->SemesterId,
                description: $semester->Description,
            );
        })->toArray();
    }

    public function getAssistants(): array
    {
        $assistants = $this->getClient()->GetAllSoftwareAssistants()
            ->GetAllSoftwareAssistantsResult
            ->KeyValueOfstringArrayOfClientNameMappingDbCRvb9D;

        $activeAssistants = collect($assistants[0]->Value->ClientNameMapping)->filter(function ($assistant) {
            return AssistantUtilFacade::isFullTime($assistant->Username) ||
                AssistantUtilFacade::isPartTime($assistant->Username);
        })->map(function ($assistant) {
            return new MessierAssistantDto(
                binusian_id: $assistant->BinusianId,
                major: $assistant->Major,
                name: $assistant->Name,
                messier_id: $assistant->UserId,
                picture_id: $assistant->PictureId,
                username: $assistant->Username,
                generation_code: AssistantUtilFacade::getGeneration($assistant->Username),
                is_active: true,
            );
        });

        $inactiveAssistants = collect($assistants[1]->Value->ClientNameMapping)->filter(function ($assistant) {
            return AssistantUtilFacade::isFullTime($assistant->Username) ||
                AssistantUtilFacade::isPartTime($assistant->Username);
        })->map(function ($assistant) {
            return new MessierAssistantDto(
                binusian_id: $assistant->BinusianId,
                major: $assistant->Major,
                name: $assistant->Name,
                messier_id: $assistant->UserId,
                picture_id: $assistant->PictureId,
                username: $assistant->Username,
                generation_code: AssistantUtilFacade::getGeneration($assistant->Username),
                is_active: false,
            );
        });

        return $activeAssistants->merge($inactiveAssistants)->toArray();
    }

    private function createMessierPassword(string $username, string $password)
    {
        $usernameAsUtf = mb_convert_encoding($username, 'UTF-8');
        $passwordAsUtf = mb_convert_encoding($password, 'UTF-16LE');
        $salt = hash_hmac('sha1', $usernameAsUtf, $usernameAsUtf, true);

        $aesKeyLength = 32;
        $aesIVLength = 16;

        $pbkdfResult = hash_pbkdf2('sha1', $usernameAsUtf, $salt, 10, $aesKeyLength + $aesIVLength, true);
        $key = substr($pbkdfResult, 0, 32);
        $iv = substr($pbkdfResult, 32);

        $cipher = "AES-256-CBC";
        $options = 0;

        $encryptedPassword = openssl_encrypt($passwordAsUtf, $cipher, $key, $options, $iv);

        if ($encryptedPassword === false) {
            return null;
        }

        return $encryptedPassword;
    }

    public function logOn(string $username, string $password): MessierAssistantDto|null
    {
        $username = Str::lower($username);
        $encryptedPassword = $this->createMessierPassword($username, $password);

        $assistant = $this->getClient()->LogOnQualification([
            "userName" => $username,
            "password" => $encryptedPassword,
        ])->LogOnQualificationResult;

        if (empty($assistant))
            return null;

        return new MessierAssistantDto(
            binusian_id: $assistant->BinusianId,
            major: $assistant->Major,
            name: ucwords(strtolower($assistant->Name)),
            messier_id: $assistant->UserId,
            picture_id: $assistant->PictureId,
            username: $assistant->UserName,
            generation_code: AssistantUtilFacade::getGeneration($assistant->UserName),
            is_active: true,
        );
    }

    protected function getCourseOutlineSessionSubTopics(mixed $resourceStrings): array|null
    {
        if ($resourceStrings == [])
            return null;

        // Wrap the $resourceStrings with array to prevent error when only single resourceStrings exists
        return collect(
            ArrayWrapperUtilFacade::wrapWithArray($resourceStrings)
        )->map(function ($resourceString) {
            return $resourceString?->Value;
        })->toArray();
    }

    protected function getCourseOutlineSessionTopics(array $courseOutlineSessions): array|null
    {
        if ($courseOutlineSessions == [])
            return null;

        return collect(
            ArrayWrapperUtilFacade::wrapWithArray($courseOutlineSessions)
        )->map(function ($courseOutlineSession) {
            return new MessierCourseOutlineDto(
                session: $courseOutlineSession?->Session,
                title: $courseOutlineSession?->Topics,
                sub_topics: $this->getCourseOutlineSessionSubTopics(
                    $courseOutlineSession->SubTopics?->ResourceString ?? []
                )
            );
        })->toArray();
    }

    public function getCourseOutlines(array $courseCodes)
    {
        $courseOutlines = $this->getClient()->GetCourseOutlineDetailsByCourseCodes([
            "courseCodes" => $courseCodes
        ])->GetCourseOutlineDetailsByCourseCodesResult
            ->KeyValueOfstringCourseOutlineDetailDbCRvb9D;

        // Wrap the courses with array to prevent error when only single course exists
        return collect(
            ArrayWrapperUtilFacade::wrapWithArray($courseOutlines)
        )->mapWithKeys(function ($courseOutline) {
            return [
                $courseOutline->Key => new MessierCourseDto(
                    messier_id: $courseOutline->Value?->Id,
                    credit: $courseOutline->Value?->CourseCreditUnit,
                    effective_date: $courseOutline->Value?->EffectiveDate,
                    topic: $this->getCourseOutlineSessionTopics(
                        $courseOutline->Value?->Laboratory?->CourseOutlineSession ?? []
                    )
                )
            ];
        });
    }
}
