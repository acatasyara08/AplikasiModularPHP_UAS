<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<base href="<?= rtrim(dirname($_SERVER["SCRIPT_NAME"]), "/\\") ?>/">
<title>Aplikasi Modular</title>
<script src="https://cdn.tailwindcss.com/3.4.17"></script>
<style type="text/tailwindcss">
body { @apply bg-slate-100 text-slate-800 min-h-screen; }
header { @apply bg-indigo-700 text-white p-4 text-lg font-bold; }
nav { @apply flex flex-wrap gap-2 p-3 bg-white shadow; }
main { @apply max-w-4xl mx-auto m-3 p-4 md:p-6 bg-white rounded-xl shadow overflow-x-auto; }
h2 { @apply text-2xl font-bold mb-3; }
a { @apply text-indigo-700 font-medium hover:underline; }
label { @apply block mt-3 mb-1; }
input:not([type=hidden]), textarea, select { @apply w-full border border-slate-300 rounded-lg p-2; }
button { @apply bg-indigo-700 text-white rounded-lg px-4 py-2 mt-2 disabled:opacity-40; }
button.danger { @apply bg-red-600 px-3 py-1; }
table { @apply w-full text-sm border-collapse mt-3; }
th, td { @apply border border-slate-200 p-2 text-left align-top; }
footer { @apply text-center text-sm text-slate-500 p-4; }
</style>
</head>
<body>
<header>Aplikasi Modular PHP</header>
<?php include __DIR__ . "/sidebar.php"; ?>
<main>
