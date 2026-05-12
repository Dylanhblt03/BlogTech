import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    static values = { url: String }

    async toggle() {
        const response = await fetch(this.urlValue, {
            method: 'PATCH',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
            },
        });

        if (!response.ok) {
            throw new Error(`Erreur ${response.status}`);
        }

        const data = await response.json();
        console.log(data);

        const button = this.element.querySelector('button');
        if (data.approved) {
            button.textContent = 'Approuvé';
            button.className = 'btn btn-sm btn-success';
        } else {
            button.textContent = 'En attente';
            button.className = 'btn btn-sm btn-warning';
        }
    }
}
