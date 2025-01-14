
document.addEventListener('DOMContentLoaded', function () {
    const subscribeForm = document.getElementById('subscribeForm');
    if (subscribeForm) {
        subscribeForm.addEventListener('submit', function (e) {
            e.preventDefault();

            const email = document.getElementById('subemail').value;
            const subemailError = document.getElementById('subemailError');
            const dataResponse = document.getElementById('dataResponse');

            // Clear previous error messages
            emailError.textContent = '';
            dataResponse.textContent = '';

            // Prepare form data
            const formData = new FormData();
            formData.append('email', subemail);

            // Send AJAX request
            fetch('subscribe.php', {
                method: 'POST',
                body: formData,
            })
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'error') {
                        subemailError.textContent = data.message;
                        dataResponse.classList.add('error-message');
                    } else if (data.status === 'success') {
                        dataResponse.textContent = data.message;
                        dataResponse.classList.add('success-message');
                        subscribeForm.reset();
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    dataResponse.textContent = 'An error occurred. Please try again.';
                    dataResponse.classList.add('error-message');
                });
        });
    } else {
        console.error("Form with id 'subscribeForm' not found");
    }
});
