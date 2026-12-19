import { Controller } from '@hotwired/stimulus';
import { BootstrapModal } from '../modals.js';

/* stimulusFetch: 'lazy' */
export default class extends Controller {
    connect() {
        this.element.addEventListener('click', event => {
            event.preventDefault();
            new BootstrapModal(this.element.getAttribute('href'));
        });
    }
}
