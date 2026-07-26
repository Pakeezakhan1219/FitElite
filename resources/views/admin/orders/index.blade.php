@extends('layouts.admin')

@section('title', 'Orders')
@section('page-title', 'Orders')
@section('page-subtitle', 'Track and manage customer orders.')

@section('content')

    {{-- $orders comes from Order::with('user')->latest()->get() — full collection, client-side search --}}
    <div x-data="{ search: '' }">

        <div
            class="flex items-center gap-2 bg-white border border-[var(--fe-line)] rounded-xl px-4 h-11 focus-within:ring-2 focus-within:ring-[var(--fe-emerald)] transition max-w-md mb-6">
            <svg class="w-[18px] h-[18px] text-[var(--fe-ink)]/40 shrink-0" fill="none" viewBox="0 0 24 24"
                stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z" />
            </svg>
            <input type="text" x-model="search" placeholder="Search by customer name…"
                class="bg-transparent outline-none text-sm w-full">
        </div>

        <div class="bg-white rounded-2xl border border-[var(--fe-line)] shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr
                            class="text-left text-[var(--fe-ink)]/40 font-heading text-xs uppercase tracking-wide border-b border-[var(--fe-line)]">
                            <th class="px-6 py-3 font-medium">Order</th>
                            <th class="px-6 py-3 font-medium">Customer</th>
                            <th class="px-6 py-3 font-medium">Status</th>
                            <th class="px-6 py-3 font-medium">Payment</th>
                            <th class="px-6 py-3 font-medium">Date</th>
                            <th class="px-6 py-3 font-medium text-right">Amount</th>
                            <th class="px-6 py-3 font-medium text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[var(--fe-line)]">
                        @forelse ($orders as $order)
                            @php
                                $statusStyles = [
                                    'Pending' => 'bg-amber-50 text-[var(--fe-amber)]',
                                    'Processing' => 'bg-[var(--fe-blue-100)] text-[var(--fe-blue)]',
                                    'Shipped' => 'bg-[var(--fe-blue-100)] text-[var(--fe-blue)]',
                                    'Delivered' => 'bg-[var(--fe-emerald-100)] text-[var(--fe-emerald-dk)]',
                                    'Cancelled' => 'bg-red-50 text-[var(--fe-red)]',
                                ];
                            @endphp
                            <tr x-show="search === '' || '{{ strtolower($order->user->name ?? '') }}'.includes(search.toLowerCase())"
                                class="hover:bg-[var(--fe-cloud)] transition">
                                <td class="px-6 py-4 font-heading font-medium">
                                    #FE-{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-2.5">
                                        <img src="https://ui-avatars.com/api/?name={{ urlencode($order->user->name ?? 'Guest') }}&background=E4F6ED&color=0B7A4E"
                                            class="w-8 h-8 rounded-full" alt="{{ $order->user->name ?? 'Guest' }}">
                                        <span class="text-[var(--fe-ink)]/70">{{ $order->user->name ?? 'Guest' }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <span
                                        class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-heading font-medium {{ $statusStyles[$order->status] ?? 'bg-[var(--fe-cloud)] text-[var(--fe-ink)]/60' }}">
                                        <span class="w-1.5 h-1.5 rounded-full bg-current"></span> {{ $order->status }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-[var(--fe-ink)]/70">{{ $order->payment_status ?? '—' }}</td>
                                 
                                <td class="px-6 py-4 text-[var(--fe-ink)]/50">
                                    {{ $order->created_at?->format('M d, Y') ?? '—' }}</td>
                                <td class="px-6 py-4 text-right font-heading font-semibold">
                                    Rs. {{ number_format($order->total_amount, 2) }}
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-end gap-2">
                                        {{-- Inline status update — auto-submits on change --}}
                                        <form action="{{ route('admin.orders.update', $order) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <select name="status" onchange="this.form.submit()"
                                                class="h-9 pl-3 pr-8 rounded-lg border border-[var(--fe-line)] text-xs font-heading outline-none focus:ring-2 focus:ring-[var(--fe-emerald)] bg-white cursor-pointer">
                                                @foreach (['Pending', 'Processing', 'Shipped', 'Delivered', 'Cancelled'] as $status)
                                                    <option value="{{ $status }}"
                                                        {{ $order->status === $status ? 'selected' : '' }}>
                                                        {{ $status }}</option>
                                                @endforeach
                                            </select>
                                        </form>
                                        <a href="{{ route('admin.orders.show', $order) }}"
                                            class="p-2 rounded-lg border border-[var(--fe-line)] hover:bg-[var(--fe-cloud)] transition"
                                            title="View details">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                                stroke-width="1.8">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-16 text-center text-[var(--fe-ink)]/40 font-heading">No
                                    orders yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <p class="text-sm text-[var(--fe-ink)]/50 mt-4">{{ $orders->count() }}
            {{ Str::plural('order', $orders->count()) }} total</p>
    </div>
@endsection
