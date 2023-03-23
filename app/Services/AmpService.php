<?php

declare(strict_types=1);

namespace App\Services;

use App\Exceptions\AmpException;
use App\Models\AbstractUser;
use App\Models\HasAmpCode;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use MinVWS\Logging\Laravel\Events\Logging\AmpUploadEvent;
use MinVWS\Logging\Laravel\LogService;

class AmpService
{
    protected SftpUploadService $sftpUpload;
    protected CsvService $csvService;
    protected LogService $logService;
    protected string $ampCodePrefix;

    public function __construct(
        SftpUploadService $sftpUpload,
        CsvService $csvService,
        LogService $logService,
        string $ampCodePrefix
    ) {
        $this->sftpUpload = $sftpUpload;
        $this->csvService = $csvService;
        $this->logService = $logService;
        $this->ampCodePrefix = $ampCodePrefix;
    }

    public function canSend(AbstractUser $user): bool
    {
        return (
            $user instanceof HasAmpCode &&          // We must have an ampcode property
            $this->sftpUpload->isEnabled() &&       // SFTP upload should be enabled/configured
            $user->hasAddress()                     // User should have an address
        );
    }

    public function send(AbstractUser $user): void
    {
        // Create and upload CSV file to AMP
        try {
            $user->forceFill([
                'downloaded_at' => null,
                'ampcode' => AmpCode::generate($this->ampCodePrefix),
            ]);
            $user->save();

            $csvContent = $this->csvService->generate($user);
            $result = $this->sftpUpload->uploadFile($user->ampcode . ".csv", $csvContent);
            $this->logEvent($user, $result);
            if (!$result) {
                throw AmpException::uploadFailure("Upload failed");
            }
        } catch (\Exception $e) {
            $this->logEvent($user, false, $e);
            if ($e instanceof AmpException) {
                // If it's already an AMP exception, just rethrow it. Otherwise, we might end up with
                // double message texts.
                throw $e;
            }
            throw AmpException::uploadFailure($e->getMessage());
        }
    }

    protected function logEvent(AbstractUser $user, bool $result, \Throwable $e = null): void
    {
        $data = [
            'user_id' => $user->id,
            'success' => $result,
            'ampcode' => $user->ampcode,
            'table' => $user->getTable(),
        ];
        if (!is_null($e) && !$result) {
            $data['error_message'] = $e->getMessage();
        }

        /** @var User $loggedInUser */
        $loggedInUser = Auth::user();
        $this->logService->log((new AmpUploadEvent())
            ->asCreate()
            ->withActor($loggedInUser)
            ->withTarget($user)
            ->withSource(config('app.name'))
            ->withFailed($result, $data['error_message'] ?? '')
            ->withData($data));
    }
}
