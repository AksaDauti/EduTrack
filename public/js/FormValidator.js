class FormValidator {
    static valido(formulari) {
        const fushat = formulari.querySelectorAll('[required]');

        for (const fusha of fushat) {
            if (fusha.value.trim() === '') {
                alert('Ju lutem plotësoni të gjitha fushat!');
                fusha.focus();
                return false;
            }
        }

        return true;
    }
}

document.addEventListener('submit', function(event) {
    if (!FormValidator.valido(event.target)) {
        event.preventDefault();
    }
}, true);