const Form  = {
    fields_contact_form: {
        form_name: {
            rules: 'required|fio',
            messages: {
                required: "Поле обов'язкове для заповнення",
                fio: "Поле повинно містити ФІО тільки літерами"
            }
        },
        form_phone: {
            rules: 'required|phone',
            messages: {
                required: "Поле обов'язкове для заповнення",
                phone: "Номер телефону не валідний"
            }
        }
    },

    initLoad: function () {

    },

    initReady: function () {
        this.initContactForm()
        this.initMask()

    },

    initContactForm: function() {
        jQuery('.send_form').on('click', async function(e) {
            e.preventDefault()
            const button = e.target
            const form = button.closest('form')
            let status_validate = false

            jQuery(form).addClass('form-validated');

            if(this.validateForm(form, this.fields_contact_form)) {
                jQuery(button).prop('disabled', true);

                const data_form = {
                    csrf_token: jQuery(form).find('input[name="csrf_token"]').val(),
                    data: {
                        fio: jQuery(form).find('input[name="form_name"]').val(),
                        phone: jQuery(form).find('input[name="form_phone"]').val(),
                    }
                }

                try {
                    const data_response = await this.sendForm("/?route=crm", data_form);

                    jQuery(button).prop('disabled', false)
                    jQuery(form).find(".field-form-mess-send").text("Success")

                    if(
                        data_response.data !== undefined &&
                        data_response.data.response !== undefined &&
                        data_response.data.response.csrf_token
                    ) {
                        jQuery(form).find('input[name="csrf_token"]').val(data_response.data.response.csrf_token)
                    }

                    if(data_response.error) {
                        throw new Error(`Помилка запиту: ${data_response.message}`)
                    } else {
                        if(data_response.response !== undefined && data_response.response.data === undefined) {
                            throw new Error(`Помилка даних`)
                        }
                    }

                    if(
                        (data_response.data !== undefined && data_response.data.response !== undefined && data_response.data.response.data !== undefined) &&
                        (data_response.data.response.data.order_dilovod !== undefined && data_response.data.response.data.order_dilovod) &&
                        (data_response.data.response.data.order_sales_drives !== undefined && data_response.data.response.data.order_sales_drives)
                    ) {
                        const success_text = `
                            Sales Drive Order - <b>#${data_response.data.response.data.order_sales_drives}</b><br>
                            Dilovod Order - <b>#${data_response.data.response.data.order_dilovod}</b>
                        `
                        jQuery(form).find(".field-form-mess-send").html(success_text)
                    } else {
                        throw new Error(`Замовлення не було створено`)
                    }

                    jQuery(form)[0].reset();
                    jQuery(form).addClass('form-sent')
                    jQuery(form).removeClass('form-validated')

                } catch(e) {
                    jQuery(button).prop('disabled', false)
                    jQuery(form).addClass('form-error')
                    jQuery(form).find(".field-form-mess-send").text(e.message)
                    console.warn(e)
                } finally {
                    setTimeout(function() {
                        jQuery(form).removeClass('form-sent')
                        jQuery(form).removeClass('form-error')
                    }.bind(this), 7000)
                }

            }
        }.bind(this))

        jQuery("#contact_form").on('input change', 'input', function (e) {
            this.validateForm(e.target.closest('form'), this.fields_contact_form)
        }.bind(this));
    },

    sendForm: async function(url, data_form) {
        const data = {
            error: false,
            message: '',
            data: {}
        }
        try {
            const data_response = await fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(data_form)
            })
            if (data_response.status >= 200 && data_response.status < 300) {
                data.data = await data_response.json()
            }
            if (
                (data_response.status >= 400 && data_response.status < 500) ||
                (data_response.status >= 500)
            ) {
                throw new Error(`${data_response.status} ${data_response.statusText}`);
            }
        } catch(e) {
            throw new Error(`Server Error: ${e.message}`)
        }

        return data;
    },

    delay: function (ms) {
        return new Promise(resolve => setTimeout(resolve, ms));
    },

    validateForm: function (form, rules) {
        const button = jQuery(form).find('.send_form, .collect_form')

        if(jQuery(form).hasClass('form-validated')) {
            jQuery(button).prop('disabled', true)

            jQuery(form).find('.field-form-block').each(function () {
                jQuery(this).removeClass('field-form-error')
            })

            const errors = {}
            let status_form_validate = true;

            for (rule in rules) {
                let input = form.querySelector(`#${rule}`)
                const rules_value = rules[rule].rules
                const rules_required = rules_value.split('|')

                for (rule_element in rules_required) {
                    if (errors[rule] === undefined) {
                        errors[rule] = []
                    }
                    let status_validate_field = false

                    switch (rules_required[rule_element]) {
                        case 'required':
                            if (input.value === '') {
                                status_validate_field = true;
                            }
                            break;
                        case 'phone':
                            if (input.value.includes('X')) {
                                status_validate_field = true;
                            }
                            break;
                        case 'checked':
                            if (!input.checked) {
                                status_validate_field = true;
                            }
                            break;
                        case 'email':
                            var EMAIL_REG = /^[\w-\.]+@([\w-]+\.)+[\w-]{2,4}$/
                            if (!EMAIL_REG.test(input.value)) {
                                status_validate_field = true;
                            }
                            break;

                        case 'fio':
                            var FIO_REG = /^[A-Za-zА-Яа-яІіЇїЄєҐґ]+(\s+[A-Za-zА-Яа-яІіЇїЄєҐґ]+){2}$/u;

                            if (!FIO_REG.test(input.value.trim())) {
                                status_validate_field = true;
                            }
                            break;

                        default:
                            if (rules_required[rule_element].startsWith('min_value:')) {
                                let min = parseInt(
                                    rules_required[rule_element].split(':')[1]
                                );
                                if (input.value < min) {
                                    status_validate_field = true;
                                }
                            }
                            break;
                    }

                    if(status_validate_field === true) {
                        status_form_validate = false
                        if(rules[rule].messages[rules_required[rule_element]] !== undefined) {
                            errors[rule].push([rules[rule].messages[rules_required[rule_element]]])
                        } else {
                            if (rules_required[rule_element].startsWith('min') || rules_required[rule_element].startsWith('max')) {
                                let count_value = parseInt(
                                    rules_required[rule_element].split(':')[1]
                                );
                                let current_rule = rules_required[rule_element].split(':')[0]
                                if(rules[rule].messages[current_rule] !== undefined) {
                                    const message = rules[rule].messages[current_rule].replace(/\{count\}/g, count_value)
                                    errors[rule].push(message)
                                } else {
                                    errors[rule].push(false)
                                }
                            } else {
                                errors[rule].push(false)
                            }
                        }
                    }
                }
            }

            if (!status_form_validate) {
                for (input_id in errors) {
                    const input_rules = errors[input_id]
                    if(input_rules[0] !== undefined) {
                        let container_element = jQuery(`#${input_id}`).closest('.field-form-block')
                        jQuery(container_element).addClass('field-form-error')

                        container_element.find('.field-form-mess').text(input_rules[0])
                    }
                }
                return false
            }
            jQuery(button).prop('disabled', false)
            return true
        }
    },

    initMask: function() {
        jQuery(".input-phone").each(function() {
            jQuery(this).inputmask({
                mask: "+380-99-99-99-999",
                greedy: false,
                clearMaskOnLostFocus: false,
                placeholder: "X",
            });
            jQuery(this).blur(function() {
                if(jQuery(this).val().includes('_')) {
                    jQuery(this).val('');
                }
            })
        })
    },
}

document.addEventListener("DOMContentLoaded", function() {
    try {
        Form.initReady()
    } catch(e) {
        console.log("Error Init Ready Form", e)
    }
});

window.addEventListener("load", (event) => {
    try {
        Form.initLoad()
    } catch(e) {
        console.log("Error Init Loaded Form", e)
    }
})





