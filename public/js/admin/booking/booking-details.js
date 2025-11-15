import { Massage } from "../../massage/massage.js";

function handleBookingAction(actionType, bookingId) {
    let action;
    const method = 'POST';

    if (actionType === 'confirm') {
        action = '/admin/booking/confirm';
    } else if (actionType === 'cancel') {
        action = '/admin/booking/cancel';
    } else {
        console.error('Invalid action type for booking details:', actionType);
        return;
    }

    const data = new FormData();
    data.append('id', bookingId);
    if (typeof csrf !== 'undefined' && csrf.name && csrf.value) {
        data.append(csrf.name, csrf.value);
    } else {
        console.error('CSRF token is not defined.');
        return;
    }


    fetch(action, {
        method: method,
        body: data,
        credentials: 'same-origin',
        headers: {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
        .then(response => response.json())
        .then(response => {
            Massage(response);
            if (response.status === 'success') {
                setTimeout(() => {
                    window.location.href = '/admin/bookings';
                }, 1500);
            }
        })
        .catch(error => {
            console.error('Server Error:', error);
            alert('An error occurred. Please try again.');
        });
}


document.addEventListener('DOMContentLoaded', () => {

    const toolbar = document.querySelector('.card .toolbar');

    if (toolbar) {
        toolbar.addEventListener('click', function(e) {
            const clickedElement = e.target;

            if (clickedElement.matches('button[data-action]')) {
                const action = clickedElement.dataset.action; // 'confirm' or 'cancel'

                const urlParams = new URLSearchParams(window.location.search);
                const bookingId = urlParams.get('id');

                if (bookingId) {
                    console.log(`Action: ${action}, Booking ID: ${bookingId}`);

                    handleBookingAction(action, bookingId);
                } else {
                    console.error('Booking ID not found in URL.');
                    Massage({ status: 'error', message: 'Booking ID is missing.' });
                }
            }
        });
    }

    document.querySelector('.card:nth-child(3) .toolbar .btn[data-action="save"]').addEventListener('click', function() {
        const messageTextarea = document.querySelector('.card:nth-child(3) textarea');
        console.log('Sending message to client:', messageTextarea.value);
    });
});


document.getElementById('saveMassage').addEventListener('click', function (e) {
    e.preventDefault(); // ✅ fix: event parameter added

    const messageTextarea = document.getElementById('massage');
    const bookingId = this.dataset.action; // ✅ get data-action value from button

    // Validate message input
    if (!messageTextarea.value.trim()) {
        Massage({ status: 'error', message: 'Please enter a message before saving.' });
        return;
    }

    const data = new FormData();
    data.append('booking_id', bookingId);
    data.append('message', messageTextarea.value.trim());
    data.append(csrf.name, csrf.value);

    for (const [key, value] of data.entries()) {
        console.log(`${key}:`, value);
    }

    fetch('/admin/booking/msg', {
        method: 'POST',
        body: data,
        credentials: 'same-origin',
        headers: {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
        .then(response => response.json())
        .then(response => {
            Massage(response);
            if (response.status === 'success') {
                messageTextarea.value = '';
            }
        })
        .catch(error => {
            console.error('Server Error:', error);
            Massage({ status: 'error', message: 'An error occurred. Please try again.' });
        });
});
