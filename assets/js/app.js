import { Tooltip } from 'bootstrap';

import 'bootswatch/dist/cosmo/bootstrap.min.css';
import '@fortawesome/fontawesome-free/css/fontawesome.min.css';
import '@fortawesome/fontawesome-free/css/solid.min.css';
import '@fortawesome/fontawesome-free/css/brands.min.css';
import '../styles/app.css';

document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el => {
    new Tooltip(el, { container: 'body' });
});
