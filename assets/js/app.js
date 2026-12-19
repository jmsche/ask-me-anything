import { Tooltip } from 'bootstrap';

import 'bootswatch/dist/cosmo/bootstrap.min.css';
import '../styles/app.scss';

document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el => {
    new Tooltip(el, { container: 'body' });
});
