<div class="rounded-2xl bg-white p-8 text-center shadow-sm ring-1 ring-slate-200" role="status">
    <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-primary-100">
        <svg class="h-7 w-7 text-primary-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
        </svg>
    </div>
    <h3 class="text-lg font-bold text-slate-900">{{ ($paid ?? false) ? 'Bedankt, je bestelling is rond' : 'Aanvraag ontvangen!' }}</h3>
    <p class="mt-2 text-sm text-slate-600">{{ ($paid ?? false) && ($booking ?? false) ? 'Kies hieronder een moment om alles even af te stemmen. Daarna gaan wij aan de slag.' : ($sentMessage ?: 'We nemen zo snel mogelijk contact met je op.') }}</p>
    @if (! empty($downloadUrl ?? null))
        <a href="{{ $downloadUrl }}" target="_blank" rel="noopener" download
           class="mt-6 inline-flex cursor-pointer items-center gap-2 rounded-full bg-primary-600 px-6 py-3 text-sm font-semibold text-white hover:bg-primary-700">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v12m0 0l-4-4m4 4l4-4M4 20h16"/>
            </svg>
            Download je bestand
        </a>
    @endif
</div>
