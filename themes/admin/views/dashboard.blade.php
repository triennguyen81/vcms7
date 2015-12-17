<section class="content-header">
    @section('heading')
    heading
    @show

    @section('breadcrumb')
    @show
</section>

<section class="content">
    <div class="box box-info">
        <div class="box-header">
            <h3 class="box-title">@section('title')
            Title
            @show</h3>

        </div>
        <div class="box-body table-responsive no-padding">
            @section('content')
            Content
            @show
        </div>
    </div>
</section>