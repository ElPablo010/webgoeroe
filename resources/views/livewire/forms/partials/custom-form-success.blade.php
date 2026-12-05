<div class="rounded-2xl bg-white p-8 text-center shadow-sm ring-1 ring-slate-200" role="status">
    <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-primary-100">
        <svg class="h-7 w-7 text-primary-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
        </svg>
    </div>
    <h3 class="text-lg font-bold text-slate-900">Aanvraag ontvangen!</h3>
    <p class="mt-2 text-sm text-slate-600">{{ $sentMessage ?: 'We nemen zo snel mogelijk contact met je op.' }}</p>
</div>
