
import Alpine from 'alpinejs';

import bookingCalendar from './alpine/bookingCalendar';
import bookingForm from './alpine/bookingForm';

window.Alpine = Alpine;

Alpine.data('bookingCalendar', bookingCalendar);
Alpine.data('bookingForm', bookingForm);

Alpine.start();
