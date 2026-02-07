<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PaymentResource\Pages;
use App\Models\Payment;
use App\Models\CapitalMovement;
use Barryvdh\DomPDF\Facade\Pdf;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\Layout\Grid;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class PaymentResource extends Resource
{
    protected static ?string $model = Payment::class;
    protected static ?string $navigationIcon = 'heroicon-o-banknotes';

    public static function table(Table $table): Table
    {
        return $table

            /* =====================================================
             * AGRUPAR PAYMENTS POR PRÉSTAMO
             * (1 CARD = 1 CLIENTE)
             * ===================================================== */
            ->modifyQueryUsing(function (Builder $query) {

                $query->whereIn('id', function ($sub) {
                    $sub->select(DB::raw('MIN(p.id)'))
                        ->from('payments as p')
                        ->join('loans as l', 'l.id', '=', 'p.loan_id')
                        ->where('l.estado', 'activo') // 👈 SOLO ACTIVOS
                        ->groupBy('p.loan_id');
                });

                // 🔍 Buscador por CI
                if (request()->filled('tableSearch')) {
                    $search = request('tableSearch');

                    $query->whereHas('loan.client', function ($q) use ($search) {
                        $q->where('ci', 'like', "%{$search}%");
                    });
                }
            })

            /* =====================================================
             * CARDS (CLIENTE)
             * ===================================================== */
            ->columns([
                Grid::make(3)->schema([
                    Stack::make([

                        TextColumn::make('loan.client.nombre')
                            ->label('Cliente')
                            ->weight('bold'),

                        TextColumn::make('loan.client.ci')
                            ->label('CI'),

                        TextColumn::make('loan.estado')
                            ->badge()
                            ->color(
                                fn($state) =>
                                $state === 'activo'
                                ? 'success'
                                : ($state === 'en_mora' ? 'danger' : 'gray')
                            ),

                        TextColumn::make('resumen')
                            ->label('Resumen')
                            ->getStateUsing(function (Payment $record) {

                                $loanId = $record->loan_id;

                                return sprintf(
                                    'Pagados: %d | Pendientes: %d | Mora: %d',
                                    Payment::where('loan_id', $loanId)->where('estado', 'pagado')->count(),
                                    Payment::where('loan_id', $loanId)->where('estado', 'pendiente')->count(),
                                    Payment::where('loan_id', $loanId)->where('estado', 'mora')->count()
                                );
                            }),
                    ]),
                ]),
            ])

            /* =====================================================
             * ACCIONES
             * ===================================================== */
            ->actions([

                /* ---------------- DETALLE ---------------- */
                Tables\Actions\Action::make('Detalle')
                    ->modalHeading('Detalle del Cliente')
                    ->modalContent(
                        fn(Payment $record) =>
                        view('filament.payments.detalle-cliente', [
                            'loan' => $record->loan,
                        ])
                    ),

                /* ---------------- COBRAR + GENERAR PDF ---------------- */
                Tables\Actions\Action::make('Cobrar')
                    ->color('success')
                    ->requiresConfirmation()
                    ->action(function (Payment $record) {

                        $loan = $record->loan;

                        // 1️⃣ Tomar la cuota pendiente más antigua
                        $pago = Payment::where('loan_id', $loan->id)
                            ->where('estado', 'pendiente')
                            ->orderBy('fecha_pago')
                            ->first();

                        if (!$pago) {
                            return;
                        }

                        // 2️⃣ Marcar como pagado
                        $pago->update(['estado' => 'pagado']);

                        // 3️⃣ Registrar ingreso de capital
                        CapitalMovement::create([
                            'tipo' => 'ingreso',
                            'monto' => $pago->monto,
                            'descripcion' => "Pago préstamo #{$loan->id}",
                        ]);

                        // 4️⃣ Datos planos para el PDF
                        $data = [
                            'cliente' => $loan->client->nombre,
                            'ci' => $loan->client->ci,
                            'prestamo' => $loan->id,
                            'cuota' => Payment::where('loan_id', $loan->id)
                                ->where('estado', 'pagado')
                                ->count(),
                            'fechaPago' => Carbon::parse($pago->fecha_pago)->format('d/m/Y'),
                            'monto' => number_format($pago->monto, 2),
                            'emitido' => now()->format('d/m/Y H:i'),
                            'codigo' => strtoupper(
                                'F2F-' . $loan->id . '-' . $pago->id . '-' . substr(md5($pago->id . now()), 0, 6)
                            ),
                        ];

                        // 5️⃣ Generar PDF
                        $pdf = Pdf::loadView('recibos.pago', $data);

                        $fileName = "recibo_prestamo_{$loan->id}_cuota_{$pago->id}.pdf";

                        Storage::disk('public')->put(
                            "recibos/{$fileName}",
                            $pdf->output()
                        );

                        // 6️⃣ Guardar ruta del recibo
                        $pago->update([
                            'recibo_pdf' => "recibos/{$fileName}",
                        ]);

                        // 7️⃣ Verificar si el préstamo terminó
                        $pendientes = Payment::where('loan_id', $loan->id)
                            ->where('estado', 'pendiente')
                            ->count();

                        if ($pendientes === 0) {
                            $loan->update([
                                'estado' => 'finalizado',
                            ]);
                        }
                    }),

                /* ---------------- 📁 RECIBOS (MODAL) ---------------- */
                Tables\Actions\Action::make('Recibos')
                    ->icon('heroicon-o-folder-open')
                    ->color('info')
                    ->modalHeading('Recibos del Cliente')
                    ->modalWidth('lg')
                    ->modalContent(function (Payment $record) {

                        $loanId = $record->loan_id;

                        $recibos = Payment::query()
                            ->where('loan_id', $loanId)
                            ->whereNotNull('recibo_pdf')
                            ->orderBy('fecha_pago')
                            ->get();

                        return view('filament.payments.modal-recibos', [
                            'loan' => $record->loan, // solo datos visibles
                            'recibos' => $recibos,
                        ]);
                    }),
            ])

            ->paginated([10]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPayments::route('/'),
        ];
    }
}
