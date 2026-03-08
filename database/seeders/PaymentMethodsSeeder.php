<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\PaymentMethod;

class PaymentMethodsSeeder extends Seeder
{
    public function run(): void
    {
        // Para todos los usuarios con rol cliente (si usas spatie)
        $clientes = User::whereHas('roles', fn($q) => $q->where('name', 'cliente'))->get();

        foreach ($clientes as $u) {
            $hasCash = PaymentMethod::where('user_id', $u->id)
                ->where('type', 'cash_pickup')
                ->exists();

            if (!$hasCash) {
                PaymentMethod::create([
                    'user_id' => $u->id,
                    'type' => 'cash_pickup',
                    'label' => 'Efectivo al recoger',
                    'is_default' => true,  // por defecto
                    'active' => true,
                ]);
            }
        }
    }
}
