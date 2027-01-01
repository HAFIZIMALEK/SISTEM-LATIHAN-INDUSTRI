<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>E-Resume {{ $student->user->name }}</title>
    <style>
        body{margin:0;padding:24px 12px;background:#dfe5ee;-webkit-text-size-adjust:100%}
        .paper{width:794px;margin:0 auto;box-shadow:0 8px 30px rgba(20,30,60,.18);background:#f1f3f7}
    </style>
</head>
<body>
<div class="paper" id="paper">@include('resumes._document', ['pdf' => false])</div>
<script>
// Kecilkan halaman A4 supaya muat skrin telefon
function fit() { document.getElementById('paper').style.zoom = Math.min(1, (window.innerWidth - 24) / 794); }
window.addEventListener('resize', fit); fit();
</script>
</body>
</html>
