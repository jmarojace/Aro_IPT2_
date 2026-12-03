<x-layouts.app title="Loans">
    <div class="flex flex-col gap-6">
        <div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.18em] text-teal-700 dark:text-teal-300">Lending overview</p>
                <h1 class="mt-2 text-3xl font-semibold tracking-tight sm:text-4xl">Loans</h1>
                <p class="mt-2 text-sm text-stone-600 dark:text-stone-400">
                    {{ number_format($loans->total()) }} {{ Str::plural('loan', $loans->total()) }}
                </p>
            </div>

            <form action="{{ route('loans.index') }}" method="GET" class="flex flex-col gap-2 sm:flex-row sm:items-end">
                <label for="type" class="text-sm font-medium text-stone-700 dark:text-stone-300">Filter by type</label>
                <div class="flex gap-2">
                    <select id="type" name="type" class="min-w-40 rounded-lg border border-stone-300 bg-white px-3 py-2.5 text-sm shadow-sm focus:border-teal-600 focus:outline-none focus:ring-2 focus:ring-teal-600/20 dark:border-stone-700 dark:bg-stone-900">
                        <option value="">All types</option>
                        @foreach (['daily' => 'Daily', 'weekly' => 'Weekly', 'monthly' => 'Monthly'] as $value => $label)
                            <option value="{{ $value }}" @selected($selectedType === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="rounded-lg bg-teal-800 px-4 py-2.5 text-sm font-semibold text-white hover:bg-teal-700 focus:outline-none focus:ring-2 focus:ring-teal-600 focus:ring-offset-2 dark:bg-teal-700 dark:hover:bg-teal-600">Apply</button>
                </div>
            </form>
        </div>

        <div class="overflow-hidden rounded-2xl border border-stone-200 bg-white shadow-sm dark:border-stone-800 dark:bg-stone-900">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[760px] text-left text-sm">
                    <caption class="sr-only">Loan directory</caption>
                    <thead class="border-b border-stone-200 bg-stone-50 text-xs uppercase tracking-wide text-stone-600 dark:border-stone-800 dark:bg-stone-950 dark:text-stone-400">
                        <tr>
                            <th scope="col" class="px-5 py-4 font-semibold">ID</th>
                            <th scope="col" class="px-5 py-4 font-semibold">Debtor</th>
                            <th scope="col" class="px-5 py-4 font-semibold">Type</th>
                            <th scope="col" class="px-5 py-4 text-right font-semibold">Terms</th>
                            <th scope="col" class="px-5 py-4 text-right font-semibold">Principal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100 dark:divide-stone-800">
                        @forelse ($loans as $loan)
                            <tr class="transition-colors hover:bg-stone-50 dark:hover:bg-stone-800/50">
                                <th scope="row" class="px-5 py-4 font-medium text-stone-500 dark:text-stone-400"><a href="{{ route('loans.show', $loan) }}" class="text-teal-800 hover:underline dark:text-teal-300">#{{ $loan->id }}</a></th>
                                <td class="px-5 py-4">
                                    <span class="font-semibold">{{ $loan->debtor->lname }}, {{ $loan->debtor->fname }}</span>
                                    <span class="mt-1 block text-xs text-stone-500 dark:text-stone-400">{{ $loan->debtor->town }}, {{ $loan->debtor->province }}</span>
                                </td>
                                <td class="px-5 py-4">
                                    <span class="rounded-full bg-teal-50 px-2.5 py-1 text-xs font-semibold capitalize text-teal-800 dark:bg-teal-950 dark:text-teal-200">{{ $loan->type }}</span>
                                </td>
                                <td class="px-5 py-4 text-right tabular-nums">{{ number_format($loan->terms) }}</td>
                                <td class="px-5 py-4 text-right font-medium tabular-nums">₱{{ number_format($loan->principal, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-14 text-center">
                                    <p class="font-semibold">No loans found</p>
                                    <p class="mt-1 text-stone-600 dark:text-stone-400">Try another type or check back when loans are available.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{ $loans->links() }}
    </div>
</x-layouts.app>
