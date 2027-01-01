import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse';
import { initReveal, initReadingProgress } from './reveal';
import { initAnchors } from './anchors';
import { initZoom } from './zoom';

// Op een pagina met een Livewire-formulier start Livewire zijn eigen Alpine (met collapse erin). Twee keer
// Alpine breekt alles binnen een x-data: velden in het formulier reageren dan niet meer.
if (! window.Livewire) {
    Alpine.plugin(collapse);
    window.Alpine = Alpine;
    Alpine.start();
}

initReveal();
initReadingProgress();
initAnchors();
initZoom();
