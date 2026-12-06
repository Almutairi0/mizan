/*
 * Mizan client-side validation and small UI helpers.
 * The server repeats every check (see the models), so this is for fast feedback only.
 */
(function () {
    'use strict';

    // ---------- Validation rules per form ----------
    // Each rule returns an error message, or '' when the value is valid.
    var EMAIL = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    var MONEY = /^\d{1,10}(\.\d{1,2})?$/;

    function todayISO() {
        var d = new Date();
        d.setMinutes(d.getMinutes() - d.getTimezoneOffset());
        return d.toISOString().slice(0, 10);
    }

    var rules = {
        loginForm: {
            email: function (v) { return EMAIL.test(v) ? '' : 'Enter a valid email address.'; },
            password: function (v) { return v ? '' : 'Enter your password.'; }
        },
        registerForm: {
            name: function (v) { return v.trim() && v.length <= 100 ? '' : 'Enter your name.'; },
            email: function (v) { return EMAIL.test(v) ? '' : 'Enter a valid email address.'; },
            password: function (v) {
                return v.length >= 8 && /[A-Za-z]/.test(v) && /\d/.test(v)
                    ? '' : 'Use at least 8 characters with letters and numbers.';
            },
            password_confirm: function (v, form) {
                return v && v === form.elements.password.value ? '' : 'Passwords do not match.';
            }
        },
        transactionForm: {
            amount: function (v) {
                v = v.trim();
                return MONEY.test(v) && parseFloat(v) > 0
                    ? '' : 'Enter an amount greater than 0 with at most 2 decimals.';
            },
            category_id: function (v) { return v ? '' : 'Choose a category.'; },
            txn_date: function (v) {
                if (!/^\d{4}-\d{2}-\d{2}$/.test(v)) { return 'Enter a valid date.'; }
                return v > todayISO() ? 'The date cannot be in the future.' : '';
            },
            description: function (v) { return v.length <= 255 ? '' : 'Description must be 255 characters or fewer.'; }
        },
        categoryForm: {
            name: function (v) { return v.trim() && v.length <= 60 ? '' : 'Name is required (up to 60 characters).'; },
            monthly_limit: function (v) {
                v = v.trim();
                return v === '' || (MONEY.test(v) && parseFloat(v) > 0)
                    ? '' : 'Budget must be a positive number, or left empty.';
            }
        }
    };

    function showError(form, name, message) {
        var input = form.elements[name];
        var box = document.getElementById(name + '-error');
        if (box) { box.textContent = message; }
        if (input && input.classList) {
            input.classList.toggle('invalid', !!message);
            input.setAttribute('aria-invalid', message ? 'true' : 'false');
            if (box) { input.setAttribute('aria-describedby', box.id); }
        }
    }

    function validateField(form, name) {
        var input = form.elements[name];
        if (!input) { return true; }
        var message = rules[form.id][name](input.value || '', form);
        showError(form, name, message);
        return !message;
    }

    Object.keys(rules).forEach(function (formId) {
        var form = document.getElementById(formId);
        if (!form) { return; }

        // Validate each field when the user leaves it, then live once it has an error.
        Object.keys(rules[formId]).forEach(function (name) {
            var input = form.elements[name];
            if (!input || !input.addEventListener) { return; }
            input.addEventListener('blur', function () { validateField(form, name); });
            input.addEventListener('input', function () {
                if (input.classList.contains('invalid')) { validateField(form, name); }
            });
        });

        form.addEventListener('submit', function (event) {
            var firstBad = null;
            Object.keys(rules[formId]).forEach(function (name) {
                if (!validateField(form, name) && !firstBad) { firstBad = form.elements[name]; }
            });
            if (firstBad) {
                event.preventDefault();
                firstBad.focus();
            }
        });
    });

    // ---------- Category form: budget only applies to expense categories ----------
    var catForm = document.getElementById('categoryForm');
    if (catForm) {
        var limitField = document.getElementById('limit-field');
        var syncLimit = function () {
            var checked = catForm.querySelector('input[name="type"]:checked');
            limitField.hidden = checked && checked.value === 'income';
        };
        catForm.querySelectorAll('input[name="type"]').forEach(function (r) { r.addEventListener('change', syncLimit); });
        syncLimit();
    }

    // ---------- Confirm before delete ----------
    document.querySelectorAll('form[data-confirm]').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            if (!window.confirm(form.getAttribute('data-confirm'))) { event.preventDefault(); }
        });
    });

    // ---------- Mobile navigation toggle ----------
    var toggle = document.querySelector('.nav-toggle');
    var nav = document.getElementById('main-nav');
    if (toggle && nav) {
        toggle.addEventListener('click', function () {
            var open = nav.classList.toggle('open');
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
    }
})();
