import { Modal } from 'bootstrap';

export class BootstrapModal {
    constructor(url) {
        this.el = null;
        this.modal = null;

        this.render(url);
    }

    submit(event) {
        event.preventDefault();
        const form = event.currentTarget;

        fetch(form.getAttribute('action'), {
            method: form.getAttribute('method'),
            body: new FormData(form),
        })
            .then(response => {
                return response.json().then(data => ({
                    json: data,
                    status: response.status,
                    response: response,
                }));
            })
            .then(data => {
                if (200 === data.status) {
                    this.modal.hide();
                } else if (301 === data.status) {
                    window.location.href = data.json.redirect_url;
                } else if (400 === data.status || 422 === data.status) {
                    this.renderBody(data.json.content);
                } else {
                    this.fail(data.response);
                }
            })
            .catch(response => {
                this.fail(response);
            });
    }

    fail(response) {
        console.warn('Something failed.', response);
        const modalBody = this.el.querySelector('.modal-body');
        const alert = document.createElement('div');
        alert.classList.add('alert');
        alert.classList.add('alert-danger');
        alert.innerHTML = 'Une erreur est survenue.';
        modalBody.prepend(alert);
    }

    clickLink(event) {
        event.preventDefault();
        const link = event.currentTarget;
        this.render(link.getAttribute('href'));
    }

    close() {
        this.modal.dispose();
        this.el.remove();
    }

    render(url) {
        fetch(url)
            .then(response => response.json())
            .then(json => {
                this.renderBody(json.content);
                this.modal.show();
            });
    }

    renderBody(content) {
        const template = document.createElement('template');
        template.innerHTML = content.trim();
        const el = template.content.firstElementChild;

        if (null === this.el) {
            this.el = el;
            document.body.appendChild(this.el);
        } else {
            // Keep the element bound to the Bootstrap Modal instance, only replace its content.
            this.el.replaceChildren(...el.childNodes);
        }

        if (null === this.modal) {
            this.modal = new Modal(this.el);
            this.el.addEventListener('hidden.bs.modal', () => {
                this.close();
            });
        }

        this.el.querySelector('form')?.addEventListener('submit', event => this.submit(event));

        for (const link of this.el.querySelectorAll(
            'a:not([href="#"]):not([data-bootstrap=modal-change-location]):not([target=_blank])',
        )) {
            link.addEventListener('click', event => this.clickLink(event));
        }

        this.el.dispatchEvent(new Event('modal:body:rendered'));
    }
}
