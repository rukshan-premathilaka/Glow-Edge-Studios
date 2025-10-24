import { Massage } from "../massage/massage.js";

document.addEventListener("DOMContentLoaded", () => {
    console.log("Massage loaded");
    // Handle booking form submission
    const bookingForm = document.getElementById("bookingForm");
    if (bookingForm) {
        bookingForm.addEventListener("submit", async (e) => {
            e.preventDefault();
            console.log('01')

            const formData = new FormData(bookingForm);
            formData.append(csrf.name, csrf.value);

            try {
                const response = await fetch(bookingForm.action, {
                    method: bookingForm.method,
                    body: formData,
                    credentials: "same-origin",
                    headers: {
                        "Accept": "application/json",
                        "X-Requested-With": "XMLHttpRequest"
                    }
                });

                console.log('02')

                const result = await response.json();
                Massage(result);

                // Close modal if success
                if (result.status === "success") {
                    closeBookingModal();
                    bookingForm.reset();
                }
            } catch (error) {
                console.log('03')
                console.error("Booking error:", error);
                alert("Server error. Please try again later.");
            }
        });
    }
});

/**
 * Called from HTML button click
 * <button onclick="getBookingData(this)" data-service-id="12">Book Now</button>
 */
async function getBookingData(button) {
    console.log('04')
    const serviceId = button.dataset.serviceId;
    if (!serviceId) return console.error("No service ID found");

    const formData = new FormData();
    formData.append("id", serviceId);
    formData.append(csrf.name, csrf.value);

    try {
        console.log('05')
        const response = await fetch("/user/booking/get", {
            method: "POST",
            body: formData,
            credentials: "same-origin",
            headers: {
                "Accept": "application/json",
                "X-Requested-With": "XMLHttpRequest"
            }
        });

        const result = await response.json();
        console.log("Service info:", result);

        if (result.status === "success") {
            const service = result.data;
            console.log(service)
            console.log(service.title)
            console.log(service.price)
            console.log(service.services_id)


            // Fill modal info
            document.getElementById('modalTitle').innerText = service.title;
            document.getElementById("modalPrice").innerText = "Rs. " + service.price;
            document.getElementById("modalDescription").innerText = service.description;
            document.getElementById('service_id').innerText = service.services_id;

            // Set hidden field
            const serviceIdInput = document.getElementById("service_id");
            if (serviceIdInput) serviceIdInput.value = serviceId;

            // Show modal
            openBookingModal();
        } else {
            Massage(result);
        }
    } catch (error) {
        console.error("Error fetching service info:", error);
        alert("Unable to fetch service data. Try again later.");
    }
}

/**
 * Modal controls
 */
// Remove 'active' logic and use Tailwind utilities directly
function openBookingModal() {
    console.log('07')
    const modal = document.getElementById("bookingModal");
    if (modal) {
        console.log('09')
        modal.classList.remove("hidden"); // <-- REMOVE the 'hidden' class
    }
}

function closeBookingModal() {
    console.log('08')
    const modal = document.getElementById("bookingModal");
    if (modal) {
        modal.classList.add("hidden"); // <-- ADD the 'hidden' class back
    }
}

// Make modal functions available globally for inline HTML onclick
window.getBookingData = getBookingData;
window.closeBookingModal = closeBookingModal;
