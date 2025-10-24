import { Massage } from "../massage/massage.js";

document.addEventListener("DOMContentLoaded", () => {
    console.log("Service page loaded");

    // ✅ Attach a single event listener (event delegation)
    document.body.addEventListener("click", async (e) => {
        // --- Edit Button ---
        const editBtn = e.target.closest(".edit-service");
        if (editBtn) {
            const id = editBtn.dataset.serviceId;
            editService(id);
            return;
        }

        // --- Delete Button ---
        const deleteBtn = e.target.closest(".delete-service");
        if (deleteBtn) {
            const id = deleteBtn.dataset.serviceId;
            await deleteService(id);
            return;
        }
    });
});

function editService(id) {
    window.location.href = `/admin/edit_service?id=${id}`;
}

async function deleteService(id) {
    if (!confirm(`Are you sure you want to delete Service. This cannot be undone.`)) {
        return;
    }

    try {
        const formData = new FormData();
        formData.append("service_id", id);
        formData.append(csrf.name, csrf.value);

        const response = await fetch("/admin/service/delete", {
            method: "POST",
            body: formData,
            credentials: "same-origin",
            headers: {
                "Accept": "application/json",
                "X-Requested-With": "XMLHttpRequest"
            }
        });

        console.log(response);

        const result = await response.json();
        Massage(result);

        if (result.status === "success") {

            const card = document.querySelector(`.card[data-service-id="${id}"]`);
            if (card) card.remove();
        }
    } catch (error) {
        console.error("Error deleting service:", error);
        alert("Server error. Please try again later.");
    }
}


const addForm = document.getElementById('addService');
if (addForm) {
    addForm.addEventListener('submit', function (e) {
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
                Massage(response);
                // this.reset(); // Optional
            })
            .catch(error => {
                console.error('Server Error:', error);
                alert('An error occurred. Please try again.');
            });
    });
}

const editForm = document.getElementById('editService');
if (editForm) {
    editForm.addEventListener('submit', function (e) {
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
                Massage(response);
            })
            .catch(error => {
                console.error('Server Error:', error);
                alert('An error occurred. Please try again.');
            });
    });
}











