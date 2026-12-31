<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    {{-- dompdf tidak menghormati tinggi jadual, jadi latar penuh halaman dilukis berasingan --}}
    <style>@page{margin:0} html,body{margin:0;padding:0;background:#f1f3f7}</style>
</head>
<body>
<div style="position:absolute;left:0;top:0;width:33%;height:842pt;background:#36597a;z-index:-1"></div>
@include('resumes._document', ['pdf' => true])
</body>
</html>
