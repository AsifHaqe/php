<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-teal-700">Clinical workspace</p>
                <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">Doctor dashboard</h1>
            </div>
            <span class="inline-flex w-fit items-center gap-2 rounded-full bg-slate-100 px-3 py-1.5 text-sm font-medium text-slate-600">
                <svg class="h-4 w-4 text-teal-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 10V7a5 5 0 0 1 10 0v3m-12 0h14v11H5V10Z" />
                </svg>
                View only
            </span>
        </div>
    </x-slot>

    <div class="min-h-screen bg-slate-50 py-8 sm:py-10">
        <div class="mx-auto max-w-7xl space-y-7 px-4 sm:px-6 lg:px-8">
            <section class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-slate-900 via-teal-950 to-teal-800 px-6 py-8 text-white shadow-xl shadow-teal-950/10 sm:px-9 sm:py-10">
                <div class="pointer-events-none absolute -right-12 -top-20 h-64 w-64 rounded-full border border-white/10"></div>
                <div class="pointer-events-none absolute -right-2 -top-10 h-44 w-44 rounded-full border border-white/10"></div>
                <div class="relative flex flex-col gap-7 sm:flex-row sm:items-end sm:justify-between">
                    <div class="max-w-2xl">
                        <p class="text-sm font-medium text-teal-100">Welcome back</p>
                        <h2 class="mt-2 text-3xl font-bold tracking-tight sm:text-4xl">{{ auth()->user()->name }}</h2>
                        <p class="mt-3 max-w-xl text-sm leading-6 text-teal-50/85 sm:text-base">
                            Review the appointment requests patients have made with you.
                        </p>
                    </div>
                    <div class="flex items-center gap-3 rounded-2xl border border-white/15 bg-white/10 px-4 py-3 backdrop-blur-sm">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-white/10">
                            <svg class="h-5 w-5 text-teal-100" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 3v3m8-3v3M4.5 9h15M6 5h12a1.5 1.5 0 0 1 1.5 1.5v12A1.5 1.5 0 0 1 18 20H6a1.5 1.5 0 0 1-1.5-1.5v-12A1.5 1.5 0 0 1 6 5Z" />
                            </svg>
                        </span>
                        <div>
                            <p class="text-xs font-medium uppercase tracking-wide text-teal-100">Today</p>
                            <p class="mt-0.5 text-sm font-semibold text-white">{{ now()->format('D, M j, Y') }}</p>
                        </div>
                    </div>
                </div>
            </section>

            <section aria-label="Appointment summary" class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
                <article class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-sm font-medium text-slate-500">Total appointments</p>
                            <p class="mt-3 text-3xl font-bold tracking-tight text-slate-900">{{ $totalAppointments }}</p>
                        </div>
                        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-teal-50 text-teal-700">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 3v3m8-3v3M4.5 9h15M6 5h12a1.5 1.5 0 0 1 1.5 1.5v12A1.5 1.5 0 0 1 18 20H6a1.5 1.5 0 0 1-1.5-1.5v-12A1.5 1.5 0 0 1 6 5Z" />
                            </svg>
                        </span>
                    </div>
                    <p class="mt-3 text-xs text-slate-500">Requests booked with you</p>
                </article>

                <article class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-sm font-medium text-slate-500">In progress</p>
                            <p class="mt-3 text-3xl font-bold tracking-tight text-amber-600">{{ $pendingAppointments }}</p>
                        </div>
                        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-50 text-amber-700">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <circle cx="12" cy="12" r="8.5" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 2" />
                            </svg>
                        </span>
                    </div>
                    <p class="mt-3 text-xs text-slate-500">Awaiting a status update</p>
                </article>

                <article class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-sm font-medium text-slate-500">Approved</p>
                            <p class="mt-3 text-3xl font-bold tracking-tight text-emerald-600">{{ $approvedAppointments }}</p>
                        </div>
                        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m7 12.5 3.2 3.2L17.5 8" />
                                <circle cx="12" cy="12" r="9" />
                            </svg>
                        </span>
                    </div>
                    <p class="mt-3 text-xs text-slate-500">Confirmed by the clinic</p>
                </article>

                <article class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-sm font-medium text-slate-500">Cancelled</p>
                            <p class="mt-3 text-3xl font-bold tracking-tight text-rose-600">{{ $cancelledAppointments }}</p>
                        </div>
                        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-rose-50 text-rose-700">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m9 9 6 6m0-6-6 6" />
                                <circle cx="12" cy="12" r="9" />
                            </svg>
                        </span>
                    </div>
                    <p class="mt-3 text-xs text-slate-500">Cancelled appointment requests</p>
                </article>
            </section>

            <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
                <div class="flex flex-col gap-3 border-b border-slate-100 px-5 py-5 sm:flex-row sm:items-center sm:justify-between sm:px-7">
                    <div>
                        <h2 class="text-lg font-bold text-slate-900">Your appointments</h2>
                        <p class="mt-1 text-sm text-slate-500">Requests from every patient who selected your profile.</p>
                    </div>
                    <span class="inline-flex w-fit items-center rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">
                        {{ $totalAppointments }} {{ \Illuminate\Support\Str::plural('appointment', $totalAppointments) }}
                    </span>
                </div>

                @if ($appointments->isEmpty())
                    <div class="px-6 py-14 text-center">
                        <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-teal-50 text-teal-700">
                            <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 3v3m8-3v3M4.5 9h15M6 5h12a1.5 1.5 0 0 1 1.5 1.5v12A1.5 1.5 0 0 1 18 20H6a1.5 1.5 0 0 1-1.5-1.5v-12A1.5 1.5 0 0 1 6 5Z" />
                            </svg>
                        </span>
                        <h3 class="mt-4 text-base font-semibold text-slate-900">No appointments yet</h3>
                        <p class="mx-auto mt-1 max-w-sm text-sm leading-6 text-slate-500">
                            New appointment requests from patients will appear here.
                        </p>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-100">
                            <thead class="bg-slate-50/80">
                                <tr>
                                    <th scope="col" class="px-5 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-slate-500 sm:px-7">Patient</th>
                                    <th scope="col" class="px-5 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Phone</th>
                                    <th scope="col" class="px-5 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Appointment date</th>
                                    <th scope="col" class="px-5 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Message</th>
                                    <th scope="col" class="px-5 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-slate-500 sm:pr-7">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach ($appointments as $appointment)
                                    @php($status = strtolower((string) $appointment->status))
                                    <tr class="transition-colors hover:bg-slate-50/80">
                                        <td class="whitespace-nowrap px-5 py-4 sm:px-7">
                                            <p class="text-sm font-semibold text-slate-900">{{ $appointment->name ?: 'Patient' }}</p>
                                            <p class="mt-1 text-sm text-slate-500">{{ $appointment->email }}</p>
                                        </td>
                                        <td class="whitespace-nowrap px-5 py-4 text-sm text-slate-600">{{ $appointment->phone ?: '—' }}</td>
                                        <td class="whitespace-nowrap px-5 py-4 text-sm font-medium text-slate-700">{{ $appointment->date ?: '—' }}</td>
                                        <td class="max-w-xs px-5 py-4 text-sm leading-5 text-slate-600">{{ $appointment->message ?: 'No message provided' }}</td>
                                        <td class="whitespace-nowrap px-5 py-4 sm:pr-7">
                                            <span @class([
                                                'inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold',
                                                'bg-emerald-50 text-emerald-700' => $status === 'approved',
                                                'bg-rose-50 text-rose-700' => in_array($status, ['canceled', 'cancelled'], true),
                                                'bg-amber-50 text-amber-700' => ! in_array($status, ['approved', 'canceled', 'cancelled'], true),
                                            ])>
                                                <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
                                                {{ $appointment->status ?: 'Unknown' }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="border-t border-slate-100 bg-slate-50/60 px-5 py-3 sm:px-7">
                        <p class="text-xs text-slate-500">Appointment details are read-only on this dashboard.</p>
                    </div>
                @endif
            </section>
        </div>
    </div>
</x-app-layout>
