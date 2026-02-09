<div class="overflow-x-auto rounded-lg border border-slate-200 dark:border-slate-700">
    <table {{ $attributes->merge(['class' => 'min-w-full divide-y divide-slate-200 dark:divide-slate-700']) }}>
        <thead class="bg-slate-50 dark:bg-slate-800">
            <tr>
                {{ $head }}
            </tr>
        </thead>
        <tbody class="bg-white dark:bg-slate-900 divide-y divide-slate-200 dark:divide-slate-700">
            {{ $body }}
        </tbody>
    </table>
</div>
