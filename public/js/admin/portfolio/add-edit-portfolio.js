import { Massage } from "../../massage/massage.js";

// Assume 'csrf' is a global object set by the PHP script's 'getScriptTag()'.
// We also need to determine if we are editing an existing item or adding a new one.

// Function to handle the form submission (Add or Edit)
document.addEventListener('DOMContentLoaded', () => {
    const saveButton = document.querySelector('button[data-action="save"]');
    const form = document.querySelector('.card.form');

    if (!saveButton || !form) {
        console.error('Save button or form element not found.');
        return;
    }

    // Check URL for an 'id' parameter to determine if this is an Edit operation
    const urlParams = new URLSearchParams(window.location.search);
    const portfolioId = urlParams.get('id');
    const isEditMode = !!portfolioId;

    // Update the button text based on mode
    saveButton.textContent = isEditMode ? 'Update' : 'Save';

    // --- Event Listener for Save Button ---
    saveButton.addEventListener('click', function(e) {
        e.preventDefault();

        // 1. Collect Data
        const formData = new FormData(form);
        const title = form.querySelector('input[type="text"]').value.trim();
        const category = form.querySelector('select').value.trim();
        const description = form.querySelector('textarea').value.trim();
        const imageInput = form.querySelector('input[type="file"]');

        // Reset FormData (as we'll build it manually for files)
        const data = new FormData();

        // 2. Simple Validation
        if (!title || !category || !description) {
            Massage({ status: 'error', message: 'Please fill in all required fields.' });
            return;
        }

        // 3. Append required data
        data.append('title', title);
        data.append('category', category); // If your backend needs category
        data.append('description', description);

        // Append CSRF token
        if (typeof csrf !== 'undefined' && csrf.name && csrf.value) {
            data.append(csrf.name, csrf.value);
        } else {
            console.error('CSRF token is not defined.');
            Massage({ status: 'error', message: 'Security error: CSRF token missing.' });
            return;
        }

        // 4. Determine Action and Handle Files
        let actionUrl;

        if (isEditMode) {
            // EDIT MODE
            actionUrl = '/admin/portfolio/update';
            data.append('id', portfolioId);

            // Only append files if new ones are selected
            if (imageInput.files.length > 0) {
                // Append the file(s) under the expected key 'image'
                for (let i = 0; i < imageInput.files.length; i++) {
                    // Assuming your backend expects 'image' or 'images[]'
                    // The backend router shows $this->PostInputFile('image') - using 'image'
                    data.append('image', imageInput.files[i]);
                }
            } else {
                // If in edit mode and no new file is selected, you might need
                // a flag to tell the backend not to update the image.
                // data.append('no_image_update', 'true');
            }

        } else {
            // ADD MODE
            actionUrl = '/admin/portfolio/add';

            // File is mandatory for a new portfolio item
            if (imageInput.files.length === 0) {
                Massage({ status: 'error', message: 'Please select at least one image.' });
                return;
            }

            // Append the file(s)
            for (let i = 0; i < imageInput.files.length; i++) {
                // Assuming your backend expects 'image'
                data.append('image', imageInput.files[i]);
            }
        }

        // 5. Send AJAX Request
        fetch(actionUrl, {
            method: 'POST',
            body: data,
            credentials: 'same-origin',
            headers: {
                // IMPORTANT: Do NOT set 'Content-Type': 'multipart/form-data'.
                // The browser sets the correct boundary automatically when using FormData.
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
            .then(response => response.json())
            .then(response => {
                Massage(response);
                if (response.status === 'success') {
                    // Redirect back to the main portfolio list after a delay
                    setTimeout(() => {
                        window.location.href = '/admin/portfolio';
                    }, 1500);
                }
            })
            .catch(error => {
                console.error('Server Error:', error);
                Massage({ status: 'error', message: 'An unexpected error occurred. Please check the console.' });
            });
    });

    // --- Optional: Fetch Data for Edit Mode ---
    if (isEditMode) {
        // You would typically need a separate endpoint to fetch the existing
        // portfolio item data (title, description, category, existing images)
        // and populate the form fields here.
        // Example: fetch(`/admin/portfolio/get-item?id=${portfolioId}`)...
        console.log(`[Edit Mode] Ready to load data for ID: ${portfolioId}`);
    }
});