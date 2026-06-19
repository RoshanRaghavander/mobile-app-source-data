@extends('layouts.app')
@section('content')


<style>
    
</style>

<div class="siddhi-cms-pages">
    
    <div class="container">

        <div class="cms-page pt-5 pb-5">

            <h1 class="head"></h1>

            <div class="content">

            </div>

        </div>

    </div>

</div>

@endsection

@section('script')
<script type="text/javascript">

    var slug = "<?php echo $slug; ?>";

    var ref = db.collection('cms_pages').where('slug', '==', slug);

    jQuery("#overlay").show();
    ref.get().then(async function (snapshots) {
        var cms = snapshots.docs[0].data();
        $('.head').html(cms.name);
        $('.content').html(cms.description);
        jQuery("#overlay").hide();
    });

</script>
@endsection