{% extends 'layout.tpl' %}
{% block header %}{% lang profile_index_header = 'Hồ sơ của bạn' %}{% endblock %}
{% block body %}
<section class="content">
    <div class="row">
        <div class="col-md-3">
            <!-- Profile Image -->
            <div class="box box-primary">
            <div class="box-body box-profile">
                <img class="profile-user-img img-responsive img-circle" src="{{ FILE.getFeatured(profile).getThumbURL(100,100) }}" alt="User profile picture">

                <h3 class="profile-username text-center">{{ profile.fullname }}</h3>
            {% if profile.getTitle is not empty %}
                <p class="text-muted text-center">{{ profile.getTitle }}</p>
            {% endif %}
                <a href="{{ MODULE_URL }}edit/{{ profile.getId }}" class="btn btn-primary btn-block"><i class="fa fa-edit"></i> Edit your profile</a>
            </div>
            <!-- /.box-body -->
            </div>
            <!-- /.box -->
            <!-- About Me Box -->
            <div class="box box-primary">
            <div class="box-header with-border">
                <h3 class="box-title">About Me</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
                <strong><i class="fa fa-address-card"></i> Introduction</strong>
                <p class="text-muted">{{ profile.getIntro|raw }}</p>
            </div>
            <!-- /.box-body -->
            </div>
            <!-- /.box -->
        </div>
    </div>
    <!-- /.row -->
</section>
{% endblock %}

{% block custom_js %}
{% endblock %}
