<div class="space-y-4">

    <h2 class="text-lg font-bold">
        {{ $loan->client->nombre }} (CI: {{ $loan->client->ci }})
    </h2>

    <p class="text-sm text-gray-600">
        Préstamo #{{ $loan->id }}
    </p>

    <hr>

    @if($recibos->isEmpty())
        <p class="text-gray-500">No existen recibos generados.</p>
    @else
        <table class="w-full text-sm border">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-2 border">#</th>
                    <th class="p-2 border">Fecha</th>
                    <th class="p-2 border">Monto</th>
                    <th class="p-2 border text-center">Acción</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($recibos as $index => $pago)
                    <tr>
                        <td class="p-2 border">
                            Cuota {{ $index + 1 }}
                        </td>
                        <td class="p-2 border">
                            {{ \Carbon\Carbon::parse($pago->fecha_pago)->format('d/m/Y') }}
                        </td>
                        <td class="p-2 border">
                            {{ number_format($pago->monto, 2) }} Bs
                        </td>
                        <td class="p-2 border text-center">
                            <a
                                href="{{ asset('storage/' . $pago->recibo_pdf) }}"
                                target="_blank"
                                class="text-blue-600 hover:underline font-semibold"
                            >
                                Descargar
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

</div>
