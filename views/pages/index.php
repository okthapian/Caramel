@template('client')
@setlang('en')

@php
$welcome = lang('sort.welcome');
$sayhello = lang('sort.sayhello', ['name'=>'iqbal']);
@endphp

@recipe('content')

<h1>
    {{ $welcome }}
    {{ $sayhello }}
</h1>

<p>This page is rendered using Caramel templates.</p>

@endrecipe
