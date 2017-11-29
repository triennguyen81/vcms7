{% set attendText = attendance?'Check out':'Check in' %}
<div class="form-group">
    <h3>Chào bạn {{ ADMIN.getFirstName }} {{ ADMIN.getLastName }}</h3>
    {% if not attendanceHandler.isValidAttend %}
    {% include 'partials/ajax.messagebox.tpl' %}
    <textarea name="note" id="note" rows="3" placeholder="Nhập vào lý do {{ attendText }} từ nơi không thuộc địa điểm cho phép của Công ty" class="form-control"></textarea>
    {% endif %}
    <h4>Bấm vào nút bên dưới để {{  attendText }}</h4>
    <button id="btn-checking" type="submit" class="btn btn-info"><i class="fa fa-5x fa-sign-{{ attendance?'out':'in' }}"></i></button>
</div>
