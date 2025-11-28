<?php
    $google_analytics_id = App\Http\Controllers\ParametroController::getParametro('GOOGLE_ANALITYCS_ID');
    $google_analytics_id = $google_analytics_id == null ? 0 : $google_analytics_id;
?>

<!-- Global site tag (gtag.js) - Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id={{ config('googleanalytics.id') }}"></script>
<script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());
    gtag('config', "{{ $google_analytics_id }}");
    console.log('googleanalytics2');
</script>
