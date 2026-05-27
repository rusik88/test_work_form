<?php require_once PATH_APP . "/Views/header.php"; ?>

<div class="main-template">
    <div class="contact__form-wrap">
        <form action="/" method="POST" id="contact_form">
            <div class="contact__form-title">Створити заявку</div>
            <div class="field-form field-form-block">
                <label for="form_first">ПІБ<span class="req">*</span></label>
                <input type="text" autocomplete="off" id="form_name" name="form_name" placeholder="Петров Петро Петрович" value="">
                <div class="field-form-mess"></div>
            </div>
            <div class="field-form field-form-block">
                <label for="form_phone">Номер телефону<span class="req">*</span></label>
                <input type="text" autocomplete="off" id="form_phone" class="input-phone" name="form_phone" placeholder="+380-XX-XX-XX-XXX" value="" inputmode="text">
                <div class="field-form-mess"></div>
            </div>
            <div class="form__element-buttons field-form-block">
                <button class="btn send_form">Створити</button>
                <div class="field-form-mess-send"></div>
            </div>
            <input type="hidden" name="csrf_token" value="<?php echo $CSRFToken ?>"
        </form>
    </div>
</div>

<?php require_once PATH_APP . "/Views/footer.php"; ?>
