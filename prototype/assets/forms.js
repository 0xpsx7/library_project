const form = document.querySelector('.form-fields');

/** Run the browser's field checks together with the registration rules. */
function validateForm(event) {
    const fields = form.elements;
    fields.email.value = fields.email.value.trim();
    if (fields.username) {
        fields.username.value = fields.username.value.trim();
        const password = fields.password.value;
        if (Array.from(password).length < 8 || new TextEncoder().encode(password).length > 72) {
            fields.password.setCustomValidity('Χρησιμοποιήστε τουλάχιστον 8 χαρακτήρες και έως 72 byte.');
        }
        fields.registration_code.value = fields.registration_code.value.trim();
        if (!/^[A-Z]{4}[0-9]{4}$/.test(fields.registration_code.value)) {
            fields.registration_code.setCustomValidity('Ο κωδικός εγγραφής έχει 4 κεφαλαία λατινικά γράμματα και 4 ψηφία.');
        }
    }
    if (!form.reportValidity()) {
        event.preventDefault();
    }
}

form.noValidate = true;
form.addEventListener('submit', validateForm);
form.addEventListener('input', event => event.target.setCustomValidity(''));
