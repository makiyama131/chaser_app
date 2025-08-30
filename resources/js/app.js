// resources/js/app.js
import './bootstrap';
import Alpine from 'alpinejs';
import Sortable from 'sortablejs'; // Add this line

// Make sortable available globally
window.Sortable = Sortable; // And this line

window.Alpine = Alpine;
Alpine.start();