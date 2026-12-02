<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Carritos Abandonados') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- FICHAS ANALÍTICAS RÁPIDAS --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl p-6 border border-gray-100 flex items-center">
                    <div class="p-3 rounded-full bg-amber-50 text-amber-600 mr-4">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 0a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Carritos Abandonados</p>
                        <p class="text-3xl font-bold text-gray-950">{{ number_format($cards['total_abandoned']) }}</p>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl p-6 border border-gray-100 flex items-center">
                    <div class="p-3 rounded-full bg-emerald-50 text-emerald-600 mr-4">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Capital Recuperable Estimado</p>
                        <p class="text-3xl font-bold text-emerald-600">${{ number_format($cards['total_value'], 2) }}</p>
                    </div>
                </div>

                {{-- NUEVA CARD: Contacto capturado --}}
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl p-6 border border-gray-100 flex items-center">
                    <div class="p-3 rounded-full bg-indigo-50 text-indigo-600 mr-4">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Con Contacto Capturado</p>
                        <p class="text-3xl font-bold text-indigo-600">
                            {{ number_format($cards['total_with_contact'] ?? 0) }}
                            <span class="text-sm font-medium text-gray-400">
                                / {{ number_format($cards['total_abandoned']) }}
                            </span>
                        </p>
                        @if(($cards['total_abandoned'] ?? 0) > 0)
                            <p class="text-xs text-gray-400 mt-1">
                                {{ round((($cards['total_with_contact'] ?? 0) / $cards['total_abandoned']) * 100) }}% recuperables por email/WhatsApp
                            </p>
                        @endif
                    </div>
                </div>
            </div>

            {{-- BUSCADOR --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <form method="GET" action="{{ route('admin.carts.index') }}" class="flex flex-wrap items-end gap-4">
                        <div class="flex-1 min-w-[300px]">
                            <label class="block text-xs font-semibold text-gray-600 uppercase mb-1">Buscar por Cliente, Email o ID Sesión</label>
                            <input type="text" name="search" value="{{ request('search') }}"
                                   placeholder="Ej: Juan Pérez, info@correo.com, etc..."
                                   class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                        </div>
                        <div class="flex gap-2">
                            <button type="submit" class="bg-gray-800 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded text-sm h-[42px]">
                                Buscar
                            </button>
                            <a href="{{ route('admin.carts.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded text-sm h-[42px] flex items-center">
                                Limpiar
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            {{-- TABLA DE REGISTROS --}}
            <div class="bg-white overflow-hidden shadow-lg sm:rounded-xl border border-gray-200">
                <div class="p-6">
                    @if($carts->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Cliente / Contacto</th>
                                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Artículos</th>
                                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Estado</th>
                                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Última Actividad</th>
                                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($carts as $cart)
                                        <tr class="hover:bg-gray-50 transition duration-150 ease-in-out">
                                            {{-- Identidad + Contacto --}}
                                            <td class="px-6 py-4">
                                                @if($cart->user)
                                                    <div class="text-sm font-semibold text-gray-900">{{ $cart->user->name }}</div>
                                                    <div class="text-xs text-indigo-600">{{ $cart->user->email }}</div>
                                                @elseif($cart->hasContact())
                                                    <div class="text-sm font-semibold text-gray-900">{{ $cart->name ?? 'Invitado' }}</div>
                                                @else
                                                    <div class="text-sm font-medium text-gray-500 italic">Usuario Invitado</div>
                                                @endif

                                                {{-- Email / Teléfono capturados --}}
                                                <div class="mt-1 space-y-0.5">
                                                    @if($cart->email)
                                                        <div class="text-xs text-gray-600 flex items-center gap-1">
                                                            <svg class="w-3 h-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                                            </svg>
                                                            {{ $cart->email }}
                                                        </div>
                                                    @endif
                                                    @if($cart->phone)
                                                        <div class="text-xs text-gray-600 flex items-center gap-1">
                                                            <svg class="w-3 h-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                                            </svg>
                                                            {{ $cart->phone }}
                                                        </div>
                                                    @endif
                                                    @if(! $cart->email && ! $cart->phone)
                                                        <span class="inline-flex items-center gap-1 text-[11px] font-semibold text-rose-600 bg-rose-50 px-2 py-0.5 rounded">
                                                            ⚠ Sin contacto
                                                        </span>
                                                    @endif
                                                </div>

                                                @if(! $cart->user)
                                                    <div class="text-[10px] font-mono text-gray-300 truncate w-40 mt-1" title="{{ $cart->session_id }}">
                                                        Sess: {{ Str::limit($cart->session_id, 12) }}
                                                    </div>
                                                @endif
                                            </td>

                                            {{-- Cantidad de Items --}}
                                            <td class="px-6 py-4 text-center whitespace-nowrap">
                                                <span class="px-2.5 py-1 text-xs font-bold rounded-full bg-gray-100 text-gray-800">
                                                    {{ $cart->items->sum('quantity') }} prod.
                                                </span>
                                            </td>

                                            {{-- Monto Acumulado --}}
                                            <td class="px-6 py-4 text-right whitespace-nowrap text-sm font-bold text-gray-900">
                                                ${{ number_format($cart->total_amount, 2) }}
                                            </td>

                                            {{-- Estado --}}
                                            <td class="px-6 py-4 text-center whitespace-nowrap">
                                                @php
                                                    $statusClasses = [
                                                        'active'    => 'bg-blue-50 text-blue-700 border-blue-200',
                                                        'abandoned' => 'bg-amber-50 text-amber-700 border-amber-200',
                                                        'converted' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                                    ];
                                                    $statusLabels = [
                                                        'active'    => 'Activo',
                                                        'abandoned' => 'Abandonado',
                                                        'converted' => 'Convertido',
                                                    ];
                                                    $status = $cart->status ?? 'active';
                                                @endphp
                                                <span class="inline-flex items-center px-2.5 py-1 text-[11px] font-bold rounded-full border {{ $statusClasses[$status] ?? 'bg-gray-50 text-gray-700 border-gray-200' }}">
                                                    {{ $statusLabels[$status] ?? ucfirst($status) }}
                                                </span>
                                                @if($cart->contact_captured_at)
                                                    <div class="text-[10px] text-emerald-600 font-medium mt-1">✓ Contacto capturado</div>
                                                @endif
                                            </td>

                                            {{-- Última actividad (last_activity_at) --}}
                                            <td class="px-6 py-4 text-right whitespace-nowrap text-sm text-gray-500">
                                                @php $lastActivity = $cart->last_activity_at ?? $cart->updated_at; @endphp
                                                {{ $lastActivity->diffForHumans() }}
                                                <span class="block text-xs text-gray-400">({{ $lastActivity->format('d/m/Y H:i') }})</span>
                                            </td>

                                            {{-- Acciones --}}
                                            <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                                                <div class="inline-flex items-center gap-1.5">
                                                    {{-- Botón WhatsApp si hay teléfono --}}
                                                    @if($cart->phone)
                                                        @php
                                                            $waMessage = "Hola" . ($cart->name ? ' ' . explode(' ', $cart->name)[0] : '') . ", vimos que dejaste " .
                                                                $cart->items->sum('quantity') . " producto(s) por $" . number_format($cart->total_amount, 2) .
                                                                " en tu carrito. ¿Te ayudamos a finalizar tu compra? 🛒";
                                                        @endphp
                                                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $cart->phone) }}?text={{ urlencode($waMessage) }}"
                                                        target="_blank" rel="noopener"
                                                        title="Contactar por WhatsApp"
                                                        class="inline-flex items-center text-emerald-600 hover:text-emerald-900 bg-emerald-50 hover:bg-emerald-100 px-2.5 py-1.5 rounded-lg transition text-xs font-semibold">
                                                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24">
                                                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
                                                            </svg>
                                                        </a>
                                                    @endif
                                                    {{-- Botón email si hay email --}}
                                                    @if($cart->email)
                                                        <a href="mailto:{{ $cart->email }}?subject={{ urlencode('Tu carrito te espera en la tienda') }}"
                                                        title="Enviar email"
                                                        class="inline-flex items-center text-indigo-600 hover:text-indigo-900 bg-indigo-50 hover:bg-indigo-100 px-2.5 py-1.5 rounded-lg transition text-xs font-semibold">
                                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                                            </svg>
                                                        </a>
                                                    @endif
                                                    {{-- Ver detalle --}}
                                                    <a href="{{ route('admin.carts.show', $cart->id) }}"
                                                    class="inline-flex items-center text-gray-600 hover:text-gray-900 bg-gray-100 hover:bg-gray-200 px-2.5 py-1.5 rounded-lg transition text-xs font-semibold">
                                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                                        </svg>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-4">
                            {{ $carts->appends(request()->query())->links() }}
                        </div>
                    @else
                        <div class="text-center py-8 text-gray-500">
                            No se encontraron carritos abandonados con productos en el sistema.
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>
</x-app-layout>