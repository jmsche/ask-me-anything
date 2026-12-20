import { Controller } from '@hotwired/stimulus';
import { Tooltip } from 'bootstrap';

export default class extends Controller {
    /** @type {Tooltip|null} */
    tooltip = null;

    connect() {
        this.tooltip = new Tooltip(this.element, { container: 'body', html: true });
    }

    disconnect() {
        this.tooltip?.dispose();
        this.tooltip = null;
    }
}
