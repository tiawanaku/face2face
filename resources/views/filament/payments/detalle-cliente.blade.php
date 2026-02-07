<div class="space-y-4">

    <h2 class="text-lg font-bold">
        {{ $loan->client->nombre }} (CI: {{ $loan->client->ci }})
    </h2>

    <hr>

    <h3 class="font-semibold">Pagos realizados</h3>
    <ul class="list-disc ml-5">
        @foreach ($loan->payments->where('estado','pagado') as $pago)
            <li>{{ $pago->fecha_pago }} – {{ $pago->monto }} Bs</li>
        @endforeach
    </ul>

    <h3 class="font-semibold mt-4">Pagos pendientes / mora</h3>
    <ul class="list-disc ml-5">
        @foreach ($loan->payments->whereIn('estado',['pendiente','mora']) as $pago)
            <li>
                {{ $pago->fecha_pago }} – {{ $pago->monto }} Bs
                @if($pago->estado === 'mora')
                    <span class="text-red-600 font-bold">(MORA)</span>
                @endif
            </li>
        @endforeach
    </ul>

    <hr>

    <p class="font-bold text-red-600">
        Días en mora: {{ $loan->payments->where('estado','mora')->count() }}
    </p>

</div>
