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
   

    var ref = db.collection('settings').doc('global');

    jQuery("#overlay").show();
    ref.get().then(async function (snapshots) {
        var termsAndCondition = snapshots.data();
        if(termsAndCondition.termsAndConditions)
        {
           
            $('.content').html(termsAndCondition.termsAndConditions);
            jQuery("#overlay").hide();
        }    
    });
    jQuery("#overlay").hide();
</script>
@endsection