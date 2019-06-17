{% for row in list %}
<div class="comment-row">
    {% if row.getTitle %}
        <div class="row"><label class="comment-title">{{ row.getTitle }}</label></div>
    {% endif %}
    <div class="row">
        <p class="comment-desc">- {% lang comment_author = 'Người gửi' %}: {{ row.getAuthor.getFirstName }} {{ row.getAuthor.getLastName }}
        - {% lang comment_on = 'Vào lúc' %}: {{ row.getTime }}</p>
    </div>
    <div class="row">
        {{ row.getContent }}
    </div>
</div>
{% endfor %}
