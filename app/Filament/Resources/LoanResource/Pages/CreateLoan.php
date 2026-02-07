<?php

namespace App\Filament\Resources\LoanResource\Pages;

use App\Filament\Resources\LoanResource;
use App\Models\CapitalMovement;
use App\Models\Loan;
use App\Models\Payment;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\DB;

class CreateLoan extends CreateRecord
{
    protected static string $resource = LoanResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        /**
         * ======================================
         * 1️⃣ VALIDAR CAPITAL DISPONIBLE
         * ======================================
         */
        $capitalDisponible = CapitalMovement::sum(
            DB::raw("CASE WHEN tipo = 'ingreso' THEN monto ELSE -monto END")
        );

        if ($capitalDisponible < 1000) {
            Notification::make()
                ->title('Capital insuficiente')
                ->body('No hay capital disponible para otorgar este préstamo.')
                ->danger()
                ->send();

            $this->halt();
        }

        /**
         * ======================================
         * 2️⃣ VALIDAR UN SOLO PRÉSTAMO ACTIVO
         * ======================================
         */
        $prestamoActivo = Loan::where('client_id', $data['client_id'])
            ->where('estado', 'activo')
            ->exists();

        if ($prestamoActivo) {
            Notification::make()
                ->title('Préstamo existente')
                ->body('Este cliente ya tiene un préstamo activo.')
                ->danger()
                ->send();

            $this->halt();
        }

        /**
         * ======================================
         * 3️⃣ FORZAR DATOS DEL PRÉSTAMO
         * ======================================
         */
        $data['monto'] = 1000;
        $data['interes'] = 5;
        $data['total_pagar'] = 1050;
        $data['estado'] = 'activo';

        return $data;
    }

    protected function afterCreate(): void
    {
        $loan = $this->record;

        /**
         * ======================================
         * 4️⃣ REGISTRAR EGRESO DE CAPITAL
         * ======================================
         */
        CapitalMovement::create([
            'tipo' => 'egreso',
            'monto' => 1000,
            'descripcion' => "Préstamo cliente {$loan->client_id}",
        ]);

        /**
         * ======================================
         * 5️⃣ GENERAR 30 PAGOS DIARIOS
         * ======================================
         */
        for ($i = 1; $i <= 30; $i++) {
            Payment::create([
                'loan_id' => $loan->id,
                'monto' => 35,
                'fecha_pago' => now()->addDays($i),
                'estado' => 'pendiente',
            ]);
        }
    }
}
