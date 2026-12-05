<div>
    @if ($sent)
        <div class="rounded-2xl bg-white p-8 text-center shadow-sm ring-1 ring-slate-200" role="status">
            <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-primary-100">
                <svg class="h-7 w-7 text-primary-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
            </div>
            <h3 class="text-lg font-bold text-slate-900">Bericht ontvangen!</h3>
            <p class="mt-2 text-sm text-slate-600">We nemen zo snel mogelijk contact met je op.</p>
        </div>
    @else
        <form wire:submit="submit" class="space-y-4">
            {{-- Honeypot --}}
            <div class="hidden" aria-hidden="true">
                <input type="text" wire:model="website" tabindex="-1" autocomplete="off">
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="mb-1.5 block text-sm font-semibold text-slate-800">Naam <span class="text-rose-600">*</span></label>
                    <input
                        type="text"
                        wire:model="name"
                        placeholder="Jan Janssen"
                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-slate-900 placeholder:text-slate-400 focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-200"
                    >
                    @error('name') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-semibold text-slate-800">E-mailadres <span class="text-rose-600">*</span></label>
                    <input
                        type="email"
                        wire:model="email"
                        placeholder="jan@bedrijf.be"
                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-slate-900 placeholder:text-slate-400 focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-200"
                    >
                    @error('email') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label class="mb-1.5 block text-sm font-semibold text-slate-800">Telefoonnummer</label>
                <input
                    type="tel"
                    wire:model="phone"
                    @if ($phoneRequired) required autocomplete="tel" @endif
                    placeholder="+32 478 00 00 00"
                    class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-slate-900 placeholder:text-slate-400 focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-200"
                >
                @error('phone') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="mb-1.5 block text-sm font-semibold text-slate-800">Bericht <span class="text-rose-600">*</span></label>
                <textarea
                    wire:model="message"
                    rows="4"
                    placeholder="Vertel ons hoe we je kunnen helpen..."
                    class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-slate-900 placeholder:text-slate-400 focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-200"
                ></textarea>
                @error('message') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
            </div>

            <button
                type="submit"
                wire:loading.attr="disabled"
                class="relative inline-flex w-full cursor-pointer items-center justify-center gap-2 rounded-full bg-primary-600 px-7 py-3.5 text-[15px] font-semibold text-white shadow-lg shadow-primary-600/25 transition hover:-translate-y-0.5 hover:bg-primary-700 disabled:cursor-not-allowed disabled:opacity-60"
            >
                <x-core::busy-spinner target="submit" />
                <span>Bericht versturen</span>
            </button>
        </form>
    @endif
</div>
