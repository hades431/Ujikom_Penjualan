<?php
namespace App\Filament\Resources\Action;

use Filament\Tables\Actions\Action;



class PdfAction extends Action
{
    public static function make(?string $name = "pdf"): static
    {
        return parent::make($name) 
            ->label('Generate PDF')
            ->color('primary')
            ->url(fn($record)=> route("cetak.print", $record->id))
            ->openUrlInNewTab();
    }
}