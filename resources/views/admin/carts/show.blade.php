<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Detalle del Carrito #{{ $cart->id }}
            </h2>
            <a href="{{ route('admin.carts.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-bold py-2 px-4 rounded text-sm transition">
                &larr; Volver al Listado
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                
                {{-- Bloque Izquierdo: Desglose de Productos --}}
                <div class="md:col-span-2 space-y-6">
                    <div class="bg-white shadow-xl sm:rounded-xl border border-gray-200 overflow-hidden">
                        <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
                            <h3 class="font-bold text-gray-800 text-sm uppercase tracking-wider">Artículos en el Carrito</h3>
                        </div>
                        <div class="divide-y divide-gray-200">
                            @foreach($cart->items as $item)
                                <div class="p-6 flex items-center justify-between hover:bg-gray-50 transition">
                                    <div class="flex items-center space-x-4">
                                        <div class="min-w-0">
                                            <p class="text-sm font-semibold text-indigo-600 truncate">
                                                {{ $item->product->name ?? 'Producto Eliminado' }}
                                            </p>
                                            <p class="text-xs text-gray-500">ID Producto: {{ $item->product_id }}</p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-sm font-medium text-gray-900">
                                            {{ $item->quantity }} x ${{ number_format($item->product->price ?? 0, 2) }}
                                        </p>
                                        <p class="text-sm font-bold text-gray-950">
                                            Subtotal: ${{ number_format(($item->product->price ?? 0) * $item->quantity, 2) }}
                                        </p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        
                        {{-- Pie de totalizador --}}
                        <div class="p-6 bg-gray-50 border-t border-gray-200 flex justify-between items-center font-bold text-lg text-gray-900">
                            <span>Monto Total Abandonado:</span>
                            <span class="text-xl text-emerald-600">${{ number_format($cart->total_amount, 2) }}</span>
                        </div>
                    </div>
                </div>

                {{-- Bloque Derecho: Información de Cliente / Metadata --}}
                <div class="space-y-6">

                    {{-- NUEVO: Bloque de contacto --}}
                    <div class="bg-white shadow-xl sm:rounded-xl border border-gray-200 p-6">
                        <h3 class="font-bold text-gray-800 text-sm uppercase tracking-wider mb-4 border-b pb-2 flex items-center justify-between">
                            Contacto del Cliente
                            @if($cart->hasContact())
                                <span class="text-[10px] font-bold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-full">✓ Capturado</span>
                            @else
                                <span class="text-[10px] font-bold text-rose-600 bg-rose-50 px-2 py-0.5 rounded-full">⚠ Sin contacto</span>
                            @endif
                        </h3>

                        <div class="space-y-3">
                            <div>
                                <span class="block text-xs font-semibold text-gray-400 uppercase">Nombre</span>
                                <p class="text-sm font-bold text-gray-900 mt-0.5">{{ $cart->name ?? ($cart->user->name ?? 'No capturado') }}</p>
                            </div>

                            <div>
                                <span class="block text-xs font-semibold text-gray-400 uppercase">Email</span>
                                @if($cart->email)
                                    <a href="mailto:{{ $cart->email }}" class="text-sm text-indigo-600 hover:text-indigo-800 break-all mt-0.5 block">
                                        {{ $cart->email }}
                                    </a>
                                @else
                                    <p class="text-sm text-gray-400 italic mt-0.5">No capturado</p>
                                @endif
                            </div>

                            <div>
                                <span class="block text-xs font-semibold text-gray-400 uppercase">Teléfono</span>
                                @if($cart->phone)
                                    <a href="tel:{{ $cart->phone }}" class="text-sm text-indigo-600 hover:text-indigo-800 mt-0.5 block">
                                        {{ $cart->phone }}
                                    </a>
                                @else
                                    <p class="text-sm text-gray-400 italic mt-0.5">No capturado</p>
                                @endif
                            </div>

                            @if($cart->contact_captured_at)
                                <div>
                                    <span class="block text-xs font-semibold text-gray-400 uppercase">Contacto capturado el</span>
                                    <p class="text-sm text-gray-800 mt-0.5">{{ $cart->contact_captured_at->format('d/m/Y H:i') }}</p>
                                </div>
                            @endif
                        </div>

                        {{-- Acciones rápidas --}}
                        @if($cart->hasContact())
                            <div class="mt-4 pt-4 border-t border-gray-100 grid grid-cols-2 gap-2">
                                @if($cart->phone)
                                    @php
                                        $waMessage = "Hola" . ($cart->name ? ' ' . explode(' ', $cart->name)[0] : '') .
                                            ", vimos que dejaste " . $cart->items->sum('quantity') . " producto(s) por $" .
                                            number_format($cart->total_amount, 2) . " en tu carrito. ¿Te ayudamos a finalizar tu compra? 🛒";
                                    @endphp
                                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $cart->phone) }}?text={{ urlencode($waMessage) }}"
                                    target="_blank" rel="noopener"
                                    class="flex items-center justify-center gap-1.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-3 rounded-lg text-xs transition">
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
                                        </svg>
                                        WhatsApp
                                    </a>
                                @endif
                                @if($cart->email)
                                    <a href="mailto:{{ $cart->email }}?subject={{ urlencode('Tu carrito te espera - Pedido #' . $cart->id) }}&body={{ urlencode("Hola" . ($cart->name ? ' ' . explode(' ', $cart->name)[0] : '') . ",\n\nVimos que dejaste productos en tu carrito. ¿Te ayudamos a finalizar tu compra?\n\nSaludos.") }}"
                                    class="flex items-center justify-center gap-1.5 bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-3 rounded-lg text-xs transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                        </svg>
                                        Email
                                    </a>
                                @endif
                            </div>
                        @endif
                    </div>

                    {{-- Bloque existente: Vinculación / Metadata --}}
                    <div class="bg-white shadow-xl sm:rounded-xl border border-gray-200 p-6">
                        <h3 class="font-bold text-gray-800 text-sm uppercase tracking-wider mb-4 border-b pb-2">Información de Vinculación</h3>

                        <div class="space-y-4">
                            <div>
                                <span class="block text-xs font-semibold text-gray-400 uppercase">Estado del Carrito</span>
                                @php
                                    $statusClasses = [
                                        'active'    => 'bg-blue-50 text-blue-700 border-blue-200',
                                        'abandoned' => 'bg-amber-50 text-amber-700 border-amber-200',
                                        'converted' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                    ];
                                    $statusLabels = ['active' => 'Activo', 'abandoned' => 'Abandonado', 'converted' => 'Convertido'];
                                    $status = $cart->status ?? 'active';
                                @endphp
                                <span class="inline-flex items-center px-2.5 py-1 text-xs font-bold rounded-full border mt-1 {{ $statusClasses[$status] ?? 'bg-gray-50 text-gray-700 border-gray-200' }}">
                                    {{ $statusLabels[$status] ?? ucfirst($status) }}
                                </span>
                            </div>

                            <div>
                                <span class="block text-xs font-semibold text-gray-400 uppercase">Propietario</span>
                                @if($cart->user)
                                    <p class="text-sm font-bold text-gray-900 mt-0.5">{{ $cart->user->name }}</p>
                                    <p class="text-xs text-indigo-600 break-all">{{ $cart->user->email }}</p>
                                @else
                                    <p class="text-sm text-gray-500 italic mt-0.5">Usuario Anónimo</p>
                                @endif
                            </div>

                            <div>
                                <span class="block text-xs font-semibold text-gray-400 uppercase">ID de Sesión PHP/Laravel</span>
                                <p class="text-xs font-mono text-gray-600 bg-gray-50 p-2 rounded border border-gray-100 mt-1 break-all select-all">
                                    {{ $cart->session_id }}
                                </p>
                            </div>

                            <div>
                                <span class="block text-xs font-semibold text-gray-400 uppercase">Creado el</span>
                                <p class="text-sm text-gray-800 mt-0.5">{{ $cart->created_at->format('d/m/Y à las H:i:s') }}</p>
                            </div>

                            <div>
                                <span class="block text-xs font-semibold text-gray-400 uppercase">Última Actividad</span>
                                @php $lastActivity = $cart->last_activity_at ?? $cart->updated_at; @endphp
                                <p class="text-sm text-gray-800 mt-0.5">{{ $lastActivity->format('d/m/Y à las H:i:s') }}</p>
                                <p class="text-xs text-amber-600 font-medium mt-0.5">({{ $lastActivity->diffForHumans() }})</p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>