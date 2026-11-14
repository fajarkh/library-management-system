const messages = {
    en: {
        badInput: 'Please enter a valid value.',
        default: 'Please enter a valid value.',
        email: 'Please enter a valid email address.',
        number: 'Please enter a valid number.',
        patternMismatch: 'Please match the requested format.',
        rangeOverflow: 'The value must be no more than {max}.',
        rangeUnderflow: 'The value must be at least {min}.',
        required: 'Please fill out this field.',
        stepMismatch: 'Please enter a valid value.',
        tooLong: 'Please use no more than {maxLength} characters.',
        tooShort: 'Please use at least {minLength} characters.',
        url: 'Please enter a valid URL.',
    },
    id: {
        badInput: 'Masukkan nilai yang valid.',
        default: 'Masukkan nilai yang valid.',
        email: 'Masukkan alamat email yang valid.',
        number: 'Masukkan angka yang valid.',
        patternMismatch: 'Masukkan nilai dengan format yang diminta.',
        rangeOverflow: 'Nilai tidak boleh lebih dari {max}.',
        rangeUnderflow: 'Nilai harus setidaknya {min}.',
        required: 'Bagian ini wajib diisi.',
        stepMismatch: 'Masukkan nilai yang valid.',
        tooLong: 'Masukkan paling banyak {maxLength} karakter.',
        tooShort: 'Masukkan setidaknya {minLength} karakter.',
        url: 'Masukkan tautan yang valid.',
    },
};

const locale = document.documentElement.lang.split('-')[0];
const localizedMessages = messages[locale];

if (localizedMessages) {
    const getValidationMessage = (input) => {
        const validity = input.validity;
        const messageKey = validity.valueMissing
            ? 'required'
            : validity.typeMismatch
              ? input.type === 'email'
                  ? 'email'
                  : input.type === 'url'
                    ? 'url'
                    : 'default'
              : validity.badInput
                ? 'badInput'
                : validity.tooShort
                  ? 'tooShort'
                  : validity.tooLong
                    ? 'tooLong'
                    : validity.rangeUnderflow
                      ? 'rangeUnderflow'
                      : validity.rangeOverflow
                        ? 'rangeOverflow'
                        : validity.stepMismatch
                          ? 'stepMismatch'
                          : validity.patternMismatch
                            ? 'patternMismatch'
                            : 'default';

        return localizedMessages[messageKey]
            .replace('{min}', input.min)
            .replace('{max}', input.max)
            .replace('{minLength}', input.minLength)
            .replace('{maxLength}', input.maxLength);
    };

    document.addEventListener(
        'invalid',
        (event) => {
            const input = event.target;

            if (
                input instanceof HTMLInputElement ||
                input instanceof HTMLSelectElement ||
                input instanceof HTMLTextAreaElement
            ) {
                input.setCustomValidity(getValidationMessage(input));
            }
        },
        true,
    );

    const clearCustomValidity = (event) => {
        const input = event.target;

        if (
            input instanceof HTMLInputElement ||
            input instanceof HTMLSelectElement ||
            input instanceof HTMLTextAreaElement
        ) {
            input.setCustomValidity('');
        }
    };

    document.addEventListener('input', clearCustomValidity, true);
    document.addEventListener('change', clearCustomValidity, true);
}
