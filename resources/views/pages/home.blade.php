@extends('layouts.app')
@section('title', 'Brightyard')
@section('meta_description', 'For construction in Riyadh, Brightyard uses Construction Notification instead of a notebook, a spreadsheet, and a separate till.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Riyadh · Construction</p>
<h1>Construction Notification</h1>
<p>For construction in Riyadh, Brightyard uses Construction Notification instead of a notebook, a spreadsheet, and a separate till.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Brightyard</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Brightyard keeps</h2>
<p class="lede">These six books are the operating record for Construction Notification. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Construction Notification</h3><p>Job code, Site, Cost to date, Report date</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Construction Notification</h3><p>Account, Contact, Open balance, Customer since</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Brightyard</h3><p>Payer, Tax, Paid, Reference</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Riyadh</h3><p>Role title, Hired, Skill, Overtime ok</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Construction Notification</h3><p>Item, Next delivery, Minimum order, Quality ok</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Brightyard</h3><p>Witness, File reference, Cost impact, Visible to the team</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Brightyard Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@construction-notification.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@construction-notification.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
