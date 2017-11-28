<h3 class="text-success">Bạn đã {{ attendance.getEndTime is empty?'Check in':'Check out' }}
    vào lúc {{ attendance.getEndTime is empty?(attendance.getStartTime|date('d/m/Y H:i:s')):(attendance.getEndTime|date('d/m/Y H:i:s')) }}
</h3>
<h4>{% if attendance.getEndTime is empty %}
    Chúc bạn <b>{{ ADMIN.getFirstName }} {{ ADMIN.getLastName }}</b> một ngày tốt lành và làm việc hiệu quả!
    {% else %}Tạm biệt bạn <b>{{ ADMIN.getFirstName }} {{ ADMIN.getLastName }}</b>, cảm ơn bạn đã Check out!{% endif %}
</h4>
