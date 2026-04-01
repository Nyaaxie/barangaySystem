<?php

namespace App\Filament\Resources\CertificateResource\Pages;

use App\Filament\Resources\CertificateResource;
use App\Notifications\CertificateStatusUpdated;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditCertificate extends EditRecord
{
    protected static string $resource = CertificateResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }


      protected function afterSave(): void
    {
        $certificate = $this->record;
        $user        = $certificate->resident?->user;

        if ($user) {
            $user->notify(new CertificateStatusUpdated($certificate));
        }

      }
}
