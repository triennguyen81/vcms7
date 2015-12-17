<script type="text/javascript">
    Messenger.options = {
        extraClasses: 'messenger-fixed messenger-on-top',
        theme: 'block',
    }
</script>
@if ($message = Session::get('success'))
<script type="text/javascript">
    Messenger().post({
        message: "{{ $message }}",
        type: "success",
        hideAfter: 3
    })
</script>
{{ Session::forget('success') }}
@endif

@if ($message = Session::get('error'))
<script type="text/javascript">
    Messenger().post({
        message: "{{ $message }}",
        type: "error",
        hideAfter: 3
    })
</script>
{{ Session::forget('error') }}
@endif

@if ($message = Session::get('warning'))
<script type="text/javascript">
    Messenger().post({
        message: "{{ $message }}",
        type: "error",
        hideAfter: 3
    })
</script>
{{ Session::forget('warning') }}
@endif

@if ($message = Session::get('info'))
<script type="text/javascript">
    Messenger().post({
        message: "{{ $message }}",
        type: "info",
        hideAfter: 3
    })
</script>
{{ Session::forget('info') }}
@endif
