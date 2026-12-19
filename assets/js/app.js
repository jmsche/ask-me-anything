import $ from 'jquery';
import 'bootstrap';

import './modals.js';
import '../styles/app.scss';

$(() => {
    $('[data-toggle="tooltip"]').tooltip({ container: 'body' });
});
