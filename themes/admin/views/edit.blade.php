<section class="content-header">
    @section('heading')
        Breadcrumb
    @show

    @section('breadcrumb')
        Breadcrumb
    @show
</section>

<section class="content">
    <div class="ionTabs nav-tabs-custom" id="nav-tabs-custom" data-name="nav-tabs-custom">
        <ul class="nav nav-tabs ionTabs__head">
            @section('tabs')
                No tabs
            @show
            <li class="header pull-right">
                @section('icon')
                    <i class="fa fa-th"></i>
                @show

                <div class="box-tools pull-right" style="padding-left:5px">
                    @section('buttons')
                    @show
                </div>

                @section('title')
                    Entry
                @show
            </li>
        </ul>
        @section('content')
            Content
        @show
    </div>
</section>
@section('script')

@show