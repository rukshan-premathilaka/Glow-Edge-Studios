import {Massage} from "../../massage/massage.js";

document.getElementById('addPortfolioForm').addEventListener('submit' , function (e) {
    e.preventDefault();

    const data = new FormData(this);

    fetch(this.action, {
        method: this.method,
        body: data,
        credentials: 'same-origin',
        headers: {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
        .then(response => response.json())
        .then(response => {
            if (response.status === 'success') {
                window.location.href = '/admin/portfolio';
            }
            Massage(response);
        })
        .catch(error => {
            console.error('Server Error:', error);
            alert('An error occurred. Please try again.');
        });
})
