// js/script.js

const deleteForms = document.querySelectorAll('.delete-form');

deleteForms.forEach((form) => {
    form.addEventListener('submit', function (event) {
        event.preventDefault();
        const confirmed = confirm('Are you sure you want to delete this post? This action cannot be undone.');

        if (confirmed) {
            form.submit();
        }
    });
});
