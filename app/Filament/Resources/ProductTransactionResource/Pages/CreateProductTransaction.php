<?php

namespace App\Filament\Resources\ProductTransactionResource\Pages;

use App\Filament\Resources\ProductTransactionResource;
use Filament\Resources\Pages\CreateRecord;
use App\Models\PromoCode;
use App\Models\Produk;
use Illuminate\Support\Facades\DB;
use Filament\Notifications\Notification;

class CreateProductTransaction extends CreateRecord
{
    protected static string $resource = ProductTransactionResource::class;



    protected function mutateFormDataBeforeCreate(array $data): array
    {
        //ambil data produk
        DB::beginTransaction();
        $produk = Produk::lockForUpdate()->find($data['produk_id']);
        //jika tidak ada produk tidak ada akan muncul notif
        if (! $produk) {
            DB::rollBack();
            Notification::make()->title('Produk tidak ditemukan')->danger()->send();
            $this->halt();
        }
        //jika stock produk kurang akan muncul warning stock tidak cukup
        if ($produk->stock < $data['quantity']) {
            DB::rollBack();
            Notification::make()
                ->title('Stok tidak mencukupi')
                ->body('Stok tersedia: ' . $produk->stock)
                ->danger()
                ->send();
            $this->halt();
        }
        //generate unique id dari model product transaction
        $data['booking_trx_id'] = (new \App\Models\ProductTransaction)
            ->generateUniqueTrxId();
        //menghitung harga produk berdasarkan berapa banyak produk yang di input
        $subTotal = $produk->price * $data['quantity'];
        $grandTotal = $subTotal;

        //mengecek data promo code 
        if (! empty($data['promo_code_id'])) {
            $promo = \App\Models\PromoCode::find($data['promo_code_id']);
            if (! $promo) {
                DB::rollBack();
                Notification::make()
                    ->title('Promo tidak ditemukan')
                    ->danger()
                    ->send();
                $this->halt();
            }

        //menghitung total harga dengan mengurangi sesuai kode promo
            $grandTotal -= (int) $promo->discount_amount;
        //if agar harga tidak minus setelah dikurangi promo
            if ($grandTotal < 0) {
                $grandTotal = 0;
            }

        }

        //get data dan return data
        $data['sub_total_amount'] = $subTotal;
        $data['grand_total_amount'] = $grandTotal;

        return $data;
    }

    //membuat function untuk mengurangi stock
    protected function afterCreate(): void
    {
        //get produk id dan melakukan pengurangan sesuai stock yang dimasukan
        Produk::where('id', $this->record->produk_id)
            ->decrement('stock', $this->record->quantity);

        DB::commit();
    }

}